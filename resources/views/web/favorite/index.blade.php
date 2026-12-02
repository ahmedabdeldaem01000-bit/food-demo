@extends('web.app')

@section('title', 'Saved dishes | Foodify')

@section('content')
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <p class="eyebrow">Keep the good ones close</p>
            <h1 class="section-title">Your saved dishes<em>.</em></h1>
            <p>All the things you want to come back to.</p>
        </div>
        @include('web.favorite.partials.results', ['favorites' => $favorites])
    </div>
@endsection
