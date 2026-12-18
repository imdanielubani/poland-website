/**
 * Public site entry point.
 * Alpine handles small UI state (menus, accordions, consent); GSAP handles motion.
 */
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import siteHeader from './components/header';
import cookieConsent from './components/consent';

Alpine.plugin(collapse);
Alpine.plugin(focus);
Alpine.data('siteHeader', siteHeader);
Alpine.data('cookieConsent', cookieConsent);

window.Alpine = Alpine;
Alpine.start();

// Motion is loaded on demand and skipped entirely for reduced-motion users.
if (document.documentElement.classList.contains('motion-ok')) {
    import('./motion/index.js')
        .then(({ initMotion }) => initMotion())
        .catch(() => document.documentElement.classList.remove('motion-ok'));
}
