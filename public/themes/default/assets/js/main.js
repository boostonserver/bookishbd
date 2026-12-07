/**
 * Granthobazar - Global Storefront Interactions (Wishlist & Share)
 */
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // Global Toast Notification Helper
    // -------------------------------------------------------------
    function showToast(message, type) {
        type = type || 'success';
        let toast = document.getElementById('bb-global-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'bb-global-toast';
            toast.style.cssText = [
                'position: fixed',
                'bottom: 24px',
                'right: 24px',
                'background: #181512',
                'color: #FAF5EA',
                'border: 1px solid #E8C96A',
                'padding: 12px 20px',
                'border-radius: 12px',
                'font-family: "Hind Siliguri", sans-serif',
                'font-size: 14px',
                'font-weight: 700',
                'box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25)',
                'z-index: 9999999',
                'display: flex',
                'align-items: center',
                'gap: 10px',
                'transition: opacity 0.3s ease, transform 0.3s ease',
                'opacity: 0',
                'transform: translateY(20px)',
                'pointer-events: none',
                'max-width: 90vw'
            ].join(';');
            document.body.appendChild(toast);
        }

        const icon = type === 'success' ? '❤️' : (type === 'info' ? '🔗' : '⚠️');
        toast.innerHTML = '<span style="font-size: 16px;">' + icon + '</span> <span>' + message + '</span>';
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
        toast.style.pointerEvents = 'auto';

        clearTimeout(toast._timer);
        toast._timer = setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            toast.style.pointerEvents = 'none';
        }, 3200);
    }

    // -------------------------------------------------------------
    // Wishlist Toggle Interaction (AJAX)
    // -------------------------------------------------------------
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-wishlist-toggle');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        const url = btn.getAttribute('data-wishlist-url');
        const productId = btn.getAttribute('data-product-id');
        if (!url) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        btn.style.transform = 'scale(0.88)';
        setTimeout(function () { btn.style.transform = ''; }, 150);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken || ''
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(function (response) {
            if (response.status === 401) {
                return response.json().then(function (data) {
                    showToast(data.message || 'পছন্দ তালিকায় যুক্ত করতে দয়া করে লগইন করুন।', 'info');
                    if (data.login_url) {
                        setTimeout(function () {
                            window.location.href = data.login_url;
                        }, 1200);
                    }
                    throw new Error('Unauthenticated');
                });
            }
            if (!response.ok) {
                throw new Error('Network error');
            }
            return response.json();
        })
        .then(function (data) {
            if (data.status === 'success' || data.success) {
                const inWishlist = Boolean(data.in_wishlist);

                document.querySelectorAll('.js-wishlist-toggle[data-product-id="' + productId + '"]').forEach(function (el) {
                    const svg = el.querySelector('.bb-heart-icon') || el.querySelector('svg');
                    const label = el.querySelector('.js-wishlist-label');

                    if (inWishlist) {
                        el.classList.add('in-wishlist');
                        if (svg) {
                            svg.setAttribute('fill', '#DC2626');
                            svg.setAttribute('stroke', '#DC2626');
                        }
                        if (label) {
                            label.textContent = 'উইশলিস্ট (সংরক্ষিত)';
                        }
                        el.setAttribute('title', 'পছন্দ তালিকা থেকে সরান');
                    } else {
                        el.classList.remove('in-wishlist');
                        if (svg) {
                            svg.setAttribute('fill', 'none');
                            svg.setAttribute('stroke', 'currentColor');
                        }
                        if (label) {
                            label.textContent = 'উইশলিস্ট';
                        }
                        el.setAttribute('title', 'পছন্দ তালিকায় রাখুন');
                    }
                });

                if (typeof data.count !== 'undefined') {
                    document.querySelectorAll('.js-wishlist-count').forEach(function (badge) {
                        badge.textContent = data.count;
                        if (data.count > 0) {
                            badge.style.display = '';
                        } else {
                            badge.style.display = 'none';
                        }
                    });
                }

                showToast(data.message || (inWishlist ? 'পণ্যটি পছন্দ তালিকায় যুক্ত হয়েছে!' : 'পছন্দ তালিকা থেকে সরানো হয়েছে!'), 'success');
            }
        })
        .catch(function (err) {
            if (err.message !== 'Unauthenticated') {
                console.error('Wishlist error:', err);
            }
        });
    });

    // -------------------------------------------------------------
    // Share Button Interaction (Web Share API + Clipboard Fallback)
    // -------------------------------------------------------------
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-share-btn');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        const title = btn.getAttribute('data-share-title') || document.title;
        const url = btn.getAttribute('data-share-url') || window.location.href;

        if (navigator.share) {
            navigator.share({
                title: title,
                text: title + ' - গ্রন্থবাজার',
                url: url
            }).catch(function () {});
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function () {
                showToast('বইয়ের লিংকটি কপি করা হয়েছে! বন্ধুদের সাথে শেয়ার করুন।', 'info');
            }).catch(function () {
                copyFallback(url);
            });
        } else {
            copyFallback(url);
        }
    });

    function copyFallback(text) {
        const tempInput = document.createElement('input');
        tempInput.value = text;
        document.body.appendChild(tempInput);
        tempInput.select();
        try {
            document.execCommand('copy');
            showToast('বইয়ের লিংক কপি করা হয়েছে!', 'info');
        } catch (err) {
            prompt('নিচের লিংকটি কপি করুন:', text);
        }
        document.body.removeChild(tempInput);
    }

    // -------------------------------------------------------------
    // Universal Expandable Text / Read More System (আরও দেখুন / সংক্ষেপ করুন)
    // -------------------------------------------------------------
    function setupReadMore() {
        const wrappers = document.querySelectorAll('.bb-readmore-wrapper');
        wrappers.forEach(function (wrapper) {
            const content = wrapper.querySelector('.bb-readmore-content');
            const btn = wrapper.querySelector('.bb-readmore-btn');
            if (!content || !btn) return;

            const clampHeight = parseInt(content.getAttribute('data-clamp-height') || '140', 10);
            
            // Check scrollHeight vs clampHeight
            // If parent container is hidden (e.g. Tab 2/3), scrollHeight is 0, so check text length
            const text = content.innerText.trim();
            const textLength = text.length;
            const scrollH = content.scrollHeight;
            const isHiddenTab = scrollH === 0;

            const needsClamp = isHiddenTab ? (textLength > 180) : (scrollH > clampHeight + 15);

            if (!needsClamp) {
                wrapper.classList.add('no-overflow');
                content.style.maxHeight = 'none';
                return;
            }

            // Has overflow, ensure clamped state unless already expanded
            wrapper.classList.remove('no-overflow');
            if (!content.classList.contains('is-expanded')) {
                content.classList.add('is-clamped');
                content.style.maxHeight = clampHeight + 'px';
            }

            if (btn._readMoreBound) return;
            btn._readMoreBound = true;

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const isExpanded = content.classList.contains('is-expanded');
                const btnLabel = btn.querySelector('span');

                if (isExpanded) {
                    content.classList.remove('is-expanded');
                    content.classList.add('is-clamped');
                    content.style.maxHeight = clampHeight + 'px';
                    btn.classList.remove('is-active');
                    btn.setAttribute('aria-expanded', 'false');
                    if (btnLabel) btnLabel.textContent = 'আরও দেখুন';
                    wrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    content.classList.add('is-expanded');
                    content.classList.remove('is-clamped');
                    content.style.maxHeight = content.scrollHeight + 'px';
                    btn.classList.add('is-active');
                    btn.setAttribute('aria-expanded', 'true');
                    if (btnLabel) btnLabel.textContent = 'সংক্ষেপ করুন';
                }
            });
        });
    }

    // Expose globally
    window.setupReadMore = setupReadMore;

    // Initialize on page load
    setupReadMore();

    // Re-check when any product tab switches
    document.querySelectorAll('.product-tab-btn').forEach(function (tabBtn) {
        tabBtn.addEventListener('click', function () {
            setTimeout(setupReadMore, 60);
        });
    });

    window.addEventListener('resize', setupReadMore);

    /* ==========================================================================
       UNIVERSAL COMPACT SEARCHABLE SELECT DROPDOWN FOR ALL FILTERS
       ========================================================================== */
    function initSearchableSelects() {
        const selects = document.querySelectorAll('select.bb-filter-select');
        selects.forEach(function (select) {
            if (select.dataset.bbSelectInit === 'true') return;
            select.dataset.bbSelectInit = 'true';
            select.style.display = 'none';

            const wrap = document.createElement('div');
            wrap.className = 'bb-custom-select-wrap';
            select.parentNode.insertBefore(wrap, select.nextSibling);

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'bb-custom-select-trigger';
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');

            const selectedOption = select.options[select.selectedIndex] || select.options[0];
            const triggerText = document.createElement('span');
            triggerText.className = 'bb-custom-select-trigger-text';
            triggerText.textContent = selectedOption ? selectedOption.text.trim() : 'সকল ক্যাটাগরি';

            const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            chevron.setAttribute('class', 'bb-custom-select-chevron');
            chevron.setAttribute('viewBox', '0 0 24 24');
            chevron.setAttribute('fill', 'none');
            chevron.setAttribute('stroke', 'currentColor');
            chevron.setAttribute('stroke-width', '2.5');
            chevron.setAttribute('stroke-linecap', 'round');
            chevron.setAttribute('stroke-linejoin', 'round');
            const polyline = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
            polyline.setAttribute('points', '6 9 12 15 18 9');
            chevron.appendChild(polyline);

            trigger.appendChild(triggerText);
            trigger.appendChild(chevron);
            wrap.appendChild(trigger);

            const menu = document.createElement('div');
            menu.className = 'bb-custom-select-menu';
            menu.setAttribute('role', 'listbox');

            const searchBox = document.createElement('div');
            searchBox.className = 'bb-custom-select-search-box';

            const searchIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            searchIcon.setAttribute('class', 'bb-custom-select-search-icon');
            searchIcon.setAttribute('viewBox', '0 0 24 24');
            searchIcon.setAttribute('fill', 'none');
            searchIcon.setAttribute('stroke', 'currentColor');
            searchIcon.setAttribute('stroke-width', '2.2');
            searchIcon.setAttribute('stroke-linecap', 'round');
            searchIcon.setAttribute('stroke-linejoin', 'round');
            const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', '11');
            circle.setAttribute('cy', '11');
            circle.setAttribute('r', '8');
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', '21');
            line.setAttribute('y1', '21');
            line.setAttribute('x2', '16.65');
            line.setAttribute('y2', '16.65');
            searchIcon.appendChild(circle);
            searchIcon.appendChild(line);

            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'bb-custom-select-search-input';
            searchInput.placeholder = 'এখানে খুঁজুন...';
            searchInput.autocomplete = 'off';

            searchBox.appendChild(searchIcon);
            searchBox.appendChild(searchInput);
            menu.appendChild(searchBox);

            const optionsContainer = document.createElement('div');
            optionsContainer.className = 'bb-custom-select-options';

            const emptyMsg = document.createElement('div');
            emptyMsg.className = 'bb-custom-select-empty';
            emptyMsg.textContent = 'কোনো অপশন পাওয়া যায়নি';
            emptyMsg.style.display = 'none';

            function renderOptions() {
                optionsContainer.innerHTML = '';
                Array.from(select.options).forEach(function (opt) {
                    const item = document.createElement('div');
                    item.className = 'bb-custom-select-option';
                    item.dataset.value = opt.value;
                    const cleanText = opt.text.trim();
                    item.dataset.text = cleanText;

                    if (cleanText.startsWith('—') || cleanText.startsWith('--') || cleanText.startsWith('- ')) {
                        item.classList.add('is-nested');
                    }

                    if (opt.selected) {
                        item.classList.add('is-selected');
                    }

                    const labelSpan = document.createElement('span');
                    labelSpan.textContent = cleanText;
                    item.appendChild(labelSpan);

                    if (opt.selected) {
                        const checkmark = document.createElement('span');
                        checkmark.innerHTML = '✓';
                        checkmark.style.fontSize = '12px';
                        checkmark.style.color = '#8A6315';
                        item.appendChild(checkmark);
                    }

                    item.addEventListener('click', function (e) {
                        e.stopPropagation();
                        select.value = opt.value;
                        triggerText.textContent = cleanText;

                        optionsContainer.querySelectorAll('.bb-custom-select-option').forEach(function (el) {
                            el.classList.remove('is-selected');
                            const chk = el.querySelector('span:last-child');
                            if (chk && chk.textContent === '✓') chk.remove();
                        });
                        item.classList.add('is-selected');
                        const checkmark = document.createElement('span');
                        checkmark.innerHTML = '✓';
                        checkmark.style.fontSize = '12px';
                        checkmark.style.color = '#8A6315';
                        item.appendChild(checkmark);

                        wrap.classList.remove('is-open');
                        trigger.setAttribute('aria-expanded', 'false');

                        // Dispatch change event on original select
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    });

                    optionsContainer.appendChild(item);
                });
            }

            renderOptions();
            menu.appendChild(optionsContainer);
            menu.appendChild(emptyMsg);
            wrap.appendChild(menu);

            // Search filter functionality
            searchInput.addEventListener('input', function () {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;
                optionsContainer.querySelectorAll('.bb-custom-select-option').forEach(function (item) {
                    const text = (item.dataset.text || '').toLowerCase();
                    if (text.includes(query)) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            });

            // Prevent menu click from closing menu
            menu.addEventListener('click', function (e) {
                e.stopPropagation();
            });

            // Trigger click toggle
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isOpen = wrap.classList.contains('is-open');

                // Close any other open custom selects
                document.querySelectorAll('.bb-custom-select-wrap.is-open').forEach(function (other) {
                    if (other !== wrap) {
                        other.classList.remove('is-open');
                        other.querySelector('.bb-custom-select-trigger')?.setAttribute('aria-expanded', 'false');
                    }
                });

                if (isOpen) {
                    wrap.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                } else {
                    wrap.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                    searchInput.value = '';
                    optionsContainer.querySelectorAll('.bb-custom-select-option').forEach(function (item) {
                        item.style.display = '';
                    });
                    emptyMsg.style.display = 'none';
                    setTimeout(function () {
                        searchInput.focus();
                    }, 50);

                    // Scroll to selected item
                    const selectedEl = optionsContainer.querySelector('.is-selected');
                    if (selectedEl) {
                        optionsContainer.scrollTop = selectedEl.offsetTop - optionsContainer.offsetTop - 40;
                    }
                }
            });

            // Sync if original select changes externally
            select.addEventListener('change', function () {
                const opt = select.options[select.selectedIndex];
                if (opt) {
                    triggerText.textContent = opt.text.trim();
                    optionsContainer.querySelectorAll('.bb-custom-select-option').forEach(function (item) {
                        const isMatch = item.dataset.value === opt.value;
                        item.classList.toggle('is-selected', isMatch);
                    });
                }
            });
        });
    }

    // Global click listener to close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.bb-custom-select-wrap')) {
            document.querySelectorAll('.bb-custom-select-wrap.is-open').forEach(function (wrap) {
                wrap.classList.remove('is-open');
                wrap.querySelector('.bb-custom-select-trigger')?.setAttribute('aria-expanded', 'false');
            });
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.bb-custom-select-wrap.is-open').forEach(function (wrap) {
                wrap.classList.remove('is-open');
                wrap.querySelector('.bb-custom-select-trigger')?.setAttribute('aria-expanded', 'false');
            });
        }
    });

    window.initSearchableSelects = initSearchableSelects;
    initSearchableSelects();
});
