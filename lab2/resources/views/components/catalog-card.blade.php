@props(['item'])

<article class="card">
    <a class="card__media" href="{{ route('catalog.show', $item['slug']) }}">
        <img class="card__image" src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
        <span class="card__badge card__badge--{{ $item['operation'] === 'Продаж' ? 'sale' : 'rent' }}">{{ $item['operation'] }}</span>
    </a>
    <div class="card__body">
        <p class="card__category">{{ $item['category'] }}</p>
        <h3 class="card__title">{{ $item['title'] }}</h3>
        <p class="card__price">{{ number_format($item['price'], 0, ',', ' ') }} {{ $item['currency'] }}</p>
        <p class="card__text">{{ $item['short_description'] }}</p>
        <a class="card__link" href="{{ route('catalog.show', $item['slug']) }}">Докладніше →</a>
    </div>
</article>
