@extends('layouts.app')

@section('title', 'Labot priekšmetu')

@section('content')
    <section class="page-head">
        <h1>Labot priekšmetu</h1>
    </section>

    <form class="form" method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('items._form')

        <div class="actions">
            <button class="button button--primary" type="submit">Saglabāt</button>
            <a class="button" href="{{ route('items.show', $item) }}">Atcelt</a>
        </div>
    </form>
@endsection
