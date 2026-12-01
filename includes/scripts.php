<script>
(function () {
    // ── Mobil menü ────────────────────────────────────────────
    var mobileMenuBtn = document.getElementById('mobile-menu-btn');
    var mobileMenu    = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
            var open = mobileMenu.classList.toggle('hidden') === false;
            mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        mobileMenu.querySelectorAll('a[href^="/#"]').forEach(function (a) {
            a.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // ── Ana sayfa içi bağlantılarda yumuşak kaydırma (sabit header payı ile) ──
    document.querySelectorAll('a[href^="/#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            if (window.location.pathname !== '/' && !window.location.pathname.endsWith('index.php')) return;
            var target = document.querySelector(this.getAttribute('href').substring(1));
            if (!target) return;
            e.preventDefault();
            var header = document.querySelector('header');
            var top = target.getBoundingClientRect().top + window.pageYOffset - (header ? header.offsetHeight : 0) - 12;
            window.scrollTo({ top: top, behavior: 'smooth' });
            history.replaceState(null, '', this.getAttribute('href'));
        });
    });

    // ── Arama modalı ──────────────────────────────────────────
    var searchBtn   = document.getElementById('header-search-btn');
    var searchModal = document.getElementById('search-modal');
    var overlay     = document.getElementById('search-modal-overlay');
    var content     = document.getElementById('search-modal-content');
    var closeBtn    = document.getElementById('search-modal-close');
    var searchInput = document.getElementById('search-modal-input');
    if (!searchBtn || !searchModal) return;

    function openModal() {
        searchModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                overlay.style.background = 'rgba(12,32,24,0.6)';
                content.style.opacity   = '1';
                content.style.transform = 'scale(1) translateY(0)';
                setTimeout(function () { searchInput && searchInput.focus(); }, 150);
            });
        });
    }

    function closeModal() {
        overlay.style.background = 'rgba(12,32,24,0)';
        content.style.opacity   = '0';
        content.style.transform = 'scale(0.94) translateY(-12px)';
        document.body.style.overflow = '';
        setTimeout(function () {
            searchModal.style.display = 'none';
            if (searchInput) searchInput.value = '';
            searchBtn.focus();
        }, 300);
    }

    searchBtn.addEventListener('click', openModal);
    closeBtn && closeBtn.addEventListener('click', closeModal);
    overlay && overlay.addEventListener('click', closeModal);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchModal.style.display === 'flex') closeModal();
    });
}());
</script>
