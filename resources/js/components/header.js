/**
 * Alpine component for the site header: scroll state, hide-on-scroll,
 * mega menu and mobile menu. Exposes open/close to the smooth-scroll layer
 * through custom events so Lenis can pause while the menu is open.
 */
const SCROLL_THRESHOLD = 24;
const HIDE_AFTER = 320;

export default function siteHeader() {
    return {
        scrolled: false,
        hidden: false,
        menuOpen: false,
        megaOpen: false,
        activitiesOpen: false,
        lastY: 0,

        init() {
            this.onScroll = this.onScroll.bind(this);
            window.addEventListener('scroll', this.onScroll, { passive: true });
            this.onScroll();
            this.$watch('menuOpen', (open) => {
                window.dispatchEvent(new CustomEvent(open ? 'scroll:lock' : 'scroll:unlock'));
                if (!open) this.activitiesOpen = false;
            });
            window.addEventListener('page:leave', () => this.closeAll());
        },

        onScroll() {
            const y = window.scrollY;
            this.scrolled = y > SCROLL_THRESHOLD;
            const delta = y - this.lastY;
            if (Math.abs(delta) > 6) {
                this.hidden = delta > 0 && y > HIDE_AFTER;
                this.lastY = y;
            }
            if (this.megaOpen && delta > 40) this.megaOpen = false;
        },

        toggleMenu() {
            this.menuOpen = !this.menuOpen;
            this.megaOpen = false;
        },

        closeAll() {
            this.menuOpen = false;
            this.megaOpen = false;
        },

        destroy() {
            window.removeEventListener('scroll', this.onScroll);
        },
    };
}
