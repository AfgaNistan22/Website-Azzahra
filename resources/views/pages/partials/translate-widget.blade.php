{{-- Widget Terjemahan Otomatis Indonesia <-> Inggris (Desktop, Mobile Web & APK) --}}
<div id="google_translate_element" style="display:none;" aria-hidden="true"></div>

<div class="az-lang-fab notranslate" id="azLangSwitcher" role="group" aria-label="Pilih bahasa">
    <button type="button" class="az-lang-btn is-active" data-lang="id" title="Bahasa Indonesia">ID</button>
    <span class="az-lang-sep" aria-hidden="true"></span>
    <button type="button" class="az-lang-btn" data-lang="en" title="English">EN</button>
</div>

<style>
    /* Sembunyikan banner atas bawaan Google Translate agar tampilan tetap rapi */
    .goog-te-banner-frame,
    iframe.goog-te-banner-frame,
    .goog-te-balloon-frame,
    #goog-gt-tt,
    .goog-tooltip,
    .skiptranslate > iframe {
        display: none !important;
        visibility: hidden !important;
    }

    body {
        top: 0 !important;
        position: static !important;
    }

    .az-lang-fab {
        position: fixed;
        left: 18px;
        bottom: 22px;
        z-index: 1045;
        display: inline-flex;
        align-items: center;
        padding: 4px;
        border-radius: 999px;
        background: rgba(80, 19, 34, 0.94);
        border: 1px solid rgba(212, 173, 90, 0.65);
        box-shadow: 0 8px 22px rgba(42, 7, 17, 0.25);
        backdrop-filter: blur(8px);
    }

    .az-lang-btn {
        border: none;
        background: transparent;
        color: #f6e6ea;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: .04em;
        padding: 5px 10px;
        border-radius: 999px;
        cursor: pointer;
        line-height: 1;
        transition: background-color .2s ease, color .2s ease;
    }

    .az-lang-btn.is-active {
        background: #d4ad5a;
        color: #3a0d12;
    }

    .az-lang-sep {
        width: 1px;
        height: 12px;
        background: rgba(255, 255, 255, 0.22);
    }

    @media (max-width: 767.98px) {
        .az-lang-fab {
            left: 12px;
            bottom: calc(82px + env(safe-area-inset-bottom, 0px));
        }
    }
</style>

<script>
(function () {
    var STORAGE_KEY = 'az_lang';

    function setCookie(name, value) {
        document.cookie = name + '=' + value + '; path=/; SameSite=Lax';
        var host = window.location.hostname;
        if (host && host.indexOf('.') !== -1) {
            document.cookie = name + '=' + value + '; domain=.' + host + '; path=/; SameSite=Lax';
        }
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : '';
    }

    function getSavedLang() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'en' || saved === 'id') return saved;
        } catch (e) {}

        var cookie = getCookie('googtrans');
        if (cookie.indexOf('/en') !== -1) return 'en';
        if (cookie.indexOf('/id') !== -1) return 'id';

        var navLang = (navigator.language || navigator.userLanguage || 'id').toLowerCase();
        return navLang.indexOf('en') === 0 ? 'en' : 'id';
    }

    function updateButtons(lang) {
        document.querySelectorAll('#azLangSwitcher .az-lang-btn').forEach(function (btn) {
            btn.classList.toggle('is-active', btn.getAttribute('data-lang') === lang);
        });
    }

    function applyGoogleTranslate(lang) {
        var target = lang === 'en' ? '/id/en' : '/id/id';
        setCookie('googtrans', target);
        try { localStorage.setItem(STORAGE_KEY, lang); } catch (e) {}
        updateButtons(lang);

        var combo = document.querySelector('.goog-te-combo');
        if (combo) {
            if (combo.value !== lang) {
                combo.value = lang;
                combo.dispatchEvent(new Event('change'));
            }
            return true;
        }
        return false;
    }

    var initialLang = getSavedLang();
    if (initialLang === 'en') {
        setCookie('googtrans', '/id/en');
    }
    updateButtons(initialLang);

    window.azGoogleTranslateInit = function () {
        if (window.google && google.translate && google.translate.TranslateElement) {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                autoDisplay: false
            }, 'google_translate_element');

            if (getSavedLang() === 'en') {
                setTimeout(function () { applyGoogleTranslate('en'); }, 250);
            }
        }
    };

    document.querySelectorAll('#azLangSwitcher .az-lang-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var lang = this.getAttribute('data-lang') || 'id';
            var switched = applyGoogleTranslate(lang);
            if (!switched) {
                window.location.reload();
            }
        });
    });

    var script = document.createElement('script');
    script.src = 'https://translate.google.com/translate_a/element.js?cb=azGoogleTranslateInit';
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
})();
</script>
