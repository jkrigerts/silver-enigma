@extends('layouts.app')

@section('title', 'Visi priekšmeti')

@section('content')
    <section class="page-head">
        <h1>Atrastās mantas</h1>
        <p class="muted">Atrasti {{ $items->count() }} priekšmeti</p>
    </section>

    <form class="filters" method="GET" action="{{ route('items.index') }}">
        <label class="field field--grow">
            <span>Meklēt</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Piemēram, šalle">
        </label>

        <label class="field">
            <span>Kategorija</span>
            <select name="category">
                <option value="">Visas</option>
                @foreach ($categories as $key => $name)
                    <option value="{{ $key }}" @selected($category === $key)>{{ $name }}</option>
                @endforeach
            </select>
        </label>

        <label class="field">
            <span>Kārtot</span>
            <select name="sort">
                <option value="newest" @selected($sort === 'newest')>Jaunākie vispirms</option>
                <option value="oldest" @selected($sort === 'oldest')>Vecākie vispirms</option>
            </select>
        </label>

        <button class="button" type="submit">Rādīt</button>
    </form>

    @if ($items->isEmpty())
        <p class="empty">Nekas netika atrasts.</p>
    @else
        <ul class="item-grid">
            @foreach ($items as $item)
                <li>
                    <a class="item-card" href="{{ route('items.show', $item) }}">
                        <div class="item-card__image">
                            @if ($item->image_path)
                                <img src="{{ asset('storage/' . $item->listImagePath()) }}" alt="">
                            @else
                                <span aria-hidden="true">{{ mb_substr($item->categoryName(), 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="item-card__body">
                            <span class="badge">{{ $item->categoryName() }}</span>
                            <h2 class="item-card__title">{{ $item->title }}</h2>
                            <p class="muted">{{ $item->location }} · {{ $item->found_on->format('m.d.Y') }}</p>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>

        {{ $items->links('partials.pagination') }}
    @endif
@endsection
