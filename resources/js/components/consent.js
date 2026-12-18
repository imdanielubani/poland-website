/**
 * Cookie consent. The site sets only strictly necessary cookies today; this
 * component records the visitor's choice for optional categories so that any
 * future analytics can be loaded only after consent (listen for "consent:changed").
 */
const COOKIE = 'ravhold_consent';
const MAX_AGE = 60 * 60 * 24 * 365; // 12 months
const VERSION = 1;

function read() {
    const raw = document.cookie.split('; ').find((c) => c.startsWith(`${COOKIE}=`));
    if (!raw) return null;
    try {
        const value = JSON.parse(decodeURIComponent(raw.split('=')[1]));
        return value.v === VERSION ? value : null;
    } catch {
        return null;
    }
}

function write(prefs) {
    const value = encodeURIComponent(JSON.stringify({ v: VERSION, analytics: !!prefs.analytics, t: Date.now() }));
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${COOKIE}=${value}; Max-Age=${MAX_AGE}; Path=/; SameSite=Lax${secure}`;
}

export default function cookieConsent() {
    return {
        bannerOpen: false,
        panelOpen: false,
        analytics: false,

        init() {
            const saved = read();
            if (saved) {
                this.analytics = saved.analytics;
            } else {
                // Defer so the banner never competes with the hero entrance.
                setTimeout(() => (this.bannerOpen = true), 1200);
            }
            window.addEventListener('consent:open', () => this.openPanel());
        },

        openPanel() {
            this.bannerOpen = false;
            this.panelOpen = true;
        },

        save(analytics) {
            this.analytics = analytics;
            write({ analytics });
            this.bannerOpen = false;
            this.panelOpen = false;
            window.dispatchEvent(new CustomEvent('consent:changed', { detail: { analytics } }));
        },

        acceptNecessary() {
            this.save(false);
        },

        acceptAll() {
            this.save(true);
        },
    };
}
