@php
    $popupService = app(\App\Services\PopupService::class);
    $isPopupEnabled = $popupService->isEnabled();
    $popupTarget = $popupService->get('popup_target_page', 'homepage');
    $isMatchingPage = $popupTarget === 'all' || request()->is('/');
    $resolvedPopup = ($isPopupEnabled && $isMatchingPage)
        ? $popupService->resolveForCustomer(auth('customer')->check())
        : null;
@endphp

@if ($resolvedPopup !== null)
    @php
        $popupImgUrl = $resolvedPopup['image_url'];
        $popupLink = $resolvedPopup['link'];
        $popupTitle = $resolvedPopup['title'];
        $popupAudience = $resolvedPopup['audience'];
        $openNewTab = $popupService->get('popup_open_new_tab', '0') === '1';
        $delaySec = (float) $popupService->get('popup_delay_seconds', '2');
        $frequency = $popupService->get('popup_frequency', 'session');
    @endphp

    {{-- Rokomari Style Promotional Popup Modal --}}
    <div id="bbPromotionalPopup" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.72); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); z-index: 999999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.35s ease;">
        <div id="bbPopupBox" style="position: relative; max-width: 520px; width: 90%; transform: scale(0.85); transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1); margin: 0 auto;">
            {{-- Modern Floating Close Button --}}
            <button type="button" id="bbPopupCloseBtn" aria-label="Close Popup"
                    style="position: absolute; top: -14px; right: -14px; width: 38px; height: 38px; border-radius: 50%; background: #ffffff; color: #181512; border: 2.5px solid #F0E6D4; font-size: 22px; font-weight: 700; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 20px rgba(0,0,0,0.3); z-index: 20; transition: transform 0.2s, background 0.2s;">
                &times;
            </button>

            {{-- Clickable Banner Graphic --}}
            <a href="{{ $popupLink }}" {{ $openNewTab ? 'target="_blank" rel="noopener"' : '' }} style="display: block; overflow: hidden; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); outline: none;">
                <img src="{{ image_thumb($popupImgUrl, 520, 520, 82, 'webp') }}" alt="{{ $popupTitle }}" width="520" height="360" loading="lazy" decoding="async" style="width: 100%; height: auto; display: block; border-radius: 20px;">
            </a>
        </div>
    </div>

    <script>
        (function() {
            var frequency = '{{ $frequency }}';
            var delayMs = {{ $delaySec * 1000 }};
            var storageKey = 'bb_promo_popup_closed_v1_{{ $popupAudience }}';

            function shouldShowPopup() {
                if (frequency === 'always') return true;
                if (frequency === 'session') {
                    return !sessionStorage.getItem(storageKey);
                }
                if (frequency === 'once_daily' || frequency === 'once_weekly') {
                    var expiry = localStorage.getItem(storageKey);
                    if (!expiry) return true;
                    return new Date().getTime() > parseInt(expiry, 10);
                }
                return true;
            }

            function recordPopupClosed() {
                if (frequency === 'session') {
                    sessionStorage.setItem(storageKey, '1');
                } else if (frequency === 'once_daily') {
                    var tomorrow = new Date().getTime() + (24 * 60 * 60 * 1000);
                    localStorage.setItem(storageKey, tomorrow.toString());
                } else if (frequency === 'once_weekly') {
                    var nextWeek = new Date().getTime() + (7 * 24 * 60 * 60 * 1000);
                    localStorage.setItem(storageKey, nextWeek.toString());
                }
            }

            function showPopup() {
                var modal = document.getElementById('bbPromotionalPopup');
                var box = document.getElementById('bbPopupBox');
                if (!modal || !box) return;

                modal.style.display = 'flex';
                setTimeout(function() {
                    modal.style.opacity = '1';
                    box.style.transform = 'scale(1)';
                }, 20);
            }

            function closePopup() {
                var modal = document.getElementById('bbPromotionalPopup');
                var box = document.getElementById('bbPopupBox');
                if (!modal || !box) return;

                modal.style.opacity = '0';
                box.style.transform = 'scale(0.85)';
                setTimeout(function() {
                    modal.style.display = 'none';
                }, 350);

                recordPopupClosed();
            }

            document.addEventListener('DOMContentLoaded', function() {
                if (!shouldShowPopup()) return;

                setTimeout(function() {
                    showPopup();
                }, delayMs);

                var closeBtn = document.getElementById('bbPopupCloseBtn');
                if (closeBtn) {
                    closeBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        closePopup();
                    });
                }

                var modal = document.getElementById('bbPromotionalPopup');
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === modal) {
                            closePopup();
                        }
                    });
                }

                document.addEventListener('keyup', function(e) {
                    if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
                        closePopup();
                    }
                });
            });
        })();
    </script>
@endif
