@extends('layouts.app')

@section('title', 'Pievienot priekšmetu')

@section('content')
    <section class="page-head">
        <h1>Pievienot priekšmetu</h1>
    </section>

    <form class="form" method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
        @include('items._form')

        <div class="actions">
            <button class="button button--primary" type="submit">Saglabāt</button>
            <a class="button" href="{{ route('items.index') }}">Atcelt</a>
        </div>
    </form>
@endsection
