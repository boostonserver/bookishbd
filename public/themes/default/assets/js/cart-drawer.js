/**
 * Granthobazar - Ultra-Premium Luxury Cart Drawer Controller
 * Handles slide-out shopping cart, real-time AJAX quantities, and seamless checkout funnel.
 */
(function() {
    'use strict';

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
        } else {
            callback();
        }
    };

    class PremiumCartDrawer {
        constructor(root) {
            this.root = root;
            this.panel = root.querySelector('[data-cart-panel]');
            this.content = root.querySelector('[data-cart-content]');
            this.error = root.querySelector('[data-cart-error]');
            this.summary = root.querySelector('[data-cart-summary]');
            this.subtotal = root.querySelector('[data-cart-subtotal]');
            this.savings = root.querySelector('[data-cart-savings]');
            this.savingsRow = root.querySelector('[data-cart-savings-row]');
            this.footer = root.querySelector('[data-cart-footer]');
            this.checkout = root.querySelector('[data-cart-checkout]');
            this.checkoutWarning = root.querySelector('[data-cart-checkout-warning]');
            this.lastFocusedElement = null;
            this.abortController = null;
            this.cart = null;
            this.closeTimer = null;

            this.urls = {
                index: root.dataset.indexUrl,
                store: root.dataset.storeUrl,
                update: root.dataset.updateUrlTemplate,
                destroy: root.dataset.destroyUrlTemplate,
                comboStore: root.dataset.comboStoreUrl,
                comboUpdate: root.dataset.comboUpdateUrlTemplate,
                comboDestroy: root.dataset.comboDestroyUrlTemplate,
                checkout: root.dataset.checkoutUrl,
                shop: root.dataset.shopUrl || '/categories',
            };
        }

        initialise() {
            document.querySelectorAll('[data-cart-open]').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.open();
                });
            });

            this.root.querySelectorAll('[data-cart-close]').forEach((button) => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.close();
                });
            });

            this.content?.addEventListener('click', (event) => this.handleContentClick(event));
            document.addEventListener('keydown', (event) => this.handleKeydown(event));
            document.addEventListener('cart:updated', (event) => this.handleExternalUpdate(event));
            document.addEventListener('click', (event) => this.handleGlobalClick(event));

            this.updateBadge(Number(this.root.dataset.initialCount || 0));
        }

        async open() {
            window.clearTimeout(this.closeTimer);
            this.lastFocusedElement = document.activeElement;
            this.root.classList.remove('hidden');
            this.root.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');

            requestAnimationFrame(() => {
                this.panel?.classList.remove('translate-x-full');
            });

            await this.refresh();
        }

        close() {
            this.panel?.classList.add('translate-x-full');
            this.root.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');

            this.closeTimer = window.setTimeout(() => {
                this.root.classList.add('hidden');
                this.lastFocusedElement?.focus?.();
            }, 300);
        }

        async refresh({ silent = false } = {}) {
            if (!this.urls.index) return;

            this.abortController?.abort();
            this.abortController = new AbortController();

            if (!silent && !this.cart) this.renderLoading();

            try {
                const payload = await this.request(this.urls.index, {
                    signal: this.abortController.signal,
                });
                this.applyPayload(payload);
            } catch (error) {
                if (error?.name !== 'AbortError') this.showError(error.message);
            }
        }

        async add(productId, quantity = 1, { open = true } = {}) {
            const payload = await this.mutate(this.urls.store, 'POST', {
                product_id: String(productId),
                quantity: Number(quantity),
            });

            if (open) await this.open();
            return payload;
        }

        async addCombo(offerId, quantity = 1, { open = true } = {}) {
            const payload = await this.mutate(this.urls.comboStore, 'POST', {
                offer_id: String(offerId),
                quantity: Number(quantity),
            });

            if (open) await this.open();
            return payload;
        }

        async updateLine(kind, id, quantity) {
            if (kind === 'combo') {
                const url = this.itemUrl(this.urls.comboUpdate, id, 'OFFER_ID');
                return this.mutate(url, 'PATCH', { quantity: Number(quantity) });
            }
            return this.update(id, quantity);
        }

        async removeLine(kind, id) {
            if (kind === 'combo') {
                const url = this.itemUrl(this.urls.comboDestroy, id, 'OFFER_ID');
                return this.mutate(url, 'DELETE');
            }
            return this.remove(id);
        }

        async update(productId, quantity) {
            const url = this.itemUrl(this.urls.update, productId);
            return this.mutate(url, 'PATCH', { quantity: Number(quantity) });
        }

        async remove(productId) {
            const url = this.itemUrl(this.urls.destroy, productId);
            return this.mutate(url, 'DELETE');
        }

        async mutate(url, method, body = null) {
            if (!url) throw new Error('কার্টের API ঠিকানা পাওয়া যায়নি।');

            this.clearError();
            const payload = await this.request(url, { method, body });
            this.applyPayload(payload);

            document.dispatchEvent(new CustomEvent('cart:changed', {
                detail: payload,
            }));

            return payload;
        }

        async request(url, { method = 'GET', body = null, signal = null } = {}) {
            const response = await fetch(url, {
                method,
                credentials: 'same-origin',
                signal,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: body === null ? null : JSON.stringify(body),
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(this.firstError(payload) || payload.message || 'কার্ট আপডেট করা যায়নি।');
            }

            return payload;
        }

        applyPayload(payload) {
            if (!payload?.cart) {
                this.refresh();
                return;
            }

            this.cart = payload.cart;
            this.updateBadge(payload.cart.count);
            this.render(payload.cart);
        }

        render(cart) {
            this.clearError();
            if (this.summary) {
                this.summary.textContent = `${cart.count} টি বই ব্যাগে আছে`;
            }
            if (this.subtotal) {
                this.subtotal.textContent = this.money(cart.subtotal, cart.currency);
            }
            if (this.savings) {
                this.savings.textContent = this.money(cart.savings, cart.currency);
            }
            if (this.savingsRow) {
                this.savingsRow.classList.toggle('hidden', Number(cart.savings) <= 0);
                this.savingsRow.classList.toggle('flex', Number(cart.savings) > 0);
            }
            if (this.footer) {
                this.footer.classList.toggle('hidden', cart.is_empty);
            }

            if (this.checkout) {
                this.checkout.href = this.urls.checkout || '#';
                this.checkout.classList.toggle('pointer-events-none', !cart.can_checkout);
                this.checkout.classList.toggle('opacity-50', !cart.can_checkout);
                this.checkout.setAttribute('aria-disabled', cart.can_checkout ? 'false' : 'true');
            }

            if (this.checkoutWarning) {
                this.checkoutWarning.classList.toggle('hidden', cart.can_checkout || cart.is_empty);
            }

            this.content.replaceChildren();

            if (cart.is_empty) {
                this.content.appendChild(this.emptyState());
                return;
            }

            const list = this.element('div', 'space-y-3.5');
            cart.items.forEach((item) => list.appendChild(this.itemCard(item)));

            // Luxury Trust Reassurance Strip
            const trustStrip = this.trustStrip();
            list.appendChild(trustStrip);

            this.content.appendChild(list);

            if (cart.removed_count > 0) {
                this.showError(`${cart.removed_count}টি অনুপলব্ধ পণ্য কার্ট থেকে সরানো হয়েছে।`);
            }
        }

        itemCard(item) {
            const card = this.element(
                'article',
                `bb-cart-item-card ${item.is_available ? '' : 'border-red-300 bg-red-50/30'}`,
            );
            card.dataset.cartItem = String(item.id);
            card.dataset.cartKind = String(item.kind || 'regular');

            const row = this.element('div', 'bb-cart-item-row');

            // Book Cover thumbnail (3:4 ratio)
            const imageLink = this.element('a', 'bb-cart-item-img group');
            imageLink.href = item.url;
            const image = this.element('img', 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-105');
            image.src = item.image_url;
            image.alt = item.image_alt || item.name;
            image.loading = 'lazy';
            image.width = 60;
            image.height = 84;
            image.onerror = function() { this.src = '/images/fallback-book.webp'; };
            imageLink.appendChild(image);

            const body = this.element('div', 'bb-cart-item-body');

            // Title + Clean Trash Button
            const top = this.element('div', 'flex items-start justify-between gap-2');
            const titleLink = this.element('a', 'line-clamp-2 font-serif text-[13px] font-bold leading-snug text-[#2C2213] transition hover:text-[#C9A84C]');
            titleLink.href = item.url;
            titleLink.textContent = item.name;

            const remove = this.element('button', 'shrink-0 rounded-full p-1 text-gray-400 transition hover:bg-rose-50 hover:text-rose-600 focus:outline-none');
            remove.type = 'button';
            remove.dataset.cartRemove = String(item.id);
            remove.dataset.cartKind = String(item.kind || 'regular');
            remove.setAttribute('aria-label', `${item.name} কার্ট থেকে সরান`);
            remove.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>';
            top.append(titleLink, remove);

            // Clean Category and Badge Chips (SKU is strictly excluded)
            const meta = this.element('div', 'mt-1 flex flex-wrap items-center gap-1.5 text-[10.5px]');
            if (item.category) {
                const categoryChip = this.element('span', 'font-medium text-gray-500');
                categoryChip.textContent = item.category;
                meta.appendChild(categoryChip);
            }

            if (item.badge) {
                const isCombo = item.kind === 'combo' || String(item.badge).toLowerCase().includes('combo') || item.badge === 'কম্বো অফার';
                const isPreorder = item.kind === 'preorder' || item.badge === 'প্রি-অর্ডার';
                const badgeClass = isCombo
                    ? 'border-amber-200 bg-amber-50 text-amber-800'
                    : (isPreorder ? 'border-indigo-200 bg-indigo-50 text-indigo-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800');
                const badgeIcon = isCombo ? '🎁 ' : (isPreorder ? '📌 ' : '🏷️ ');
                const badge = this.element('span', `rounded-full border px-2 py-0.5 text-[9px] font-extrabold ${badgeClass}`);
                badge.textContent = badgeIcon + item.badge;
                meta.appendChild(badge);
            }

            // Stepper and Price Row
            const bottom = this.element('div', 'mt-3 flex items-center justify-between gap-3 pt-2 border-t border-[#F0E6D2]');
            const quantity = this.quantityControl(item);

            const prices = this.element('div', 'text-right');
            if (item.compare_at_price) {
                const comparePrice = this.element('span', 'font-mono text-[11px] text-gray-400 line-through mr-1.5');
                comparePrice.textContent = this.money(item.compare_at_price, item.currency);
                prices.appendChild(comparePrice);
            }
            const total = this.element('strong', 'font-mono text-[14px] font-extrabold text-[#9A7318]');
            total.textContent = this.money(item.line_total, item.currency);
            prices.appendChild(total);

            bottom.append(quantity, prices);

            body.append(top, meta, bottom);

            if (item.availability_message) {
                const warning = this.element('p', 'mt-2 rounded-xl bg-red-50 p-2 text-[10.5px] font-bold text-red-700');
                warning.textContent = item.availability_message;
                body.appendChild(warning);
            }

            row.append(imageLink, body);
            card.appendChild(row);
            return card;
        }

        quantityControl(item) {
            const wrapper = this.element('div', 'bb-cart-stepper');
            const minus = this.quantityButton('−', item.kind, item.id, item.quantity - 1, item.quantity <= 1 || !item.is_available);
            const value = this.element('span');
            value.textContent = String(item.quantity);
            value.setAttribute('aria-live', 'polite');
            const plus = this.quantityButton('+', item.kind, item.id, item.quantity + 1, item.quantity >= item.max_quantity || !item.is_available);
            wrapper.append(minus, value, plus);
            return wrapper;
        }

        quantityButton(label, kind, id, quantity, disabled) {
            const button = this.element('button');
            button.type = 'button';
            button.dataset.cartQuantity = String(quantity);
            button.dataset.cartKind = String(kind || 'regular');
            button.dataset.itemId = String(id);
            button.disabled = disabled;
            button.textContent = label;
            return button;
        }

        trustStrip() {
            const strip = this.element('div', 'bb-cart-trust-box text-[11.5px] text-[#5C4D3C] space-y-2');
            strip.innerHTML = `
                <div class="flex items-center gap-2.5">
                    <span class="text-base">🛡️</span>
                    <span class="font-bold text-[#3B2C1B]">১০০% আসল বইয়ের নিশ্চয়তা</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="text-base">🚚</span>
                    <span>সারাদেশে দ্রুততম ক্যাশ অন ডেলিভারি</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="text-base">🔄</span>
                    <span>সহজ রিটার্ন পলিসি ও ডেডিকেটেড সাপোর্ট</span>
                </div>
            `;
            return strip;
        }

        emptyState() {
            const wrapper = this.element('div', 'flex min-h-[420px] flex-col items-center justify-center px-4 text-center');
            const icon = this.element('div', 'mb-4 flex h-20 w-20 items-center justify-center rounded-3xl border-2 border-[#EADFCB] bg-white text-3xl shadow-sm');
            icon.textContent = '🛍️';
            const title = this.element('h3', 'font-serif text-base font-bold text-[#2C2213]');
            title.textContent = 'আপনার শপিং ব্যাগ খালি রয়েছে';
            const text = this.element('p', 'mt-1.5 max-w-xs text-xs leading-5 text-gray-500');
            text.textContent = 'পছন্দের বইটি কার্টে যোগ করে সহজেই ঘরে বসে ক্যাশ অন ডেলিভারিতে অর্ডার করুন।';
            const link = this.element('a', 'mt-6 inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#C9A84C] via-[#E8C96A] to-[#C9A84C] px-6 py-3 text-xs font-black uppercase tracking-wider text-[#12100E] shadow-md shadow-[#C9A84C]/25 transition hover:brightness-105 active:scale-95');
            link.href = this.urls.shop || '/categories';
            link.innerHTML = '<span>বই দেখুন ও কেনাকাটা করুন</span> <span>→</span>';
            wrapper.append(icon, title, text, link);
            return wrapper;
        }

        renderLoading() {
            const wrapper = this.element('div', 'flex min-h-64 items-center justify-center');
            const text = this.element('div', 'text-center text-xs text-gray-500');
            const spinner = this.element('span', 'mx-auto mb-3 block h-8 w-8 animate-spin rounded-full border-2 border-[#E6D7B8] border-t-[#C9A84C]');
            text.append(spinner, document.createTextNode('কার্ট লোড হচ্ছে...'));
            wrapper.appendChild(text);
            this.content.replaceChildren(wrapper);
        }

        async handleContentClick(event) {
            const removeButton = event.target.closest('[data-cart-remove]');
            const quantityButton = event.target.closest('[data-cart-quantity]');
            const button = removeButton || quantityButton;

            if (!button) return;
            button.disabled = true;

            try {
                if (removeButton) {
                    await this.removeLine(
                        removeButton.dataset.cartKind || 'regular',
                        Number(removeButton.dataset.cartRemove),
                    );
                } else {
                    await this.updateLine(
                        quantityButton.dataset.cartKind || 'regular',
                        Number(quantityButton.dataset.itemId),
                        Number(quantityButton.dataset.cartQuantity),
                    );
                }
            } catch (error) {
                this.showError(error.message);
                button.disabled = false;
            }
        }

        handleKeydown(event) {
            if (event.key === 'Escape' && !this.root.classList.contains('hidden')) {
                this.close();
            }
        }

        handleExternalUpdate(event) {
            const payload = event.detail;
            if (payload?.cart) this.applyPayload(payload);
            else this.refresh({ silent: true });
        }

        itemUrl(template, id, placeholder = 'PRODUCT_ID') {
            return String(template || '').replace(placeholder, encodeURIComponent(id));
        }

        async handleGlobalClick(event) {
            const comboButton = event.target.closest('[data-combo-add]');
            if (comboButton) {
                event.preventDefault();
                event.stopPropagation();
                const offerId = comboButton.dataset.comboAdd;
                const quantity = Number(comboButton.dataset.comboQuantity || 1);
                comboButton.disabled = true;

                try {
                    await this.addCombo(offerId, quantity);
                } catch (error) {
                    this.showError(error.message);
                    await this.open();
                } finally {
                    comboButton.disabled = false;
                }
                return;
            }

            const cartButton = event.target.closest('[data-cart-add]');
            if (cartButton) {
                event.preventDefault();
                event.stopPropagation();
                const productId = cartButton.dataset.cartAdd;
                const quantity = Number(cartButton.dataset.cartQuantity || 1);
                cartButton.disabled = true;

                const textSpan = cartButton.querySelector('.bb-cart-btn-text');
                const prevText = textSpan ? textSpan.textContent : '';
                if (textSpan) {
                    textSpan.textContent = 'যোগ হচ্ছে...';
                }

                try {
                    await this.add(productId, quantity);
                    if (textSpan) {
                        textSpan.textContent = '✓ ব্যাগে যুক্ত';
                        setTimeout(() => {
                            if (textSpan) textSpan.textContent = prevText || 'ব্যাগে নিন';
                        }, 1200);
                    }
                } catch (error) {
                    if (textSpan) textSpan.textContent = prevText || 'ব্যাগে নিন';
                    this.showError(error.message);
                    await this.open();
                } finally {
                    cartButton.disabled = false;
                }
                return;
            }
        }

        updateBadge(count) {
            const num = Number(count) || 0;
            document.querySelectorAll('[data-cart-count], #cart-counter-badge, .bb-cart-count').forEach((badge) => {
                badge.textContent = String(num);
            });
        }

        money(value, currency = 'BDT') {
            const amount = Math.round(Number(value || 0));
            const formatted = new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(amount);
            return currency === 'BDT' ? `৳ ${formatted}` : `${currency} ${formatted}`;
        }

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content || '';
        }

        firstError(payload) {
            const errors = payload?.errors;
            if (!errors || typeof errors !== 'object') return '';
            for (const messages of Object.values(errors)) {
                if (Array.isArray(messages) && messages.length > 0) return String(messages[0]);
            }
            return '';
        }

        showError(message) {
            if (!this.error) return;
            this.error.textContent = message;
            this.error.classList.remove('hidden');
        }

        clearError() {
            if (!this.error) return;
            this.error.textContent = '';
            this.error.classList.add('hidden');
        }

        element(tag, classes = '') {
            const el = document.createElement(tag);
            if (classes) el.className = classes;
            return el;
        }
    }

    ready(() => {
        const root = document.getElementById('cart-drawer');
        if (!root) return;

        const drawer = new PremiumCartDrawer(root);
        drawer.initialise();

        window.openCartDrawer = () => drawer.open();
        window.closeCartDrawer = () => drawer.close();
        window.addToCart = (productId, quantity = 1) => drawer.add(productId, quantity);
        window.addComboToCart = (offerId, quantity = 1) => drawer.addCombo(offerId, quantity);
        window.removeFromCart = (productId) => drawer.remove(Number(productId));
        window.updateQuantity = (productId, quantity) => drawer.update(Number(productId), Number(quantity));
        window.BookishCart = drawer;
        window.BookishCartDrawer = drawer;
    });
})();
