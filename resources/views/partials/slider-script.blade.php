<script>
    document.querySelectorAll('[data-slider]').forEach(function (slider) {
        var track = slider.querySelector('.dam-slides');
        var controls = slider.querySelector('.dam-slider-controls');
        var pause = controls.querySelector('[data-slide="pause"]');
        var still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        var playing = !still;
        var held = false;
        var originals = Array.from(track.children);
        var copies = [];
        var settle;

        // Width of one full set; the copies that follow it make the row loop without a jump.
        function setWidth() { return copies.length ? copies[0].offsetLeft - originals[0].offsetLeft : 0; }
        function wrap() {
            if (copies.length && track.scrollLeft >= setWidth() - 2) track.scrollTo({ left: track.scrollLeft - setWidth(), behavior: 'instant' });
        }
        function move(direction) {
            if (!copies.length) return;
            wrap();
            if (direction < 0 && track.scrollLeft <= 4) track.scrollTo({ left: setWidth(), behavior: 'instant' });
            var step = originals[1].offsetLeft - originals[0].offsetLeft;
            track.scrollTo({ left: (Math.round(track.scrollLeft / step) + direction) * step, behavior: still ? 'instant' : 'smooth' });
        }
        function showState() {
            pause.setAttribute('aria-label', playing ? 'Pause' : 'Play');
            pause.firstElementChild.className = 'bi bi-' + (playing ? 'pause' : 'play') + '-fill';
        }
        function fit() {
            var visible = Number(getComputedStyle(track).getPropertyValue('--show')) || 1;
            var loops = originals.length > 1 && originals.length >= visible;
            if (loops && !copies.length) {
                copies = originals.map(function (item) {
                    var copy = item.cloneNode(true);
                    copy.setAttribute('aria-hidden', 'true');
                    // Keep the original's edge colour, so the loop back is not seen.
                    copy.style.setProperty('--edge', getComputedStyle(item).getPropertyValue('--edge'));
                    copy.querySelectorAll('a').forEach(function (link) { link.tabIndex = -1; });
                    return track.appendChild(copy);
                });
            } else if (!loops) {
                copies.forEach(function (copy) { copy.remove(); });
                copies = [];
            }
            controls.hidden = !loops;
            track.classList.toggle('is-still', !loops);
        }

        track.addEventListener('scroll', function () {
            clearTimeout(settle);
            settle = setTimeout(wrap, 160);
        }, { passive: true });
        controls.addEventListener('click', function (event) {
            var button = event.target.closest('button');
            if (!button) return;
            if (button === pause) { playing = !playing; showState(); return; }
            move(Number(button.dataset.slide));
        });
        slider.addEventListener('pointerenter', function () { held = true; });
        slider.addEventListener('pointerleave', function () { held = false; });
        setInterval(function () {
            if (playing && !held && !document.hidden && !slider.querySelector(':focus-visible')) move(1);
        }, 4500);

        showState();
        fit();
        addEventListener('resize', fit);
    });
</script>
