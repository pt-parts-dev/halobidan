import './bootstrap';

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js?v=5').catch((error) => {
            console.error('Service worker registration failed:', error);
        });
    });
}

const isStandalone = () =>
    window.matchMedia('(display-mode: standalone)').matches ||
    window.navigator.standalone === true;

const isMobileDevice = () =>
    /android|iphone|ipad|ipod|mobile/i.test(window.navigator.userAgent || '');

const canShowInstallPrompt = () => {
    if (!isMobileDevice()) return false;
    if (isStandalone()) return false;
    if (localStorage.getItem('pwa_install_dismissed') === '1') return false;
    return true;
};

const createInstallBanner = () => {
    const banner = document.createElement('div');
    banner.id = 'pwa-install-banner';
    banner.setAttribute(
        'style',
        [
            'position:fixed',
            'left:50%',
            'bottom:18px',
            'transform:translateX(-50%)',
            'z-index:99999',
            'width:min(560px,calc(100vw - 24px))',
            'border-radius:14px',
            'padding:12px 14px',
            'background:#111827',
            'color:#fff',
            'box-shadow:0 12px 28px rgba(0,0,0,.22)',
            'font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif',
            'display:none',
            'align-items:center',
            'justify-content:space-between',
            'gap:12px'
        ].join(';')
    );

    banner.innerHTML = `
        <div style="font-size:14px;line-height:1.35;">
            Install aplikasi ini untuk akses lebih cepat dari home screen.
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <button type="button" data-pwa-install style="border:0;border-radius:10px;padding:8px 12px;font-size:13px;font-weight:600;background:#ec1686;color:#fff;cursor:pointer;">Install</button>
            <button type="button" data-pwa-close style="border:1px solid rgba(255,255,255,.28);border-radius:10px;padding:8px 10px;font-size:13px;background:transparent;color:#fff;cursor:pointer;">Nanti</button>
        </div>
    `;

    document.body.appendChild(banner);
    return banner;
};

window.addEventListener('load', () => {
    if (!canShowInstallPrompt()) return;

    const banner = createInstallBanner();
    const installButton = banner.querySelector('[data-pwa-install]');
    const closeButton = banner.querySelector('[data-pwa-close]');
    let deferredPrompt = null;

    const showBanner = () => {
        if (!canShowInstallPrompt()) return;
        banner.style.display = 'flex';
    };

    const hideBanner = () => {
        banner.style.display = 'none';
    };

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
        installButton.textContent = 'Install';
        showBanner();
    });

    installButton?.addEventListener('click', async () => {
        if (!deferredPrompt) {
            alert('Buka menu browser (ikon titik tiga) lalu pilih "Add to Home screen" atau "Install app".');
            return;
        }
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if (outcome === 'accepted') {
            hideBanner();
        }
        deferredPrompt = null;
    });

    closeButton?.addEventListener('click', () => {
        localStorage.setItem('pwa_install_dismissed', '1');
        hideBanner();
    });

    window.addEventListener('appinstalled', () => {
        localStorage.removeItem('pwa_install_dismissed');
        hideBanner();
    });

    // Fallback: beberapa browser/device tidak memicu beforeinstallprompt.
    window.setTimeout(() => {
        if (!deferredPrompt && canShowInstallPrompt()) {
            installButton.textContent = 'Cara Install';
            showBanner();
        }
    }, 3000);
});
