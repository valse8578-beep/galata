document.addEventListener('DOMContentLoaded', () => {
    const themeBtn = document.getElementById('themeToggle');
    if (localStorage.getItem('vg_theme') === 'dark') document.body.classList.add('dark');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            localStorage.setItem('vg_theme', document.body.classList.contains('dark') ? 'dark' : 'light');
        });
    }

    const menuBtn = document.getElementById('mobileSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    if (menuBtn && sidebar) menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));

    // KPI count-up
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        if (target === 0) return;
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 24));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) { el.textContent = target; clearInterval(timer); }
            else { el.textContent = current; }
        }, 22);
    });

    // Ülke seçimine göre Aracı Kurum otomatik ayarlama
    const countryProviderMap = {
        'İtalya': 'iDATA',
        'Almanya': 'iDATA',
        'Fransa': 'VFS Global',
        'Hollanda': 'VFS Global',
        'Yunanistan': 'Kosmos Vize',
        'İspanya': 'BLS International',
        'İngiltere': 'TLScontact',
        'ABD': 'Büyükelçilik / Konsolosluk',
        'Kanada': 'VFS Global',
        'Avusturya': 'VFS Global',
        'Belçika': 'VFS Global',
        'İsviçre': 'VFS Global',
        'Portekiz': 'VFS Global',
        'Çekya': 'VFS Global',
        'Polonya': 'VFS Global',
        'Macaristan': 'AS Visa',
        'Norveç': 'VFS Global',
        'İsveç': 'VFS Global',
        'Danimarka': 'VFS Global',
        'Finlandiya': 'VFS Global'
    };

    const countrySelect = document.getElementById('clientCountrySelect');
    const providerSelect = document.getElementById('clientProviderSelect');
    const providerBadge = document.getElementById('autoProviderHint');
    function syncProvider() {
        if (!countrySelect || !providerSelect) return;
        const mapped = countryProviderMap[countrySelect.value];
        if (mapped) {
            let exists = false;
            for (const opt of providerSelect.options) {
                if (opt.value === mapped || opt.text === mapped) {
                    providerSelect.value = opt.value;
                    exists = true;
                    break;
                }
            }
            if (!exists) {
                const newOpt = new Option(mapped, mapped, true, true);
                providerSelect.add(newOpt);
            }
            if (providerBadge) providerBadge.textContent = `Otomatik eşleşti: ${countrySelect.value} → ${mapped}`;
        }
    }
    if (countrySelect && providerSelect) {
        countrySelect.addEventListener('change', syncProvider);
        syncProvider();
    }

    // Modal handlers
    document.querySelectorAll('[data-open-modal]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.openModal);
            if (target) target.classList.add('open');
        });
    });
    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('.modal-backdrop')?.classList.remove('open'));
    });
    document.querySelectorAll('.modal-backdrop').forEach(bg => {
        bg.addEventListener('click', (e) => { if (e.target === bg) bg.classList.remove('open'); });
    });

    const toast = document.getElementById('toastMsg');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity .3s ease';
            setTimeout(() => toast.remove(), 350);
        }, 3600);
    }

    // Bildirim zili & otomatik yenileme
    let notifTimer = null;
    const notifBadge = document.getElementById('notifBadge');
    const refreshSel = document.getElementById('refreshInterval');
    async function checkNotifications() {
        if (!notifBadge || document.hidden) return;
        try {
            const base = window.location.pathname.includes('/yonetim/')
                ? window.location.pathname.split('/yonetim/')[0] + '/yonetim/api/notifications.php'
                : '/yonetim/api/notifications.php';
            const res = await fetch(base);
            if (!res.ok) return;
            const data = await res.json();
            const c = data.count || 0;
            notifBadge.innerHTML = `<i class="fa-solid fa-bell"></i> ${c}`;
            notifBadge.style.borderColor = c > 0 ? '#f59e0b' : '';
            notifBadge.style.color = c > 0 ? '#f59e0b' : '';
            notifBadge.title = `Mesaj: ${data.unread_messages || 0} | Bot Uyarısı: ${data.bot_alerts || 0} | Boşta Müşteri: ${data.unassigned_clients || 0}`;
        } catch (e) {}
    }
    function setupNotifTimer() {
        if (notifTimer) clearInterval(notifTimer);
        if (!refreshSel) return;
        const ms = parseInt(refreshSel.value, 10);
        if (ms > 0) notifTimer = setInterval(checkNotifications, ms);
    }
    if (notifBadge) {
        notifBadge.addEventListener('click', checkNotifications);
        checkNotifications();
    }
    if (refreshSel) {
        refreshSel.addEventListener('change', setupNotifTimer);
        setupNotifTimer();
    }

});
