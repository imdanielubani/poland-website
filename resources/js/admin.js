/**
 * Administration entry point — no motion libraries, only Alpine for UI state.
 */
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

Alpine.plugin(collapse);
Alpine.plugin(focus);

/** Confirmation for destructive forms: <form x-data x-on:submit="confirmSubmit($event, 'Delete this item?')"> */
window.confirmSubmit = (event, message) => {
    if (!window.confirm(message)) event.preventDefault();
};

window.Alpine = Alpine;
Alpine.start();
