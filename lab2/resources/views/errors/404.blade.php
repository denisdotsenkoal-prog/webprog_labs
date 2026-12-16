@extends('layouts.app')

@section('title', 'Сторінку не знайдено')

@section('content')
<section class="error-page">
    <p class="error-page__code">404</p>
    <h1 class="error-page__title">Такої сторінки не існує</h1>
    <p class="error-page__text">Можливо, оголошення вже знято з публікації, або адресу введено з помилкою.</p>
    <a class="button button--primary" href="{{ route('home') }}">На головну</a>
</section>
@endsection
