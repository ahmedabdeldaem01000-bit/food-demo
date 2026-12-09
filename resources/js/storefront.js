const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

const storefrontMessages = (() => {
    const node = document.getElementById('storefront-ui-messages');
    if (!node) return {};
    try { return JSON.parse(node.textContent || '{}'); } catch { return {}; }
})();
const uiMessage = (key, fallback) => storefrontMessages[key] || fallback;

let toastTimer;

function showToast(message) {
    const toast = document.getElementById('app-toast');
    if (!toast || !message) return;

    toast.textContent = message;
    toast.hidden = false;
    requestAnimationFrame(() => toast.classList.add('is-visible'));

    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
        window.setTimeout(() => { toast.hidden = true; }, 200);
    }, 2600);
}

function updateCartCount(count) {
    if (!Number.isFinite(Number(count))) return;

    document.querySelectorAll('[data-cart-count], [data-cart-items-count], [data-cart-summary-count]').forEach((element) => {
        element.textContent = String(count);
    });
}

function updateFavoriteButton(form, isFavorite) {
    const button = form.querySelector('[data-favorite-button]');
    if (!button) return;

    button.dataset.favoriteState = isFavorite ? 'active' : 'inactive';
    button.classList.toggle('is-active', isFavorite);
    button.setAttribute('aria-pressed', isFavorite ? 'true' : 'false');
    button.setAttribute('aria-label', isFavorite ? uiMessage('removeSaved', 'Remove from saved dishes') : uiMessage('saveDish', 'Save this dish'));
    button.textContent = isFavorite ? '♥' : '♡';
}

function updateCartLine(data) {
    if (data.product_id) {
        const item = document.querySelector(`[data-cart-item="${CSS.escape(String(data.product_id))}"]`);

        if (item && Number(data.quantity) <= 0) {
            item.remove();
            const remainingItems = document.querySelectorAll('[data-cart-item]').length;
            if (remainingItems === 0) window.location.reload();
        } else if (item) {
            const quantity = item.querySelector('[data-cart-quantity]');
            const itemTotal = item.querySelector('[data-item-total]');
            if (quantity) quantity.textContent = String(data.quantity);
            if (itemTotal && data.item_total !== undefined) {
                itemTotal.textContent = `${Number(data.item_total).toFixed(2)} EGP`;
            }
        }
    }

    if (data.subtotal !== undefined) {
        const subtotal = document.querySelector('[data-cart-subtotal]');
        if (subtotal) subtotal.textContent = `${Number(data.subtotal).toFixed(2)} EGP`;
    }
    if (data.discount_amount !== undefined) {
        const discount = document.querySelector('[data-cart-discount]');
        if (discount) discount.textContent = `−${Number(data.discount_amount).toFixed(2)} EGP`;
    }
    if (data.discount_code === null) {
        document.querySelector('[data-cart-discount-row]')?.remove();
        document.querySelector('[data-cart-discount-remove]')?.remove();
        const discountForm = document.querySelector('[data-cart-discount-form]');
        if (discountForm) discountForm.hidden = false;
    }
    if (data.order_total !== undefined) {
        const total = document.querySelector('[data-cart-total]');
        if (total) total.textContent = `${Number(data.order_total).toFixed(2)} EGP`;
    }
}

async function submitAsyncForm(form) {
    const kind = form.dataset.asyncForm;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton?.textContent;

    if (form.dataset.submitting === 'true') return;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) return;

    form.dataset.submitting = 'true';

    submitButton?.setAttribute('disabled', 'disabled');
    form.classList.add('is-loading');

    try {
        const response = await fetch(form.action, {
            method: form.method.toUpperCase(),
            body: new FormData(form),
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
            },
        });

        const payload = await response.json().catch(() => ({}));

        if (!response.ok) {
            const firstValidationError = payload.errors
                ? Object.values(payload.errors).flat()[0]
                : null;
            throw new Error(firstValidationError || payload.message || uiMessage('somethingWrong', 'Something went wrong. Please try again.'));
        }

        if (kind === 'cart' || kind === 'cart-adjust' || kind === 'cart-remove') {
            updateCartCount(payload.cart_count);
            updateCartLine(payload);
            if (kind === 'cart' && submitButton) {
                submitButton.textContent = uiMessage('added', 'Added ✓');
                window.setTimeout(() => { submitButton.textContent = originalText; }, 1600);
            }
        }

        if (kind === 'favorite') {
            updateFavoriteButton(form, Boolean(payload.is_favorite));

            const favoritesResults = form.closest('[data-favorites-results]');
            if (favoritesResults && !payload.is_favorite) {
                form.closest('.food-card')?.remove();

                const grid = favoritesResults.querySelector('.food-grid');
                if (grid && grid.querySelectorAll('.food-card').length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'empty-state';

                    const symbol = document.createElement('span');
                    symbol.setAttribute('aria-hidden', 'true');
                    symbol.textContent = '♡';

                    const heading = document.createElement('h2');
                    heading.textContent = uiMessage('noSaved', 'No saved dishes on this page.');

                    const description = document.createElement('p');
                    description.textContent = uiMessage('savedHint', 'Choose another page or explore the menu for something good.');

                    emptyState.append(symbol, heading, description);
                    grid.replaceWith(emptyState);
                }
            }
        }

        if (kind === 'checkout' && payload.redirect_url) {
            window.location.assign(payload.redirect_url);
            return;
        }

        showToast(payload.message || uiMessage('done', 'Done.'));
    } catch (error) {
        showToast(error instanceof Error ? error.message : uiMessage('somethingWrong', 'Something went wrong. Please try again.'));
    } finally {
        submitButton?.removeAttribute('disabled');
        form.classList.remove('is-loading');
        delete form.dataset.submitting;
    }
}

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-async-form]');
    if (!form) return;

    event.preventDefault();
    submitAsyncForm(form);
});

// Catalog and saved-dish pagination: replace only the result fragment, not the entire page.
async function replaceCatalogResults(url, updateHistory = false) {
    const currentResults = document.querySelector('[data-catalog-results]');
    if (!currentResults || currentResults.dataset.loading === 'true') return;

    currentResults.dataset.loading = 'true';
    currentResults.classList.add('catalog-results-loading');

    try {
        const response = await fetch(url, {
            credentials: 'same-origin',
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) throw new Error(uiMessage('couldNotLoad', 'Could not load this page of results.'));

        const html = await response.text();
        const parsedDocument = new DOMParser().parseFromString(html, 'text/html');
        const nextResults = parsedDocument.querySelector('[data-catalog-results]');

        if (!nextResults) throw new Error(uiMessage('resultsUnavailable', 'The results could not be displayed.'));

        currentResults.replaceWith(nextResults);

        if (updateHistory) {
            window.history.pushState({}, '', url);
        }
    } catch (error) {
        showToast(error instanceof Error ? error.message : 'Could not load results.');
        if (currentResults.isConnected) {
            currentResults.classList.remove('catalog-results-loading');
            delete currentResults.dataset.loading;
        }
    }
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-ajax-pagination] a');
    if (!link || link.origin !== window.location.origin) return;

    event.preventDefault();
    replaceCatalogResults(link.href, true);
});

window.addEventListener('popstate', () => {
    replaceCatalogResults(window.location.href);
});

// Mobile menu: touch, pointer, keyboard, outside-close and focus restoration.
(() => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    const header = document.querySelector('[data-site-header]');
    if (!toggle || !menu || !header) return;

    const closeMenu = (restoreFocus = false) => {
        if (menu.hidden) return;
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', toggle.dataset.openLabel || 'Open menu');
        if (restoreFocus) toggle.focus({ preventScroll: true });
    };

    const openMenu = () => {
        menu.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', toggle.dataset.closeLabel || 'Close menu');
        const firstControl = menu.querySelector('a[href], button:not([disabled])');
        window.requestAnimationFrame(() => firstControl?.focus({ preventScroll: true }));
    };

    toggle.addEventListener('click', () => {
        if (menu.hidden) openMenu();
        else closeMenu(true);
    });

    document.addEventListener('pointerdown', (event) => {
        if (!menu.hidden && !header.contains(event.target)) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) closeMenu(true);
    });

    menu.addEventListener('click', (event) => {
        if (event.target.closest('[data-menu-link]')) closeMenu();
    });
})();

// Copy discount codes.
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy-text]');
    if (!button) return;

    try {
        await navigator.clipboard.writeText(button.dataset.copyText || '');
        showToast(uiMessage('copySuccess', 'Discount code copied.'));
    } catch {
        showToast(uiMessage('copyUnavailable', 'Copy is not available in this browser.'));
    }
});

// Persistent appearance preference. The first paint is selected in the <head> to avoid flashing.
(() => {
    const root = document.documentElement;
    const themeMeta = document.querySelector('[data-theme-color]');
    const media = window.matchMedia?.('(prefers-color-scheme: dark)');
    const preferenceKey = 'foodify-theme';

    const getStoredPreference = () => {
        try {
            const value = window.localStorage.getItem(preferenceKey);
            return value === 'dark' || value === 'light' ? value : null;
        } catch {
            return null;
        }
    };

    const syncThemeControls = (theme) => {
        const nextLabel = theme === 'dark' ? 'light' : 'dark';

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const label = button.dataset[`${nextLabel}Label`] || (nextLabel === 'light' ? 'Switch to light mode' : 'Switch to dark mode');
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');

            const text = button.querySelector('[data-theme-toggle-label]');
            if (text) text.textContent = label;
        });
    };

    const applyTheme = (theme, { persist = false, manual = false } = {}) => {
        const nextTheme = theme === 'dark' ? 'dark' : 'light';
        root.dataset.theme = nextTheme;
        root.dataset.themePreference = manual ? 'manual' : 'system';
        root.style.colorScheme = nextTheme;
        if (themeMeta) themeMeta.content = nextTheme === 'dark' ? '#111a15' : '#f8f5ed';
        syncThemeControls(nextTheme);

        if (persist) {
            try { window.localStorage.setItem(preferenceKey, nextTheme); } catch { /* The control remains usable when storage is blocked. */ }
        }
    };

    applyTheme(root.dataset.theme || (media?.matches ? 'dark' : 'light'));

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-theme-toggle]');
        if (!button) return;

        const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.classList.add('theme-transitioning');
        applyTheme(nextTheme, { persist: true, manual: true });
        window.setTimeout(() => root.classList.remove('theme-transitioning'), 420);
    });

    media?.addEventListener?.('change', (event) => {
        if (root.dataset.themePreference === 'manual' || getStoredPreference()) return;
        applyTheme(event.matches ? 'dark' : 'light');
    });
})();

// Foodify motion: scroll reveals, a tiny progress ribbon, and plate-ripple touch feedback.
(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
    const main = document.querySelector('.site-main');
    const arrival = document.querySelector('[data-foodify-arrival]');
    const progress = document.querySelector('[data-scroll-progress]');

    if (arrival) arrival.addEventListener('animationend', () => arrival.remove(), { once: true });

    if (main && !reducedMotion) {
        const revealTargets = main.querySelectorAll([
            ':scope > .page-container > section',
            '.home-hero-slider',
            '.section-intro',
            '.food-card',
            '.category-feature',
            '.product-detail',
            '.cart-line',
            '.cart-summary',
            '.notification-item',
            '.surface',
            '.auth-card',
            '.coupon-card',
            '.order-card',
            '.empty-state',
        ].join(','));

        revealTargets.forEach((element, index) => {
            if (element.dataset.motionReveal !== undefined) return;
            element.dataset.motionReveal = '';
            element.style.setProperty('--foodify-stagger', String(index % 8));
        });

        const motionTargets = main.querySelectorAll('[data-motion-reveal]');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-in-view');
                    currentObserver.unobserve(entry.target);
                });
            }, { root: null, rootMargin: '0px 0px -7% 0px', threshold: 0.08 });

            motionTargets.forEach((element) => observer.observe(element));
        } else {
            motionTargets.forEach((element) => element.classList.add('is-in-view'));
        }

        root.dataset.motion = 'ready';
    } else {
        root.dataset.motion = 'reduced';
        main?.querySelectorAll('[data-motion-reveal]').forEach((element) => element.classList.add('is-in-view'));
    }

    if (progress) {
        let ticking = false;
        const updateProgress = () => {
            const scrollable = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const percentage = Math.min(100, Math.max(0, (window.scrollY / scrollable) * 100));
            progress.style.setProperty('--scroll-progress', `${percentage}%`);
            progress.setAttribute('aria-valuenow', String(Math.round(percentage)));
            progress.style.setProperty('--scroll-scale', String(percentage / 100));
            ticking = false;
        };

        const scheduleProgress = () => {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(updateProgress);
        };

        window.addEventListener('scroll', scheduleProgress, { passive: true });
        window.addEventListener('resize', scheduleProgress, { passive: true });
        updateProgress();
    }

    if (reducedMotion) return;

    const interactiveSelector = 'button, .button, .favorite-button, .food-card__media, .category-feature, [data-theme-toggle]';
    let activeTarget = null;

    document.addEventListener('pointerdown', (event) => {
        if (event.button !== 0) return;
        const target = event.target.closest(interactiveSelector);
        if (!target || target.disabled || target.getAttribute('aria-disabled') === 'true') return;

        activeTarget = target;
        target.classList.add('is-pressed');

        if (event.pointerType === 'touch' && (target.matches('.button--add, [data-menu-toggle], [data-theme-toggle]'))) {
            try { window.navigator.vibrate?.(7); } catch { /* Haptics are optional. */ }
        }

        if (target.matches('.button, .favorite-button, .food-card__media, .category-feature, [data-theme-toggle]')) {
            const bounds = target.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.className = 'foodify-ripple';
            ripple.setAttribute('aria-hidden', 'true');
            ripple.style.left = `${event.clientX - bounds.left}px`;
            ripple.style.top = `${event.clientY - bounds.top}px`;

            if (window.getComputedStyle(target).position === 'static') target.style.position = 'relative';
            if (target.matches('button, .button, .favorite-button, [data-theme-toggle]')) target.style.overflow = 'hidden';
            target.append(ripple);
            ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
        }
    }, { passive: true });

    const releasePress = () => {
        activeTarget?.classList.remove('is-pressed');
        activeTarget = null;
    };

    document.addEventListener('pointerup', releasePress, { passive: true });
    document.addEventListener('pointercancel', releasePress, { passive: true });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) releasePress();
    });
})();
