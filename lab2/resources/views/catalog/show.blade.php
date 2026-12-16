@extends('layouts.app')

@section('title', $item['title'])

@section('content')
<article class="listing">
    <a class="listing__back" href="{{ route('catalog.index') }}">← До каталогу</a>
    <img class="listing__image" src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
    <div class="listing__layout">
        <div class="listing__main">
            <p class="listing__category">{{ $item['category'] }} · {{ $item['operation'] }} · {{ $item['status'] }}</p>
            <h1 class="listing__title">{{ $item['title'] }}</h1>
            <p class="listing__price">{{ number_format($item['price'], 0, ',', ' ') }} {{ $item['currency'] }}</p>
            <p class="listing__text">{{ $item['description'] }}</p>
            <p class="listing__date">Опубліковано: {{ $item['published_at'] }}</p>
        </div>
        <aside class="listing__side">
            <h2 class="listing__subtitle">Характеристики</h2>
            <dl class="specs">
                @foreach ($item['attributes'] as $name => $value)
                    <div class="specs__row">
                        <dt class="specs__name">{{ $name }}</dt>
                        <dd class="specs__value">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <h2 class="listing__subtitle">Контакти</h2>
            <p class="listing__contact">{{ $item['contact_name'] }}<br>{{ $item['contact_phone'] }}<br>{{ $item['contact_email'] }}</p>
            <button class="button button--primary button--wide" type="button"
                data-action="request" data-endpoint="/api/requests" data-item="{{ $item['slug'] }}">
                Залишити заявку на огляд
            </button>
            <p class="listing__note" data-request-status hidden>Заявку зафіксовано (демонстрація без запиту до сервера).</p>
        </aside>
    </div>
</article>
@endsection
