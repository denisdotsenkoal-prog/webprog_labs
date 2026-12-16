@extends('layouts.app')

@section('title', 'Головна')

@section('content')
<section class="hero">
    <p class="hero__eyebrow">{{ $profile['title'] }}</p>
    <h1 class="hero__title">{{ $profile['project_name'] }} — простір, у якому хочеться жити</h1>
    <p class="hero__text">{{ $profile['description'] }}</p>
    <a class="button button--primary" href="{{ route('catalog.index') }}">Переглянути каталог</a>
</section>

<section class="section">
    <h2 class="section__title">Рекомендовані оголошення</h2>
    <div class="grid grid--featured">
        @foreach ($featured as $item)
            <x-catalog-card :item="$item" />
        @endforeach
    </div>
</section>

<section class="section partners">
    <h2 class="section__title">Партнери</h2>
    <div class="partners__controls">
        <button class="partners__btn" type="button" data-partners="prev" aria-label="Назад">←</button>
        <button class="partners__btn" type="button" data-partners="next" aria-label="Вперед">→</button>
    </div>
    <div class="partners__track" data-partners-track>
        @foreach (range(1, 6) as $n)
            <svg class="partners__logo" viewBox="0 0 200 60" aria-hidden="true"><use href="{{ asset('images/partners.svg') }}#p{{ $n }}"></use></svg>
        @endforeach
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/partners.js') }}"></script>
@endpush
