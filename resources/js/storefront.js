const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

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

    document.querySelectorAll('[data-cart-count]').forEach((element) => {
        element.textContent = String(count);
    });
}

function updateFavoriteButton(form, isFavorite) {
    const button = form.querySelector('[data-favorite-button]');
    if (!button) return;

    button.dataset.favoriteState = isFavorite ? 'active' : 'inactive';
    button.classList.toggle('is-active', isFavorite);
    button.setAttribute('aria-pressed', isFavorite ? 'true' : 'false');
    button.setAttribute('aria-label', isFavorite ? 'Remove from saved dishes' : 'Save this dish');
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
    if (data.order_total !== undefined) {
        const total = document.querySelector('[data-cart-total]');
        if (total) total.textContent = `${Number(data.order_total).toFixed(2)} EGP`;
    }
}

async function submitAsyncForm(form) {
    const kind = form.dataset.asyncForm;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton?.textContent;

    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) return;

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
            throw new Error(firstValidationError || payload.message || 'Something went wrong. Please try again.');
        }

        if (kind === 'cart' || kind === 'cart-adjust' || kind === 'cart-remove') {
            updateCartCount(payload.cart_count);
            updateCartLine(payload);
            if (kind === 'cart' && submitButton) {
                submitButton.textContent = 'Added ✓';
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
                    heading.textContent = 'No saved dishes on this page.';

                    const description = document.createElement('p');
                    description.textContent = 'Choose another page or explore the menu for something good.';

                    emptyState.append(symbol, heading, description);
                    grid.replaceWith(emptyState);
                }
            }
        }

        if (kind === 'checkout' && payload.redirect_url) {
            window.location.assign(payload.redirect_url);
            return;
        }

        showToast(payload.message || 'Done.');
    } catch (error) {
        showToast(error instanceof Error ? error.message : 'Something went wrong. Please try again.');
    } finally {
        submitButton?.removeAttribute('disabled');
        form.classList.remove('is-loading');
    }
}

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-async-form]');
    if (!form) return;

    event.preventDefault();
    submitAsyncForm(form);
});

// Catalog and saved-dish pagination: replace only the result fragment, not the entire page.
document.addEventListener('click', async (event) => {
    const link = event.target.closest('[data-ajax-pagination] a');
    if (!link || link.origin !== window.location.origin) return;

    event.preventDefault();
    const currentResults = document.querySelector('[data-catalog-results]');
    if (!currentResults) return;

    currentResults.classList.add('catalog-results-loading');

    try {
        const response = await fetch(link.href, {
            credentials: 'same-origin',
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) throw new Error('Could not load this page of results.');

        const html = await response.text();
        const documentFragment = new DOMParser().parseFromString(html, 'text/html');
        const nextResults = documentFragment.querySelector('[data-catalog-results]');

        if (!nextResults) throw new Error('The results could not be displayed.');

        currentResults.replaceWith(nextResults);
        window.history.pushState({}, '', link.href);
    } catch (error) {
        showToast(error instanceof Error ? error.message : 'Could not load results.');
        currentResults.classList.remove('catalog-results-loading');
    }
});

window.addEventListener('popstate', async () => {
    const currentResults = document.querySelector('[data-catalog-results]');
    if (!currentResults) return;

    currentResults.classList.add('catalog-results-loading');

    try {
        const response = await fetch(window.location.href, {
            credentials: 'same-origin',
            headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) throw new Error('Could not restore the previous results.');

        const html = await response.text();
        const parsed = new DOMParser().parseFromString(html, 'text/html');
        const nextResults = parsed.querySelector('[data-catalog-results]');
        if (nextResults) currentResults.replaceWith(nextResults);
    } catch (error) {
        showToast(error instanceof Error ? error.message : 'Could not restore results.');
        currentResults.classList.remove('catalog-results-loading');
    }
});

// Mobile navigation.
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-menu-toggle]');
    if (!toggle) return;

    const menu = document.querySelector('[data-mobile-menu]');
    if (!menu) return;

    const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
    toggle.setAttribute('aria-label', isExpanded ? 'Open menu' : 'Close menu');
    menu.hidden = isExpanded;
});

// Copy discount codes.
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy-text]');
    if (!button) return;

    try {
        await navigator.clipboard.writeText(button.dataset.copyText || '');
        showToast('Discount code copied.');
    } catch {
        showToast('Copy is not available in this browser.');
    }
});
