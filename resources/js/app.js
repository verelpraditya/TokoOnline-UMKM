import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ─────────────────────────────────────────────
// Toast Manager — global non-blocking alerts
// ─────────────────────────────────────────────
window.toastManager = function () {
    return {
        toasts: [],

        add(message, type = 'success', duration = 3200) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, type, visible: false });
            setTimeout(() => {
                const t = this.toasts.find(t => t.id === id);
                if (t) t.visible = true;
            }, 10);
            setTimeout(() => this.remove(id), duration);
        },

        remove(id) {
            const t = this.toasts.find(t => t.id === id);
            if (t) {
                t.visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 350);
            }
        },

        success(msg) { this.add(msg, 'success'); },
        error(msg)   { this.add(msg, 'error', 4500); },
        info(msg)    { this.add(msg, 'info', 2800); },
    };
};

// ─────────────────────────────────────────────
// storeCatalog — main catalog Alpine component
// ─────────────────────────────────────────────
window.storeCatalog = function storeCatalog(config) {
    return {
        // ── State ──
        activeCategoryId: (config.categories && config.categories.length) ? config.categories[0].id : null,
        categories: config.categories ?? [],
        cartOpen: false,
        categorySheetOpen: false,
        publicMenuOpen: false,
        cart: config.cart,
        busyVariantIds: [],
        searchQuery: '',
        bannerIndex: 0,
        bannerTimer: null,
        _scrollSpyPaused: false,

        // ── Search ──
        get isSearching() {
            return this.searchQuery.trim().length > 0;
        },

        get searchNormalized() {
            return this.searchQuery.trim().toLowerCase();
        },

        productMatchesSearch(productName, variantLabel) {
            const q = this.searchNormalized;
            if (!q) return true;
            return (
                (productName || '').toLowerCase().includes(q) ||
                (variantLabel || '').toLowerCase().includes(q)
            );
        },

        clearSearch() {
            this.searchQuery = '';
        },

        // ── Banner carousel ──
        initBanner(total) {
            if (total <= 1) return;
            this.bannerTimer = setInterval(() => {
                this.bannerIndex = (this.bannerIndex + 1) % total;
            }, 4000);
        },

        goToBanner(index) {
            this.bannerIndex = index;
            clearInterval(this.bannerTimer);
            this.bannerTimer = setInterval(() => {
                this.bannerIndex = (this.bannerIndex + 1) % (config.bannerCount || 1);
            }, 4000);
        },

        // ── ScrollSpy via IntersectionObserver ──
        initScrollSpy() {
            const sections = document.querySelectorAll('[data-cat-id]');
            if (!sections.length) return;

            const observer = new IntersectionObserver((entries) => {
                if (this._scrollSpyPaused) return;
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        const id = parseInt(entry.target.dataset.catId, 10);
                        if (id && this.activeCategoryId !== id) {
                            this.activeCategoryId = id;
                            this._scrollChipIntoView(id);
                        }
                    }
                }
            }, {
                rootMargin: '-40% 0px -55% 0px',
                threshold: 0,
            });

            sections.forEach(s => observer.observe(s));
        },

        _scrollChipIntoView(categoryId) {
            const chip = document.querySelector(`[data-chip-cat="${categoryId}"]`);
            if (chip) {
                chip.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        },

        // ── Category navigation ──
        selectCategory(categoryId) {
            this.activeCategoryId = categoryId;
            this.categorySheetOpen = false;
            this.searchQuery = '';

            // Pause scroll spy while smooth-scrolling
            this._scrollSpyPaused = true;

            this.$nextTick(() => {
                const section = document.getElementById('cat-' + categoryId);
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                this._scrollChipIntoView(categoryId);

                // Resume scroll spy after scroll settles
                setTimeout(() => { this._scrollSpyPaused = false; }, 800);
            });
        },

        openCategorySheet() { this.categorySheetOpen = true; },
        closeCategorySheet() { this.categorySheetOpen = false; },
        openPublicMenu()    { this.publicMenuOpen = true; },
        closePublicMenu()   { this.publicMenuOpen = false; },

        // ── Cart quantity helper ──
        isUpdating(variantId) {
            return this.busyVariantIds.includes(variantId);
        },

        // ── Cart AJAX ──
        async addToCart(variantId, quantity = 1) {
            await this.sendCartRequest(config.endpoints.add, 'POST', {
                variant_id: variantId,
                quantity,
            }, variantId);
        },

        async updateCartItem(variantId, quantity) {
            await this.sendCartRequest(`${config.endpoints.update}/${variantId}`, 'PATCH', {
                quantity: Math.max(0, quantity),
            }, variantId);
        },

        async removeCartItem(variantId) {
            await this.sendCartRequest(`${config.endpoints.update}/${variantId}`, 'DELETE', {}, variantId);
        },

        async sendCartRequest(url, method, payload, variantId) {
            if (variantId !== undefined) {
                this.busyVariantIds.push(variantId);
            }

            try {
                const response = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: method === 'DELETE' ? null : JSON.stringify(payload),
                    credentials: 'same-origin',
                });

                const data = await response.json();

                if (!response.ok) {
                    const msg = data.message || 'Gagal memperbarui keranjang.';
                    this.$dispatch('show-toast', { message: msg, type: 'error' });
                    return;
                }

                this.cart = data.cart;

                if (method === 'DELETE' && data.message) {
                    this.$dispatch('show-toast', { message: data.message, type: 'info' });
                }
            } catch (error) {
                this.$dispatch('show-toast', {
                    message: 'Koneksi bermasalah. Silakan coba lagi.',
                    type: 'error',
                });
            } finally {
                if (variantId !== undefined) {
                    this.busyVariantIds = this.busyVariantIds.filter(id => id !== variantId);
                }
            }
        },

        // ── Rupiah formatter ──
        formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(amount || 0);
        },
    };
};

Alpine.start();
