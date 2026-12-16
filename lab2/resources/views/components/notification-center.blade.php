@php
    $notifications = [
        ['id' => 1, 'text' => 'Нове оголошення у вашому місті', 'read' => false],
        ['id' => 2, 'text' => 'Ціну на об’єкт у Львові знижено', 'read' => false],
        ['id' => 3, 'text' => 'Вашу заявку прийнято в обробку', 'read' => true],
    ];
@endphp

<div class="notifications" data-component="notificationcenter" data-endpoint="/api/notifications">
    <button class="notifications__toggle" type="button" aria-expanded="false" aria-controls="notifications-panel">
        Сповіщення
        <span class="notifications__count" data-notification-count></span>
    </button>
    <div class="notifications__panel" id="notifications-panel" hidden>
        <div class="notifications__head">
            <span class="notifications__title">Події</span>
            <button class="notifications__action" type="button" data-action="mark-all-read">Прочитати всі</button>
        </div>
        <ul class="notifications__list" data-notification-list>
            @foreach ($notifications as $n)
                <li class="notifications__item {{ $n['read'] ? 'notifications__item--read' : 'notifications__item--new' }}" data-id="{{ $n['id'] }}">
                    <span class="notifications__text">{{ $n['text'] }}</span>
                    <button class="notifications__action" type="button" data-action="mark-read">Прочитано</button>
                </li>
            @endforeach
        </ul>
    </div>
</div>
