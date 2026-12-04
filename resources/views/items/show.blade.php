@extends('layouts.app')

@section('title', $item->title)

@section('content')
    <p><a href="{{ route('items.index') }}">← Visi priekšmeti</a></p>

    <article class="item-detail">
        <div class="item-detail__image">
            @if ($item->image_path)
                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}">
            @else
                <span aria-hidden="true">{{ mb_substr($item->categoryName(), 0, 1) }}</span>
            @endif
        </div>

        <div class="item-detail__body">
            <span class="badge">{{ $item->categoryName() }}</span>
            <h1>{{ $item->title }}</h1>

            @if ($item->description)
                <p>{{ $item->description }}</p>
            @endif

            <dl class="facts">
                <dt>Atrašanas vieta</dt>
                <dd>{{ $item->found_on->format('d.m.Y') }}</dd>

                <dt>Atrašanas datums</dt>
                <dd>{{ $item->location }}</dd>
            </dl>

            <div class="actions">
                <a class="button" href="{{ route('items.edit', $item) }}">Labot</a>
                <form method="POST" action="{{ route('items.destroy', $item) }}">
                    @csrf
                    @method('DELETE')
                    <button class="button button--danger" type="submit">Dzēst</button>
                </form>
            </div>
        </div>
    </article>
@endsection
