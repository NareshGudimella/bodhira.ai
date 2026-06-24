{{-- VdoCipher secure player modal. Any element with class .vdo-play and a
     data-vdo-video="<videoId>" attribute opens this overlay and streams via OTP. --}}
<div id="vdoModal" class="vdo-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Video player">
    <div class="vdo-modal__backdrop" data-vdo-close></div>
    <div class="vdo-modal__dialog">
        <button type="button" class="vdo-modal__close" data-vdo-close aria-label="Close video">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="vdo-modal__frame" id="vdoFrame">
            <div class="vdo-modal__msg">Loading secure video&hellip;</div>
        </div>
    </div>
</div>

<style>
    .vdo-modal { position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; }
    .vdo-modal.is-open { display: flex; }
    .vdo-modal__backdrop { position: absolute; inset: 0; background: rgba(10, 5, 7, .88); backdrop-filter: blur(4px); cursor: pointer; }
    .vdo-modal__dialog { position: relative; width: min(960px, 92vw); aspect-ratio: 16 / 9; z-index: 1; }
    .vdo-modal__frame { position: absolute; inset: 0; border-radius: 14px; overflow: hidden; background: #000;
        display: flex; align-items: center; justify-content: center; box-shadow: 0 30px 80px -20px rgba(0, 0, 0, .8); }
    .vdo-modal__frame iframe { width: 100%; height: 100%; border: 0; }
    .vdo-modal__msg { color: #E2B873; font-size: 14px; letter-spacing: .02em; }
    .vdo-modal__close { position: absolute; top: -46px; right: 0; width: 40px; height: 40px; border: 0; border-radius: 50%;
        background: #5C1A26; color: #fff; cursor: pointer; font-size: 17px; display: grid; place-items: center; transition: .15s; }
    .vdo-modal__close:hover { background: #C49560; }
    @media (max-width: 575px) { .vdo-modal__close { top: -42px; width: 36px; height: 36px; } }
</style>

<script>
    (function () {
        var modal = document.getElementById('vdoModal');
        var frame = document.getElementById('vdoFrame');
        if (!modal || !frame) return;

        var OTP_URL = @json(route('video.otp'));

        function reset() {
            frame.innerHTML = '<div class="vdo-modal__msg">Loading secure video&hellip;</div>';
        }

        function close() {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
            reset();
        }

        function open(videoId) {
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            reset();

            var url = OTP_URL + (videoId ? ('?video=' + encodeURIComponent(videoId)) : '');
            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (!d || !d.otp) {
                        frame.innerHTML = '<div class="vdo-modal__msg">This video is currently unavailable.</div>';
                        return;
                    }
                    var ifr = document.createElement('iframe');
                    ifr.src = 'https://player.vdocipher.com/v2/?otp=' + encodeURIComponent(d.otp) +
                        '&playbackInfo=' + encodeURIComponent(d.playbackInfo) + '&autoplay=true';
                    ifr.setAttribute('allow', 'encrypted-media; autoplay; fullscreen');
                    ifr.setAttribute('allowfullscreen', 'true');
                    frame.innerHTML = '';
                    frame.appendChild(ifr);
                })
                .catch(function () {
                    frame.innerHTML = '<div class="vdo-modal__msg">Could not load the video. Please try again.</div>';
                });
        }

        document.querySelectorAll('.vdo-play').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                open(btn.getAttribute('data-vdo-video'));
            });
        });

        modal.querySelectorAll('[data-vdo-close]').forEach(function (el) {
            el.addEventListener('click', close);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
        });
    })();
</script>
