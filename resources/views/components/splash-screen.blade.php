{{--
    Fruitopia intro preloader.

    Shown once per browser session on the first full page load. CSS lives in
    resources/css/app.css (minified in <head>) to avoid forced reflows and
    unminified inline CSS.

    - Skipped on later page loads and wire:navigate visits (sessionStorage flag).
    - Click, tap, or press Escape to skip.
    - prefers-reduced-motion: no movement, just a quick fade.
    - Failsafe: if JavaScript never runs, CSS hides the overlay after 3s.
--}}
<script>
    (function () {
        try {
            if (sessionStorage.getItem('fruitopia:splash-seen')) {
                document.documentElement.classList.add('fs-splash-seen');
            }
        } catch (e) {}
    })();
</script>

<div id="fruitopia-splash" aria-hidden="true">
    <div class="fs-stage">
        <img
            src="{{ asset('images/fruitopia-logo.png') }}"
            alt="Fruitopia"
            width="256"
            height="256"
            class="fs-logo fs-tile"
            decoding="sync"
            fetchpriority="high"
        >

        <div class="fs-wordmark">
            @foreach (mb_str_split('Fruit') as $index => $letter)
                <span style="--i: {{ $index }}">{{ $letter }}</span>
            @endforeach
            @foreach (mb_str_split('opia') as $index => $letter)
                <span class="fs-accent" style="--i: {{ $index + 5 }}">{{ $letter }}</span>
            @endforeach
        </div>

        <p class="fs-tagline">Pasar Buah Segar Pilihan</p>

        <div class="fs-progress">
            <div class="fs-progress-bar"></div>
        </div>
    </div>

    <span class="fs-skip">Ketuk untuk lewati</span>
</div>

<script>
    (function () {
        var root = document.documentElement;
        var splash = document.getElementById('fruitopia-splash');

        if (! splash) {
            return;
        }

        if (root.classList.contains('fs-splash-seen')) {
            splash.remove();
            return;
        }

        var bar = splash.querySelector('.fs-progress-bar');
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var minimumVisibleMs = reduceMotion ? 200 : 550;
        var startedAt = performance.now();
        var finished = false;

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                bar.style.transform = 'scaleX(0.85)';
            });
        });

        function finish() {
            if (finished) {
                return;
            }

            finished = true;

            try {
                sessionStorage.setItem('fruitopia:splash-seen', '1');
            } catch (e) {}

            bar.style.transition = 'transform 160ms ease-out';
            bar.style.transform = 'scaleX(1)';

            setTimeout(function () {
                splash.classList.add('is-leaving');

                setTimeout(function () {
                    root.classList.add('fs-splash-seen');
                    splash.remove();
                }, reduceMotion ? 220 : 480);
            }, reduceMotion ? 0 : 120);

            document.removeEventListener('keydown', onKeydown);
        }

        function finishWhenReady() {
            var elapsed = performance.now() - startedAt;
            setTimeout(finish, Math.max(0, minimumVisibleMs - elapsed));
        }

        function onKeydown(event) {
            if (event.key === 'Escape') {
                finish();
            }
        }

        splash.addEventListener('click', finish);
        document.addEventListener('keydown', onKeydown);

        if (document.readyState !== 'loading') {
            finishWhenReady();
        } else {
            document.addEventListener('DOMContentLoaded', finishWhenReady, { once: true });
        }

        setTimeout(finish, 2600);
    })();
</script>
