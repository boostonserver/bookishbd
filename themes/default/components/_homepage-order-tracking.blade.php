<!-- HOMEPAGE LIVE ORDER TRACKING SECTION (100% LUXURY LIGHT) -->
<section class="px-4 sm:px-6 md:px-12 my-10" id="homepage-order-tracking" style="content-visibility: auto; contain-intrinsic-size: auto 320px;">
    <div class="max-w-[1250px] mx-auto">
        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl border border-[#EBE1CF] bg-white p-5 sm:p-8 md:p-10 shadow-xs" style="background: linear-gradient(180deg, #FFFFFF 0%, #FAF7F0 100%);">
            
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-5 pb-6 border-b border-[#EBE1CF]/60">
                <div class="flex h-12 w-12 sm:h-14 sm:w-14 flex-shrink-0 items-center justify-center rounded-2xl border-2 border-[#E5D5B8] bg-[#FAF5EA] text-[#9A7318] shadow-2xs">
                    <svg class="h-6 w-6 sm:h-7 sm:w-7 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <div class="inline-flex items-center gap-1.5 rounded-full border border-[#E5D5B8] bg-[#FAF5EA] px-3 py-0.5 text-[11px] font-bold text-[#8C6314] mb-1.5">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>লাইভ পার্সেল ট্র্যাকিং</span>
                    </div>
                    <h2 class="font-sans text-xl sm:text-2xl md:text-3xl font-bold text-[#181512] leading-tight">
                        আপনার অর্ডারটি কোথায় আছে ট্র্যাক করুন
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#6C5E4E] max-w-2xl" style="font-family: 'Hind Siliguri', sans-serif;">
                        অর্ডারের বর্তমান অবস্থা, কুরিয়ার সংস্থা ও ডেলিভারি আপডেট তাৎক্ষণিক জানতে অর্ডার নম্বর ও অর্ডারে ব্যবহৃত মোবাইল নম্বর লিখুন।
                    </p>
                </div>
            </div>

            <!-- Tracking Form -->
            <form id="bb-home-tracking-form" class="mt-6" novalidate>
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-end">
                    
                    <!-- Order Number Input -->
                    <div class="md:col-span-5 space-y-1.5">
                        <label for="home-track-order-number" class="block text-xs font-bold text-[#4A3E2D]" style="font-family: 'Hind Siliguri', sans-serif;">
                            অর্ডার নম্বর <span class="text-red-500">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 text-[#9A7318] pointer-events-none flex items-center justify-center">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </span>
                            <input type="text"
                                   id="home-track-order-number"
                                   name="order_number"
                                   placeholder="যেমন: GB-260729-XXXX"
                                   required
                                   maxlength="32"
                                   autocomplete="off"
                                   class="w-full h-11 pl-10 pr-4 bg-white border border-[#D9CDB8] rounded-xl font-mono text-xs uppercase text-[#181512] placeholder:text-[#A89883] placeholder:font-sans focus:outline-none focus:border-[#C9A84C] focus:ring-2 focus:ring-[#C9A84C]/20 transition">
                        </div>
                    </div>

                    <!-- Mobile Number Input -->
                    <div class="md:col-span-4 space-y-1.5">
                        <label for="home-track-phone" class="block text-xs font-bold text-[#4A3E2D]" style="font-family: 'Hind Siliguri', sans-serif;">
                            মোবাইল নম্বর <span class="text-red-500">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 text-[#9A7318] pointer-events-none flex items-center justify-center">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </span>
                            <input type="tel"
                                   id="home-track-phone"
                                   name="phone"
                                   placeholder="যেমন: 017XXXXXXXX"
                                   required
                                   inputmode="tel"
                                   autocomplete="tel"
                                   maxlength="18"
                                   class="w-full h-11 pl-10 pr-4 bg-white border border-[#D9CDB8] rounded-xl font-mono text-xs text-[#181512] placeholder:text-[#A89883] placeholder:font-sans focus:outline-none focus:border-[#C9A84C] focus:ring-2 focus:ring-[#C9A84C]/20 transition">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="md:col-span-3">
                        <button type="submit"
                                id="home-track-submit-btn"
                                class="w-full h-11 px-6 bg-[#181512] hover:bg-[#25201A] text-[#E8C96A] border border-[#C9A84C]/50 font-bold text-xs rounded-xl shadow-xs hover:shadow-sm transition flex items-center justify-center gap-2 cursor-pointer disabled:cursor-not-allowed disabled:opacity-60"
                                style="font-family: 'Hind Siliguri', sans-serif;">
                            <svg id="home-track-btn-icon" class="h-4 w-4 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <svg id="home-track-btn-spinner" class="h-4 w-4 animate-spin text-[#E8C96A] hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                                <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor"></path>
                            </svg>
                            <span id="home-track-btn-text">অর্ডার ট্র্যাক করুন</span>
                        </button>
                    </div>

                </div>
            </form>

            <!-- Error Alert -->
            <div id="home-track-error" class="hidden mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700 flex items-start gap-2.5" role="alert" style="font-family: 'Hind Siliguri', sans-serif;">
                <svg class="h-4 w-4 text-red-600 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div id="home-track-error-text" class="flex-1 font-medium"></div>
            </div>

            <!-- Live Tracking Results Card (Dynamic) -->
            <div id="home-track-result" class="hidden mt-6 transition-all duration-300">
                <!-- Injected via JavaScript -->
            </div>

        </div>
    </div>
</section>

<!-- Vanilla JS Inline Driver for Instant Zero-Reload Tracking -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bb-home-tracking-form');
    if (!form) return;

    const submitBtn = document.getElementById('home-track-submit-btn');
    const btnIcon = document.getElementById('home-track-btn-icon');
    const btnSpinner = document.getElementById('home-track-btn-spinner');
    const btnText = document.getElementById('home-track-btn-text');
    const errorBox = document.getElementById('home-track-error');
    const errorText = document.getElementById('home-track-error-text');
    const resultBox = document.getElementById('home-track-result');

    function toBnNumber(val) {
        if (!val && val !== 0) return '';
        const enToBn = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
        return String(val).replace(/[0-9]/g, d => enToBn[d] || d);
    }

    function formatDateBn(val) {
        if (!val) return '';
        try {
            const d = new Date(val);
            if (isNaN(d.getTime())) return '';
            return new Intl.DateTimeFormat('bn-BD', { dateStyle: 'medium', timeStyle: 'short' }).format(d);
        } catch (e) {
            return '';
        }
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const orderNumber = document.getElementById('home-track-order-number').value.trim();
        const phone = document.getElementById('home-track-phone').value.trim();

        // Reset display
        errorBox.classList.add('hidden');
        resultBox.classList.add('hidden');
        resultBox.innerHTML = '';

        if (!orderNumber || !phone) {
            errorText.textContent = 'অনুগ্রহ করে অর্ডার নম্বর ও মোবাইল নম্বর উভয় ফিল্ড পূরণ করুন।';
            errorBox.classList.remove('hidden');
            return;
        }

        // Loading state
        submitBtn.disabled = true;
        btnIcon.classList.add('hidden');
        btnSpinner.classList.remove('hidden');
        btnText.textContent = 'অনুসন্ধান চলছে...';

        try {
            const csrfToken = document.querySelector('input[name="_token"]')?.value || '';
            const response = await fetch('{{ route("orders.track.lookup") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    order_number: orderNumber,
                    phone: phone
                })
            });

            const result = await response.json();

            if (!response.ok) {
                const message = result.message || 'অর্ডার পাওয়া যায়নি। অর্ডার নম্বর ও মোবাইল নম্বর সঠিক কিনা যাচাই করুন।';
                errorText.textContent = message;
                errorBox.classList.remove('hidden');
                return;
            }

            const order = result.data || {};
            const histories = Array.isArray(order.histories) ? order.histories : [];

            // Build Timeline HTML
            let timelineHtml = '';
            if (histories.length === 0) {
                timelineHtml = `
                    <div class="rounded-xl border border-[#EBE1CF] bg-white p-3.5 text-xs text-[#7A6C5B]" style="font-family: 'Hind Siliguri', sans-serif;">
                        অর্ডারটি সফলভাবে গৃহীত হয়েছে। পরবর্তী কুরিয়ার আপডেট শীঘ্রই এখানে দেখা যাবে।
                    </div>
                `;
            } else {
                timelineHtml = '<div class="relative pl-6 border-l-2 border-[#C9A84C] space-y-4 my-2">';
                histories.forEach(h => {
                    const formattedDate = formatDateBn(h.created_at);
                    timelineHtml += `
                        <div class="relative">
                            <span class="absolute -left-[31px] top-0 w-4 h-4 rounded-full bg-emerald-600 border-2 border-white text-white flex items-center justify-center text-[8px]">✓</span>
                            <div class="text-xs">
                                <span class="font-bold text-[#181512] text-sm">${h.label || h.status}</span>
                                ${h.note ? `<p class="text-[#6C5E4E] text-xs mt-0.5">${h.note}</p>` : ''}
                                ${formattedDate ? `<span class="text-[11px] text-[#8C7E6D] mt-0.5 block">${formattedDate}</span>` : ''}
                            </div>
                        </div>
                    `;
                });
                timelineHtml += '</div>';
            }

            // Status color badge
            let badgeClass = 'bg-amber-50 text-amber-800 border-amber-200';
            const st = (order.status || '').toLowerCase();
            if (st.includes('delivered') || st.includes('completed')) {
                badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-200';
            } else if (st.includes('cancelled') || st.includes('failed')) {
                badgeClass = 'bg-red-50 text-red-800 border-red-200';
            } else if (st.includes('shipped') || st.includes('courier')) {
                badgeClass = 'bg-blue-50 text-blue-800 border-blue-200';
            }

            resultBox.innerHTML = `
                <div class="rounded-2xl border-2 border-[#E5D5B8] bg-white p-5 sm:p-6 shadow-sm space-y-5">
                    
                    <!-- Result Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#EBE1CF]">
                        <div>
                            <span class="text-xs text-[#8C7E6D]" style="font-family: 'Hind Siliguri', sans-serif;">অর্ডার নম্বর:</span>
                            <h3 class="font-mono text-lg font-bold text-[#9A7318]">${order.order_number || ''}</h3>
                            <p class="text-xs text-[#5C5243] mt-0.5" style="font-family: 'Hind Siliguri', sans-serif;">গ্রাহকের নাম: <strong class="text-[#181512] font-semibold">${order.customer_name || 'সম্মানিত গ্রাহক'}</strong></p>
                        </div>
                        <div class="self-start sm:self-center">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1 text-xs font-bold ${badgeClass}" style="font-family: 'Hind Siliguri', sans-serif;">
                                <span class="w-2 h-2 rounded-full bg-current"></span>
                                <span>${order.status_label || order.status || 'প্রসেসিং'}</span>
                            </span>
                        </div>
                    </div>

                    <!-- Courier & Tracking Info Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-[#FAF5EA] border border-[#EBE1CF] p-4 text-xs" style="font-family: 'Hind Siliguri', sans-serif;">
                        <div>
                            <span class="text-[#8C7E6D] block mb-0.5">কুরিয়ার সংস্থা:</span>
                            <strong class="text-[#181512] font-bold text-sm">${order.courier_name || 'এখনও কুরিয়ারে হস্তান্তর হয়নি'}</strong>
                        </div>
                        <div>
                            <span class="text-[#8C7E6D] block mb-0.5">ট্র্যাকিং কোড:</span>
                            <strong class="font-mono text-sm font-bold text-[#9A7318]">${order.tracking_code || 'নির্ধারিত হয়নি'}</strong>
                        </div>
                    </div>

                    <!-- Timeline Section -->
                    <div class="pt-2">
                        <h4 class="font-bold text-xs text-[#4A3E2D] mb-3 uppercase tracking-wider flex items-center gap-1.5" style="font-family: 'Hind Siliguri', sans-serif;">
                            <svg class="h-3.5 w-3.5 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span>অর্ডার অগ্রগতির ইতিহাস (টাইমলাইন):</span>
                        </h4>
                        ${timelineHtml}
                    </div>

                    <!-- Bottom Action Link -->
                    <div class="pt-3 border-t border-[#EBE1CF] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs" style="font-family: 'Hind Siliguri', sans-serif;">
                        <span class="text-[#8C7E6D]">অর্ডার সংক্রান্ত যে কোনো তথ্যের জন্য আমাদের হটলাইনে যোগাযোগ করতে পারেন।</span>
                        <a href="{{ route('orders.track') }}?order=${encodeURIComponent(order.order_number)}&phone=${encodeURIComponent(phone)}"
                           class="inline-flex items-center gap-1.5 font-bold text-[#9A7318] hover:text-[#7A5B10] transition" style="text-decoration:none;">
                            <span>পূর্ণাঙ্গ ট্র্যাকিং পেজ দেখুন</span>
                            <span>→</span>
                        </a>
                    </div>

                </div>
            `;

            resultBox.classList.remove('hidden');

            // Smooth scroll to result
            resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        } catch (err) {
            errorText.textContent = 'সার্ভারের সাথে সংযোগ স্থাপন করা যায়নি। অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।';
            errorBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            btnIcon.classList.remove('hidden');
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'অর্ডার ট্র্যাক করুন';
        }
    });
});
</script>
