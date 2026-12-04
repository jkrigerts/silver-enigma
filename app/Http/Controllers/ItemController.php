<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Intervention\Image\ImageManager;

class ItemController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category');
        $sort = $request->query('sort', 'newest');

        $items = Item::query()->orderByDesc('found_on')->orderByDesc('id')->get();

        if ($search !== '') {
            $needle = strtolower($search);
            $items = $items->filter(
                fn (Item $item) => $this->titleMatches($item->title, $needle)
            );
        }

        if ($category) {
            $items = $items->where('category', $category);
        } elseif ($sort === 'oldest') {
            $items = Item::query()->orderBy('found_on')->orderBy('id')->get();
        }

        $page = max(1, (int) $request->query('page', 1));

        $items = new LengthAwarePaginator(
            $items->forPage($page, self::PER_PAGE)->values(),
            $items->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('items.index', [
            'items' => $items,
            'categories' => Item::CATEGORIES,
            'search' => $search,
            'category' => $category,
            'sort' => $sort,
        ]);
    }

    public function create(): View
    {
        return view('items.create', ['categories' => Item::CATEGORIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
            $this->makePreview($data['image_path']);
        }

        $item = Item::create($data);

        return redirect()->route('items.show', $item)->with('status', 'Priekšmets pievienots.');
    }

    public function show(Item $item): View
    {
        return view('items.show', ['item' => $item]);
    }

    public function edit(Item $item): View
    {
        return view('items.edit', ['item' => $item, 'categories' => Item::CATEGORIES]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete([$item->image_path, Item::previewPathFor($item->image_path)]);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
            $this->makePreview($data['image_path']);
        }

        $item->update($data);

        return redirect()->route('items.show', $item)->with('status', 'Izmaiņas saglabātas.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->image_path) {
            Storage::disk('public')->delete([$item->image_path, Item::previewPathFor($item->image_path)]);
        }

        $item->delete();

        return redirect()->route('items.index')->with('status', 'Priekšmets dzēsts.');
    }

    /**
     * The whole list as a PDF file, for printing and for the notice board.
     */
    public function print(): Response
    {
        $items = Item::query()->orderByDesc('found_on')->orderByDesc('id')->get();

        $pdf = new Dompdf();
        $pdf->loadHtml(view('items.print', ['items' => $items])->render());
        $pdf->setPaper('A4');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="atradumi.pdf"',
        ]);
    }

    /**
     * A smaller copy of the picture for the list, at most 800 px wide.
     */
    private function makePreview(string $path): void
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('items/previews');

        try {
            $manager = new ImageManager(['driver' => 'gd']);
            $manager->make($disk->path($path))
                ->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->save($disk->path(Item::previewPathFor($path)), 80);
        } catch (\Exception $e) {
            // Not a picture the library can read: the item simply has no preview.
        }
    }

    private function titleMatches(string $title, string $needle): bool
    {
        return str_contains(strtolower($title), $needle);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', Rule::in(array_keys(Item::CATEGORIES))],
            'location' => ['required', 'string', 'max:255'],
            'found_on' => ['required', 'date', 'before_or_equal:today'],
            'image' => ['nullable', 'file', 'max:4096'],
        ]);

        unset($data['image']);

        return $data;
    }
}
