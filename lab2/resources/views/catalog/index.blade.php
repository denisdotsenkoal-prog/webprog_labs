@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
<section class="section">
    <h1 class="section__title section__title--large">Каталог нерухомості</h1>
    <p class="section__lead">Усього оголошень: {{ count($items) }}</p>
    <div class="grid grid--catalog">
        @foreach ($items as $item)
            <x-catalog-card :item="$item" />
        @endforeach
    </div>
</section>
@endsection
