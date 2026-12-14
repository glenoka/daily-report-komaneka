import './bootstrap';
import { initListPasteHandler } from './list-normalizer';
import { initBlueMonkeyLogo } from './blue-monkey-logo';

const onDomReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

// Initialize paste auto-clean handler
onDomReady(() => initListPasteHandler());

// Initialize Blue Monkey header mascot (no-op on pages without it)
onDomReady(() => initBlueMonkeyLogo());

// Load the Popover polyfill only in browsers that do not implement it.
const popoverReady = Object.hasOwn(HTMLElement.prototype, 'popover')
    ? Promise.resolve()
    : (() => {
        document.documentElement.setAttribute('data-popover-polyfill-pending', '');

        return import('@oddbird/popover-polyfill')
            .catch((error) => console.error('Failed to load the Popover polyfill', error))
            .finally(() => document.documentElement.removeAttribute('data-popover-polyfill-pending'));
    })();

popoverReady.then(() => import('./report-actions-menu.js')).then(({ initReportActionsMenu }) => {
    onDomReady(() => initReportActionsMenu());
    document.addEventListener('livewire:update', () => initReportActionsMenu());
});
