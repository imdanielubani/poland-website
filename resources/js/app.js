/**
 * Public site entry point.
 * Alpine handles small UI state (menus, accordions, consent); GSAP handles motion.
 */
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import siteHeader from './components/header';

Alpine.plugin(collapse);
Alpine.plugin(focus);
Alpine.data('siteHeader', siteHeader);

window.Alpine = Alpine;
Alpine.start();
