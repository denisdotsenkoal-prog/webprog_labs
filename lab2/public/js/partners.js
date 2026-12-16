(function () {
    var track = document.querySelector('[data-partners-track]');
    if (!track) { return; }
    document.querySelectorAll('[data-partners]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var dir = btn.getAttribute('data-partners') === 'next' ? 1 : -1;
            track.scrollBy({ left: dir * 240, behavior: 'smooth' });
        });
    });
})();
