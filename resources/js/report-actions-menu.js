const TRIGGER_SELECTOR = '[data-report-actions-trigger]';
const MENU_SELECTOR = '[data-report-actions-menu]';
const ITEM_SELECTOR = '[data-report-actions-items]';
const ENTER_ON_OPEN = 'data-report-actions-enter';
const POINTER_FOCUS = 'data-report-actions-pointer-focus';

const initializedTriggers = new WeakSet();
const initializedGroups = new WeakSet();
let focusOutsideInstalled = false;
let announcementRegion;

const announce = (message) => {
    if (!announcementRegion) {
        announcementRegion = document.getElementById('report-actions-announcer');

        if (!announcementRegion) {
            announcementRegion = document.createElement('div');
            announcementRegion.id = 'report-actions-announcer';
            announcementRegion.className = 'sr-only';
            announcementRegion.setAttribute('role', 'status');
            announcementRegion.setAttribute('aria-live', 'polite');
            announcementRegion.setAttribute('aria-atomic', 'true');
            document.body.appendChild(announcementRegion);
        }
    }

    announcementRegion.textContent = '';
    window.setTimeout(() => {
        announcementRegion.textContent = message;
    }, 0);
};

const supportsCommands = () => 'commandForElement' in HTMLButtonElement.prototype;
const supportsAnchorPositioning = () =>
    typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && CSS.supports('position-area', 'block-end');

const isOpen = (menu) => {
    try {
        if (menu.matches(':popover-open')) {
            return true;
        }
    } catch (_) {
        // Older browsers do not understand :popover-open.
    }

    return menu.classList.contains('\\:popover-open');
};

const itemsIn = (group) =>
    [...group.querySelectorAll('button, a, [role="menuitem"]')]
        .filter((item) => item.closest('[focusgroup~="menu"]') === group)
        .filter((item) => !item.disabled && item.getAttribute('aria-disabled') !== 'true');

const focusItem = (item) => {
    if (item) {
        item.focus({ preventScroll: true });
    }
};

const focusFirstItem = (group) => focusItem(itemsIn(group)[0]);

const markEnterOnOpen = (menu) => menu.setAttribute(ENTER_ON_OPEN, '');

const triggerFor = (menu) =>
    document.querySelector(`[commandfor="${menu.id}"], [popovertarget="${menu.id}"]`);

const clearPointerFocus = (trigger) => trigger.removeAttribute(POINTER_FOCUS);

const restoreFocus = (trigger, pointer = false) => {
    if (!trigger) {
        return;
    }

    if (pointer) {
        trigger.setAttribute(POINTER_FOCUS, '');
        trigger.addEventListener('blur', () => clearPointerFocus(trigger), { once: true });
        trigger.addEventListener('keydown', () => clearPointerFocus(trigger), { once: true });
    }

    trigger.focus({ preventScroll: true });
};

const closeMenu = (menu, trigger, restoreFocusToTrigger = true) => {
    if (!isOpen(menu)) {
        return;
    }

    if (restoreFocusToTrigger) {
        restoreFocus(trigger);
    }

    if (typeof menu.hidePopover === 'function') {
        menu.hidePopover();
    } else {
        menu.removeAttribute('popover');
    }
};

const closeAllMenus = (restoreFocus = false) => {
    document.querySelectorAll(MENU_SELECTOR).forEach((menu) => {
        closeMenu(menu, triggerFor(menu), restoreFocus);
    });
};

const closeAfterFocusLeaves = (menu, trigger) => {
    window.setTimeout(() => {
        if (isOpen(menu) && !menu.contains(document.activeElement) && document.activeElement !== trigger) {
            closeMenu(menu, trigger, false);
        }
    }, 0);
};

const positionMenu = (menu, trigger) => {
    if (supportsAnchorPositioning()) {
        return;
    }

    const triggerRect = trigger.getBoundingClientRect();
    const menuRect = menu.getBoundingClientRect();
    const gap = 8;
    const viewportWidth = document.documentElement.clientWidth;
    const viewportHeight = document.documentElement.clientHeight;

    const left = Math.min(
        Math.max(gap, triggerRect.left),
        Math.max(gap, viewportWidth - menuRect.width - gap),
    );

    let top = triggerRect.bottom + gap;
    if (top + menuRect.height > viewportHeight - gap) {
        const above = triggerRect.top - gap - menuRect.height;
        top = above >= gap ? above : Math.max(gap, viewportHeight - menuRect.height - gap);
    }

    menu.style.position = 'fixed';
    menu.style.inset = 'auto';
    menu.style.margin = '0';
    menu.style.maxWidth = 'calc(100vw - 1rem)';
    menu.style.left = `${Math.round(left)}px`;
    menu.style.top = `${Math.round(top)}px`;
};

const clearPosition = (menu) => {
    menu.style.removeProperty('left');
    menu.style.removeProperty('top');
    menu.style.removeProperty('max-width');
};

const installFocusGroupFallback = (group) => {
    if ('focusGroup' in HTMLElement.prototype || initializedGroups.has(group)) {
        return;
    }

    initializedGroups.add(group);
    group.setAttribute('role', 'menu');

    group.querySelectorAll('button:not([role]), a:not([role])').forEach((item) => {
        item.setAttribute('role', 'menuitem');
    });

    group.addEventListener('keydown', (event) => {
        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) {
            return;
        }

        const items = itemsIn(group);
        const current = items.indexOf(document.activeElement);
        if (current < 0 || items.length === 0) {
            return;
        }

        const next = event.key === 'Home'
            ? 0
            : event.key === 'End'
                ? items.length - 1
                : (current + (event.key === 'ArrowUp' ? -1 : 1) + items.length) % items.length;

        event.preventDefault();
        event.stopImmediatePropagation();
        focusItem(items[next]);
    }, true);
};

const installFocusOutsideHandler = () => {
    if (focusOutsideInstalled) {
        return;
    }

    focusOutsideInstalled = true;
    document.addEventListener('focusin', (event) => {
        document.querySelectorAll(MENU_SELECTOR).forEach((menu) => {
            if (!isOpen(menu)) {
                return;
            }

            if (menu.contains(event.target)) {
                return;
            }

            const trigger = triggerFor(menu);
            if (trigger && trigger.contains(event.target)) {
                return;
            }

            closeMenu(menu, trigger, false);
        });
    });
};

export function initReportActionsMenu(root = document) {
    installFocusOutsideHandler();

    root.querySelectorAll(TRIGGER_SELECTOR).forEach((trigger) => {
        if (initializedTriggers.has(trigger)) {
            return;
        }

        const menuId = trigger.getAttribute('commandfor') ?? trigger.getAttribute('popovertarget');
        const nextSibling = trigger.nextElementSibling;
        const menu = (menuId && document.getElementById(menuId))
            || (nextSibling?.matches(MENU_SELECTOR) ? nextSibling : null);

        if (!menu) {
            return;
        }

        const group = menu.querySelector(ITEM_SELECTOR) || menu.querySelector('[focusgroup~="menu"]');
        if (!group) {
            return;
        }

        initializedTriggers.add(trigger);
        clearPointerFocus(trigger);

        if (!supportsCommands()) {
            trigger.setAttribute('popovertarget', menu.id);
            trigger.removeAttribute('commandfor');
            trigger.removeAttribute('command');
        }

        trigger.addEventListener('click', (event) => {
            if (event.detail === 0) {
                markEnterOnOpen(menu);
            } else {
                menu.removeAttribute(ENTER_ON_OPEN);
                clearPointerFocus(trigger);
            }
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                markEnterOnOpen(menu);

                if (isOpen(menu)) {
                    focusFirstItem(group);
                } else {
                    trigger.click();
                }
                return;
            }

            if (event.key === 'Escape' && isOpen(menu)) {
                event.preventDefault();
                closeMenu(menu, trigger);
                return;
            }

            if (event.key === 'Tab' && isOpen(menu)) {
                closeAfterFocusLeaves(menu, trigger);
            }
        });

        menu.addEventListener('toggle', (event) => {
            if (event.newState === 'open') {
                trigger.setAttribute('aria-expanded', 'true');
                positionMenu(menu, trigger);

                if (menu.hasAttribute(ENTER_ON_OPEN)) {
                    menu.removeAttribute(ENTER_ON_OPEN);
                    focusFirstItem(group);
                } else if (!menu.contains(document.activeElement) && document.activeElement !== trigger) {
                    restoreFocus(trigger);
                }
                return;
            }

            menu.removeAttribute(ENTER_ON_OPEN);
            trigger.setAttribute('aria-expanded', 'false');
            clearPosition(menu);

            if (menu.contains(document.activeElement)) {
                restoreFocus(trigger);
            }
        });

        group.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                closeMenu(menu, trigger);
                return;
            }

            if (event.key === 'Tab' && isOpen(menu)) {
                closeAfterFocusLeaves(menu, trigger);
            }
        });

        group.addEventListener('click', (event) => {
            const item = event.target.closest('button, a');
            if (!item || item.closest('[focusgroup~="menu"]') !== group) {
                return;
            }

            const pointer = event.detail > 0;
            announce(item.textContent.trim() || item.getAttribute('aria-label') || 'Command');
            restoreFocus(trigger, pointer);
            closeAllMenus(false);
        });

        if (typeof window.matchMedia === 'function' && window.matchMedia('(hover: hover)').matches) {
            group.addEventListener('pointerover', (event) => {
                const candidate = event.target.closest('button, a');

                if (!candidate || candidate.closest('[focusgroup~="menu"]') !== group || candidate.disabled) {
                    return;
                }

                focusItem(candidate);
            });
        }

        installFocusGroupFallback(group);
    });
}
