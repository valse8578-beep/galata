document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileToggle');
    const mainNav = document.getElementById('mainNav');
    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
    }

    document.querySelectorAll('.faq-q').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('.faq-item').classList.toggle('open'));
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Sürekli Canlı Saat & Sürekli Dönen Bildirim Animasyonu
    const clockEl = document.getElementById('vgClock');
    const miniEl = document.getElementById('vgMiniTime');
    const dateEl = document.getElementById('vgDate');
    const notifsEl = document.getElementById('vgNotifs');

    function updateVgClock() {
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        if (clockEl) clockEl.textContent = `${hh}:${mm}`;
        if (miniEl) miniEl.textContent = `${hh}:${mm}`;
        if (dateEl) {
            const fmt = now.toLocaleDateString('tr-TR', { weekday: 'long', day: 'numeric', month: 'long' });
            dateEl.textContent = fmt.charAt(0).toLocaleUpperCase('tr-TR') + fmt.slice(1);
        }
    }

    function replayNotifsLoop() {
        if (!notifsEl) return;
        const cards = notifsEl.querySelectorAll('.vg-notif');
        cards.forEach(card => card.classList.add('vg-loop-hide'));
        setTimeout(() => {
            cards.forEach((card, i) => {
                setTimeout(() => {
                    card.classList.remove('vg-loop-hide');
                    card.classList.remove('vg-pop');
                    void card.offsetWidth;
                    card.classList.add('vg-pop');
                }, i * 320);
            });
        }, 450);
    }

    if (clockEl || miniEl || dateEl) {
        updateVgClock();
        setInterval(updateVgClock, 1000);
    }
    if (notifsEl) {
        setInterval(replayNotifsLoop, 5500);
    }
});
