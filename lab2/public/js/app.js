(function () {
    // Меню сповіщень: тільки локальний стан, без мережевих запитів.
    var root = document.querySelector('[data-component="notificationcenter"]');
    if (root) {
        var toggle = root.querySelector('.notifications__toggle');
        var panel = root.querySelector('.notifications__panel');
        var count = root.querySelector('[data-notification-count]');

        var refresh = function () {
            var n = root.querySelectorAll('.notifications__item--new').length;
            count.textContent = n > 0 ? n : '';
        };

        toggle.addEventListener('click', function () {
            var open = panel.hasAttribute('hidden');
            panel.toggleAttribute('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        });

        root.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) { return; }
            var action = btn.getAttribute('data-action');
            if (action === 'mark-read') {
                var li = btn.closest('.notifications__item');
                li.classList.remove('notifications__item--new');
                li.classList.add('notifications__item--read');
            } else if (action === 'mark-all-read') {
                root.querySelectorAll('.notifications__item--new').forEach(function (li) {
                    li.classList.remove('notifications__item--new');
                    li.classList.add('notifications__item--read');
                });
            }
            refresh();
        });
        refresh();
    }

    // Кнопка заявки: поки лише візуальний відгук.
    document.querySelectorAll('[data-action="request"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.disabled = true;
            btn.textContent = 'Заявку надіслано';
            var status = document.querySelector('[data-request-status]');
            if (status) { status.hidden = false; }
        });
    });
})();
