/**
 * Bonita Shop - Interactividad Modular (Carrito, Favoritos, Navegación y Pedidos)
 */
(function () {
    'use strict';

    const CONFIG = window.BONITA_CONFIG || {
        baseUrl: '',
        whatsappNumber: '595981456789',
        currency: 'Gs.',
        catalog: []
    };

    const STORAGE_KEYS = {
        CART: 'bonita_shop_cart_v1',
        WISHLIST: 'bonita_shop_wishlist_v1',
        PROFILE: 'bonita_shop_profile_v1'
    };

    const catalogMap = new Map();
    (CONFIG.catalog || []).forEach((item) => {
        catalogMap.set(Number(item.id), item);
    });

    /* --- Utilidades --- */
    function formatGuaranies(amount) {
        const num = Math.round(Number(amount) || 0);
        return CONFIG.currency + ' ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function readStorage(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : fallback;
        } catch (err) {
            return fallback;
        }
    }

    function writeStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch (err) {
            // Ignorar si el navegador restringe almacenamiento
        }
    }

    /* --- Notificación Sutil (Toast) --- */
    let toastTimer = null;
    function showToast(message) {
        const toast = document.getElementById('appToast');
        const toastMsg = document.getElementById('appToastMessage');
        if (!toast || !toastMsg) return;

        toastMsg.textContent = message;
        toast.classList.add('is-visible');

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove('is-visible');
        }, 2400);
    }

    /* --- Gestión del Carrito --- */
    function getCart() {
        const items = readStorage(STORAGE_KEYS.CART, []);
        return Array.isArray(items) ? items : [];
    }

    function saveCart(items) {
        writeStorage(STORAGE_KEYS.CART, items);
        updateHeaderBadges();
        renderCartPage();
    }

    function addToCart(productId, quantity = 1) {
        const id = Number(productId);
        const product = catalogMap.get(id);
        if (!product) return;

        const qty = Math.max(1, Math.min(50, Number(quantity) || 1));
        const cart = getCart();
        const existing = cart.find((item) => Number(item.id) === id);

        if (existing) {
            existing.qty = Math.min(50, existing.qty + qty);
        } else {
            cart.push({ id, qty });
        }

        saveCart(cart);
        showToast('Agregado al carrito: ' + product.name);
    }

    function updateCartQty(productId, newQty) {
        const id = Number(productId);
        let cart = getCart();

        if (newQty <= 0) {
            cart = cart.filter((item) => Number(item.id) !== id);
        } else {
            const target = cart.find((item) => Number(item.id) === id);
            if (target) {
                target.qty = Math.min(50, newQty);
            }
        }

        saveCart(cart);
    }

    function clearCart() {
        saveCart([]);
        showToast('Se vació el carrito de compras');
    }

    /* --- Gestión de Favoritos --- */
    function getWishlist() {
        const list = readStorage(STORAGE_KEYS.WISHLIST, []);
        return Array.isArray(list) ? list.map(Number) : [];
    }

    function toggleWishlist(productId) {
        const id = Number(productId);
        const product = catalogMap.get(id);
        let list = getWishlist();

        if (list.includes(id)) {
            list = list.filter((item) => item !== id);
            showToast('Eliminado de tus favoritos');
        } else {
            list.push(id);
            showToast(product ? 'Guardado en favoritos: ' + product.name : 'Guardado en favoritos');
        }

        writeStorage(STORAGE_KEYS.WISHLIST, list);
        updateHeaderBadges();
        syncWishlistButtons();
        renderFavoritesPage();
    }

    function syncWishlistButtons() {
        const list = getWishlist();
        document.querySelectorAll('[data-toggle-wishlist]').forEach((btn) => {
            const id = Number(btn.getAttribute('data-toggle-wishlist'));
            const active = list.includes(id);
            btn.classList.toggle('is-active', active);

            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = active ? 'bi bi-heart-fill' : 'bi bi-heart';
            }
        });
    }

    /* --- Contadores de Cabecera --- */
    function updateHeaderBadges() {
        const cartBadge = document.getElementById('cartCountBadge');
        const wishlistBadge = document.getElementById('wishlistCountBadge');

        if (cartBadge) {
            const totalQty = getCart().reduce((acc, item) => acc + (Number(item.qty) || 0), 0);
            cartBadge.textContent = String(totalQty);
        }

        if (wishlistBadge) {
            const favCount = getWishlist().length;
            wishlistBadge.textContent = String(favCount);
            wishlistBadge.style.display = favCount > 0 ? 'inline-flex' : 'none';
        }
    }

    /* --- Renderizado de la Página de Carrito --- */
    function renderCartPage() {
        const emptyState = document.getElementById('cartEmptyState');
        const filledLayout = document.getElementById('cartFilledLayout');
        const container = document.getElementById('cartItemsContainer');
        if (!emptyState || !filledLayout || !container) return;

        const cart = getCart().filter((entry) => catalogMap.has(Number(entry.id)));

        if (cart.length === 0) {
            emptyState.style.display = 'block';
            filledLayout.style.display = 'none';
            return;
        }

        emptyState.style.display = 'none';
        filledLayout.style.display = 'grid';

        let subtotal = 0;
        let totalCount = 0;

        container.innerHTML = cart.map((entry) => {
            const product = catalogMap.get(Number(entry.id));
            const lineTotal = product.price * entry.qty;
            subtotal += lineTotal;
            totalCount += entry.qty;
            const detailHref = CONFIG.baseUrl + 'index.php?page=producto&id=' + product.id;

            return `
                <div class="cart-item-row">
                    <a href="${escapeHtml(detailHref)}">
                        <img src="${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}" class="cart-item-img">
                    </a>
                    <div>
                        <a href="${escapeHtml(detailHref)}" class="cart-item-title">${escapeHtml(product.name)}</a>
                        <div class="cart-item-unit">${escapeHtml(product.category)} | ${formatGuaranies(product.price)} c/u</div>
                    </div>
                    <div class="qty-selector">
                        <button type="button" data-cart-dec="${product.id}" aria-label="Restar unidad"><i class="bi bi-dash" aria-hidden="true"></i></button>
                        <input type="text" value="${entry.qty}" readonly aria-label="Cantidad">
                        <button type="button" data-cart-inc="${product.id}" aria-label="Sumar unidad"><i class="bi bi-plus" aria-hidden="true"></i></button>
                    </div>
                    <div class="cart-item-subtotal">${formatGuaranies(lineTotal)}</div>
                    <button type="button" class="cart-remove-btn" data-cart-remove="${product.id}" aria-label="Eliminar producto" title="Eliminar">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            `;
        }).join('');

        const countEl = document.getElementById('summaryItemsCount');
        const subEl = document.getElementById('summarySubtotal');
        const totalEl = document.getElementById('summaryTotal');

        if (countEl) countEl.textContent = String(totalCount);
        if (subEl) subEl.textContent = formatGuaranies(subtotal);
        if (totalEl) totalEl.textContent = formatGuaranies(subtotal);
    }

    /* --- Renderizado de la Página de Favoritos --- */
    function renderFavoritesPage() {
        const emptyState = document.getElementById('favoritesEmptyState');
        const grid = document.getElementById('favoritesGridContainer');
        if (!emptyState || !grid) return;

        const favIds = getWishlist().filter((id) => catalogMap.has(id));

        if (favIds.length === 0) {
            emptyState.style.display = 'block';
            grid.innerHTML = '';
            return;
        }

        emptyState.style.display = 'none';
        grid.innerHTML = favIds.map((id) => {
            const p = catalogMap.get(id);
            const detailHref = CONFIG.baseUrl + 'index.php?page=producto&id=' + p.id;
            const oldPriceHtml = p.old_price
                ? `<span class="product-old-price">${formatGuaranies(p.old_price)}</span>`
                : '';

            return `
                <article class="product-card">
                    <button type="button" class="wishlist-btn is-active" data-toggle-wishlist="${p.id}" aria-label="Quitar de favoritos">
                        <i class="bi bi-heart-fill"></i>
                    </button>
                    <a href="${escapeHtml(detailHref)}" class="product-thumb">
                        <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" loading="lazy">
                    </a>
                    <div class="product-body">
                        <span class="product-category-label">${escapeHtml(p.category)}</span>
                        <h3 class="product-title">
                            <a href="${escapeHtml(detailHref)}">${escapeHtml(p.name)}</a>
                        </h3>
                        <div class="product-price-row">
                            <span class="product-price">${formatGuaranies(p.price)}</span>
                            ${oldPriceHtml}
                        </div>
                        <button type="button" class="btn-add-cart" data-add-cart="${p.id}">
                            <i class="bi bi-cart-plus"></i>
                            <span>Agregar</span>
                        </button>
                    </div>
                </article>
            `;
        }).join('');
    }

    /* --- Perfil Ligero Mi Cuenta --- */
    function initProfileModal() {
        const modal = document.getElementById('accountModal');
        const form = document.getElementById('quickProfileForm');
        const nameInput = document.getElementById('clientNameInput');
        const cityInput = document.getElementById('clientCityInput');
        const accountLabel = document.getElementById('accountLabel');

        const profile = readStorage(STORAGE_KEYS.PROFILE, { name: '', city: '' });

        function applyProfileToUI(data) {
            if (accountLabel && data.name) {
                const firstName = data.name.trim().split(' ')[0];
                accountLabel.textContent = firstName || 'Mi cuenta';
            }
            const checkoutName = document.getElementById('orderCustomerName');
            const checkoutCity = document.getElementById('orderCity');
            if (checkoutName && !checkoutName.value && data.name) checkoutName.value = data.name;
            if (checkoutCity && !checkoutCity.value && data.city) checkoutCity.value = data.city;
        }

        applyProfileToUI(profile);

        document.querySelectorAll('[data-open-account]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!modal) return;
                const saved = readStorage(STORAGE_KEYS.PROFILE, { name: '', city: '' });
                if (nameInput) nameInput.value = saved.name || '';
                if (cityInput) cityInput.value = saved.city || '';
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            });
        });

        document.querySelectorAll('[data-close-account]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!modal) return;
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            });
        });

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                }
            });
        }

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const updated = {
                    name: nameInput ? nameInput.value.trim() : '',
                    city: cityInput ? cityInput.value.trim() : ''
                };
                writeStorage(STORAGE_KEYS.PROFILE, updated);
                applyProfileToUI(updated);
                if (modal) {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                }
                showToast('Tus datos fueron guardados');
            });
        }
    }

    /* --- Confirmación de Pedido por WhatsApp --- */
    function initCheckoutForm() {
        const form = document.getElementById('checkoutOrderForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const cart = getCart().filter((entry) => catalogMap.has(Number(entry.id)));
            if (cart.length === 0) return;

            const customerName = document.getElementById('orderCustomerName')?.value.trim() || '';
            const deliveryType = document.getElementById('orderDeliveryType')?.value || '';
            const city = document.getElementById('orderCity')?.value.trim() || '';
            const payment = document.getElementById('orderPaymentMethod')?.value || '';

            let total = 0;
            const lines = ['¡Hola *Bonita Shop*! Quisiera confirmar el siguiente pedido:', ''];

            cart.forEach((entry) => {
                const p = catalogMap.get(Number(entry.id));
                const subtotal = p.price * entry.qty;
                total += subtotal;
                lines.push(`- ${entry.qty}x ${p.name} (${formatGuaranies(subtotal)})`);
            });

            lines.push('');
            lines.push(`*Total estimado:* ${formatGuaranies(total)}`);
            lines.push(`*Cliente:* ${customerName}`);
            lines.push(`*Entrega:* ${deliveryType}`);
            lines.push(`*Ciudad / Dirección:* ${city}`);
            lines.push(`*Método de pago:* ${payment}`);

            writeStorage(STORAGE_KEYS.PROFILE, { name: customerName, city });

            const waUrl = 'https://wa.me/' + CONFIG.whatsappNumber + '?text=' + encodeURIComponent(lines.join('\n'));
            window.open(waUrl, '_blank', 'noopener');
        });
    }

    /* --- Delegación Global de Eventos --- */
    function initGlobalEvents() {
        document.addEventListener('click', (e) => {
            // Agregar al carrito
            const addBtn = e.target.closest('[data-add-cart]');
            if (addBtn) {
                e.preventDefault();
                const id = Number(addBtn.getAttribute('data-add-cart'));
                let qty = 1;
                const qtySelector = addBtn.getAttribute('data-qty-source');
                if (qtySelector) {
                    const input = document.querySelector(qtySelector);
                    if (input) qty = Number(input.value) || 1;
                }
                addToCart(id, qty);
                return;
            }

            // Favoritos
            const favBtn = e.target.closest('[data-toggle-wishlist]');
            if (favBtn) {
                e.preventDefault();
                toggleWishlist(Number(favBtn.getAttribute('data-toggle-wishlist')));
                return;
            }

            // Controles de cantidad en Carrito
            const incBtn = e.target.closest('[data-cart-inc]');
            if (incBtn) {
                const id = Number(incBtn.getAttribute('data-cart-inc'));
                const item = getCart().find((i) => Number(i.id) === id);
                if (item) updateCartQty(id, item.qty + 1);
                return;
            }

            const decBtn = e.target.closest('[data-cart-dec]');
            if (decBtn) {
                const id = Number(decBtn.getAttribute('data-cart-dec'));
                const item = getCart().find((i) => Number(i.id) === id);
                if (item) updateCartQty(id, item.qty - 1);
                return;
            }

            const removeBtn = e.target.closest('[data-cart-remove]');
            if (removeBtn) {
                updateCartQty(Number(removeBtn.getAttribute('data-cart-remove')), 0);
                return;
            }

            // Selector de cantidad en Detalle de Producto
            if (e.target.closest('[data-qty-plus]')) {
                const input = document.getElementById('detailQtyInput');
                if (input) input.value = String(Math.min(20, (Number(input.value) || 1) + 1));
                return;
            }

            if (e.target.closest('[data-qty-minus]')) {
                const input = document.getElementById('detailQtyInput');
                if (input) input.value = String(Math.max(1, (Number(input.value) || 1) - 1));
                return;
            }

            // Selección rápida de curso hacia el formulario de inscripción sin ensuciar la URL con hashes
            const courseBtn = e.target.closest('[data-select-course]');
            if (courseBtn) {
                e.preventDefault();
                const courseName = courseBtn.getAttribute('data-select-course');
                const selectEl = document.getElementById('enrollCourseSelect');
                if (selectEl && courseName) {
                    Array.from(selectEl.options).forEach((opt) => {
                        if (opt.value === courseName) opt.selected = true;
                    });
                }
                const formBox = document.getElementById('formulario-inscripcion');
                if (formBox) {
                    formBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                const nameField = document.getElementById('enrollName');
                if (nameField) {
                    setTimeout(() => nameField.focus(), 300);
                }
            }
        });

        const clearBtn = document.getElementById('clearCartBtn');
        if (clearBtn) {
            clearBtn.addEventListener('click', clearCart);
        }

        // Menú móvil
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mainNavbar = document.getElementById('mainNavbar');
        if (mobileMenuBtn && mainNavbar) {
            mobileMenuBtn.addEventListener('click', () => {
                const isOpen = mainNavbar.classList.toggle('is-mobile-open');
                mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                const icon = mobileMenuBtn.querySelector('i');
                if (icon) icon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
            });
        }

        // Submenú Categorías en pantallas móviles
        const dropdownToggle = document.querySelector('[data-dropdown-toggle]');
        const navCatItem = document.getElementById('navCategoriesItem');
        if (dropdownToggle && navCatItem) {
            dropdownToggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    navCatItem.classList.toggle('is-open');
                }
            });
        }
    }

    /* --- Motor de Búsqueda Exacta / Por Primeras Letras (Sin Mezclar Secciones) --- */
    const STOP_WORDS = new Set(['de', 'del', 'la', 'las', 'el', 'los', 'y', 'en', 'con', 'para', 'por', 'a', 'al']);

    function normalizeText(text) {
        return String(text || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    /**
     * Evalúa si el título coincide exactamente o por sus primeras letras:
     * 3 = coincidencia exacta del título completo
     * 2 = el título comienza con las letras escritas
     * 1 = una palabra relevante del título comienza con las letras escritas (2+ letras)
     * 0 = no coincide (evita mezclar productos no relacionados)
     */
    function matchTitleByPrefix(title, rawQuery) {
        const normTitle = normalizeText(title);
        const normQuery = normalizeText(rawQuery);

        if (!normQuery || !normTitle) return 0;
        if (normTitle === normQuery) return 3;
        if (normTitle.startsWith(normQuery)) return 2;

        // Con 1 sola letra, mostrar solo los que inician con esa letra exacta
        if (normQuery.length < 2) return 0;

        // Si el usuario ingresa frase de varias palabras (ej: "soft gel", "vitamina c"), buscar desde inicio de palabra
        if (normQuery.includes(' ')) {
            return (' ' + normTitle).includes(' ' + normQuery) ? 1 : 0;
        }

        const words = normTitle.split(/[\s+\-/&,.]+/);
        for (let i = 0; i < words.length; i++) {
            const w = words[i];
            if (!w || STOP_WORDS.has(w)) continue;
            if (w.startsWith(normQuery)) return 1;
        }
        return 0;
    }

    function pluralizeLabel(label, count) {
        if (count === 1) return label;
        if (label === 'novedad') return 'novedades';
        return label + 's';
    }
    /* --- Barras de Búsqueda en Vivo dentro de Catálogo, Ofertas, Novedades y Cursos --- */
    function initSectionLiveSearch() {
        const inputs = document.querySelectorAll('[data-live-filter-input]');
        if (!inputs.length) return;

        inputs.forEach((input) => {
            const gridSelector = input.getAttribute('data-live-filter-input');
            const countSelector = input.getAttribute('data-live-count-target');
            const emptySelector = input.getAttribute('data-live-empty-target');
            const itemLabel = input.getAttribute('data-live-item-label') || 'producto';

            const grid = gridSelector ? document.querySelector(gridSelector) : null;
            if (!grid) return;

            const countEl = countSelector ? document.querySelector(countSelector) : null;
            const emptyEl = emptySelector ? document.querySelector(emptySelector) : null;
            const form = input.closest('[data-section-search-form]');
            const clearBtn = form ? form.querySelector('[data-live-clear]') : null;

            // Guardar orden original para restaurar cuando se limpia el texto
            const allCards = Array.from(grid.querySelectorAll('[data-search-item]'));
            allCards.forEach((card, idx) => {
                card.dataset.originalIndex = String(idx);
            });

            function applyLiveFilter() {
                const q = input.value.trim();
                if (clearBtn) {
                    clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';
                }

                if (q === '') {
                    allCards
                        .sort((a, b) => Number(a.dataset.originalIndex) - Number(b.dataset.originalIndex))
                        .forEach((card) => {
                            card.style.display = '';
                            grid.appendChild(card);
                        });

                    grid.style.display = '';
                    if (emptyEl) emptyEl.style.display = 'none';
                    if (countEl) {
                        countEl.innerHTML = `Mostrando <strong>${allCards.length}</strong> ${escapeHtml(pluralizeLabel(itemLabel, allCards.length))}`;
                    }
                    return;
                }

                const scored = [];
                allCards.forEach((card) => {
                    const primaryName = card.getAttribute('data-search-name') || '';
                    const altName = card.getAttribute('data-search-alt') || '';
                    const score = Math.max(
                        matchTitleByPrefix(primaryName, q),
                        altName ? matchTitleByPrefix(altName, q) : 0
                    );

                    if (score > 0) {
                        scored.push({ card, score, idx: Number(card.dataset.originalIndex) });
                    } else {
                        card.style.display = 'none';
                    }
                });

                scored.sort((a, b) => (b.score - a.score) || (a.idx - b.idx));
                scored.forEach(({ card }) => {
                    card.style.display = '';
                    grid.appendChild(card);
                });

                if (scored.length === 0) {
                    grid.style.display = 'none';
                    if (emptyEl) emptyEl.style.display = 'block';
                } else {
                    grid.style.display = '';
                    if (emptyEl) emptyEl.style.display = 'none';
                }

                if (countEl) {
                    countEl.innerHTML = `Mostrando <strong>${scored.length}</strong> ${escapeHtml(pluralizeLabel(itemLabel, scored.length))} para <strong>"${escapeHtml(q)}"</strong>`;
                }
            }

            input.addEventListener('input', applyLiveFilter);

            // Si ya estamos filtrando en vivo en la sección, evitar recarga innecesaria al pulsar Enter
            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    applyLiveFilter();
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    input.value = '';
                    applyLiveFilter();
                    input.focus();
                });
            }

            // Botón de "Mostrar todos" en el estado vacío
            document.querySelectorAll(`[data-reset-live-search="${gridSelector}"]`).forEach((resetBtn) => {
                resetBtn.addEventListener('click', () => {
                    input.value = '';
                    applyLiveFilter();
                    input.focus();
                });
            });

            if (input.value.trim() !== '') {
                applyLiveFilter();
            }
        });
    }

    /* --- Inicialización --- */
    document.addEventListener('DOMContentLoaded', () => {
        // Garantizar en el navegador que la barra de direcciones permanezca siempre limpia en index.php/
        const cleanUrl = (CONFIG.baseUrl || '/') + 'index.php/';
        if (window.history && window.history.replaceState && (window.location.search || window.location.hash)) {
            window.history.replaceState(null, document.title, cleanUrl);
        }

        updateHeaderBadges();
        syncWishlistButtons();
        renderCartPage();
        renderFavoritesPage();
        initProfileModal();
        initCheckoutForm();
        initSectionLiveSearch();
        initGlobalEvents();
    });
})();
