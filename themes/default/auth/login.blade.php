@php
    /*
    |--------------------------------------------------------------------------
    | Available authentication portals
    |--------------------------------------------------------------------------
    */
    $authTypes = [
        'customer' => [
            'title' => 'কাস্টমার',
            'heading' => 'কাস্টমার লগইন',
            'description' => 'অর্ডার, ডেলিভারি ও ব্যক্তিগত তথ্য পরিচালনা করুন।',
            'route' => 'customer.login',
        ],

        'author' => [
            'title' => 'লেখক',
            'heading' => 'লেখক লগইন',
            'description' => 'আপনার বই, রয়্যালটি ও লেখক প্রোফাইল পরিচালনা করুন।',
            'route' => 'author.login',
        ],

        'publisher' => [
            'title' => 'পাবলিশার',
            'heading' => 'পাবলিশার লগইন',
            'description' => 'বই, বিক্রয়, স্টক ও প্রকাশনা কার্যক্রম পরিচালনা করুন।',
            'route' => 'publisher.login',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Determine currently selected authentication portal
    |--------------------------------------------------------------------------
    */
    $activeAuth = match (true) {
        request()->routeIs('author.login') => 'author',
        request()->routeIs('publisher.login') => 'publisher',
        default => 'customer',
    };

    // Preserve selected portal after validation failure.
    if (is_string(old('auth_type')) && isset($authTypes[old('auth_type')])) {
        $activeAuth = old('auth_type');
    }

    $currentAuth = $authTypes[$activeAuth];
@endphp

<x-layouts.app>
    <main
        class="relative flex min-h-[calc(100vh-80px)] items-center overflow-hidden bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">

        {{-- Decorative background --}}
        <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-amber-200/40 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-orange-200/30 blur-3xl">
        </div>

        <div class="relative mx-auto w-full max-w-6xl">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/70">

                <div class="grid lg:grid-cols-12">

                    {{-- Left brand section --}}
                    <section
                        class="relative hidden overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-amber-950 p-10 text-white lg:col-span-5 lg:flex lg:flex-col lg:justify-between">

                        <div
                            class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border border-amber-400/20">
                        </div>

                        <div
                            class="pointer-events-none absolute -right-28 -top-28 h-80 w-80 rounded-full border border-amber-400/10">
                        </div>

                        <div class="relative">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                                <span
                                    class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-xl font-black text-slate-950 shadow-lg shadow-amber-950/30">
                                    ব
                                </span>

                                <span>
                                    <span class="block text-xl font-bold tracking-wide">
                                        Granthobazar
                                    </span>

                                    <span class="block text-xs text-slate-400">
                                        বইয়ের বিশ্ব, আপনার হাতের মুঠোয়
                                    </span>
                                </span>
                            </a>

                            <div class="mt-16">
                                <span
                                    class="inline-flex items-center rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-1 text-xs font-semibold text-amber-300">
                                    নিরাপদ মাল্টি-অথেন্টিকেশন
                                </span>

                                <h1 class="mt-6 text-4xl font-bold leading-tight">
                                    আপনার নির্দিষ্ট পোর্টালে
                                    <span class="text-amber-400">নিরাপদে লগইন</span>
                                    করুন
                                </h1>

                                <p class="mt-5 max-w-md text-sm leading-7 text-slate-300">
                                    কাস্টমার, লেখক এবং পাবলিশারের জন্য পৃথক ও নিরাপদ
                                    অ্যাকাউন্ট ব্যবস্থাপনা।
                                </p>
                            </div>
                        </div>

                        <div class="relative mt-12 space-y-4">
                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-amber-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75M12 3l7.5 3v5.25c0 4.64-3.2 8.94-7.5 9.75-4.3-.81-7.5-5.11-7.5-9.75V6L12 3Z" />
                                    </svg>
                                </span>

                                <div>
                                    <p class="text-sm font-semibold">নিরাপদ অ্যাকাউন্ট</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-400">
                                        প্রতিটি ব্যবহারকারী ধরনের জন্য আলাদা authentication flow।
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-amber-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>

                                <div>
                                    <p class="text-sm font-semibold">সহজ ব্যবস্থাপনা</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-400">
                                        অর্ডার, বই, রয়্যালটি এবং প্রকাশনা এক জায়গা থেকে পরিচালনা করুন।
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p class="relative mt-12 text-xs text-slate-500">
                            &copy; {{ date('Y') }} Granthobazar. সর্বস্বত্ব সংরক্ষিত।
                        </p>
                    </section>

                    {{-- Login section --}}
                    <section class="p-6 sm:p-10 lg:col-span-7 lg:p-14">

                        {{-- Mobile branding --}}
                        <div class="mb-8 flex items-center justify-between lg:hidden">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-amber-300 to-amber-500 font-black text-slate-950">
                                    ব
                                </span>

                                <span class="font-bold text-slate-900">
                                    Granthobazar
                                </span>
                            </a>
                        </div>

                        <div class="mx-auto max-w-xl">
                            <div>
                                <p class="text-sm font-semibold text-amber-600">
                                    অ্যাকাউন্টে প্রবেশ করুন
                                </p>

                                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                                    {{ $currentAuth['heading'] }}
                                </h2>

                                <p class="mt-3 text-sm leading-6 text-slate-500">
                                    {{ $currentAuth['description'] }}
                                </p>
                            </div>

                            {{-- Authentication type selector --}}
                            <div class="mt-8">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">
                                    অ্যাকাউন্টের ধরন নির্বাচন করুন
                                </p>

                                <div class="grid grid-cols-3 gap-2 rounded-2xl bg-slate-100 p-1.5">
                                    @foreach ($authTypes as $type => $auth)
                                        <a href="{{ route($auth['route']) }}"
                                            @if ($activeAuth === $type) aria-current="page" @endif
                                            class="group flex min-h-20 flex-col items-center justify-center gap-2 rounded-xl px-2 py-3 text-center text-xs font-bold transition-all duration-200
                                                {{ $activeAuth === $type
                                                    ? 'bg-white text-slate-950 shadow-md ring-1 ring-slate-200'
                                                    : 'text-slate-500 hover:bg-white/60 hover:text-slate-800' }}">

                                            @switch($type)
                                                @case('customer')
                                                    <svg class="h-5 w-5 {{ $activeAuth === $type ? 'text-amber-600' : 'text-slate-400 group-hover:text-amber-600' }}"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.93 17.93 0 0 1 12 21.75c-2.69 0-5.24-.59-7.5-1.65Z" />
                                                    </svg>
                                                @break

                                                @case('author')
                                                    <svg class="h-5 w-5 {{ $activeAuth === $type ? 'text-amber-600' : 'text-slate-400 group-hover:text-amber-600' }}"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487ZM16.862 4.487 19.5 7.125" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19.5 13.5V19.125A1.875 1.875 0 0 1 17.625 21H4.875A1.875 1.875 0 0 1 3 19.125V6.375A1.875 1.875 0 0 1 4.875 4.5H10.5" />
                                                    </svg>
                                                @break

                                                @case('publisher')
                                                    <svg class="h-5 w-5 {{ $activeAuth === $type ? 'text-amber-600' : 'text-slate-400 group-hover:text-amber-600' }}"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M3.75 4.5h16.5v15H3.75v-15Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M8.25 4.5v15M12 8.25h4.5M12 12h4.5M12 15.75h3" />
                                                    </svg>
                                                @break
                                            @endswitch

                                            <span>{{ $auth['title'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Session message --}}
                            @if (session('status'))
                                <div
                                    class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m9 12.75 2.25 2.25L15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>

                                    <span>{{ session('status') }}</span>
                                </div>
                            @endif

                            {{-- Login form --}}
                            <form method="POST" action="{{ route($currentAuth['route']) }}" class="mt-8 space-y-5">
                                @csrf

                                <input type="hidden" name="auth_type" value="{{ $activeAuth }}">

                                {{-- Email --}}
                                <div>
                                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                        ইমেইল ঠিকানা
                                    </label>

                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-8.56 5.707a2.25 2.25 0 0 1-2.38 0L2.25 6.75" />
                                            </svg>
                                        </div>

                                        <input id="email" name="email" type="email"
                                            value="{{ old('email') }}" required autofocus autocomplete="email"
                                            placeholder="example@email.com"
                                            class="block w-full rounded-xl border bg-white py-3.5 pl-12 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400
                                                @error('email')
                                                    border-red-400 ring-4 ring-red-100
                                                @else
                                                    border-slate-300 focus:border-amber-500 focus:ring-4 focus:ring-amber-100
                                                @enderror">
                                    </div>

                                    @error('email')
                                        <p class="mt-2 flex items-center gap-1 text-xs font-medium text-red-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v3.75m9-1.5a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 16.5h.008v.008H12V16.5Z" />
                                            </svg>

                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <label for="password" class="block text-sm font-semibold text-slate-700">
                                            পাসওয়ার্ড
                                        </label>

                                        @if (Route::has("{$activeAuth}.password.request"))
                                            <a href="{{ route("{$activeAuth}.password.request") }}"
                                                class="text-xs font-semibold text-amber-700 transition hover:text-amber-800 hover:underline">
                                                পাসওয়ার্ড ভুলে গেছেন?
                                            </a>
                                        @elseif (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"
                                                class="text-xs font-semibold text-amber-700 transition hover:text-amber-800 hover:underline">
                                                পাসওয়ার্ড ভুলে গেছেন?
                                            </a>
                                        @endif
                                    </div>

                                    <div class="relative">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-.75 10.5h10.5a2.25 2.25 0 0 0 2.25-2.25v-6A2.25 2.25 0 0 0 17.25 10.5H6.75A2.25 2.25 0 0 0 4.5 12.75v6A2.25 2.25 0 0 0 6.75 21Z" />
                                            </svg>
                                        </div>

                                        <input id="password" name="password" type="password" required
                                            autocomplete="current-password" placeholder="আপনার পাসওয়ার্ড লিখুন"
                                            class="block w-full rounded-xl border bg-white py-3.5 pl-12 pr-12 text-sm text-slate-900 outline-none transition placeholder:text-slate-400
                                                @error('password')
                                                    border-red-400 ring-4 ring-red-100
                                                @else
                                                    border-slate-300 focus:border-amber-500 focus:ring-4 focus:ring-amber-100
                                                @enderror">

                                        <button type="button" id="password-toggle"
                                            class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-slate-700"
                                            aria-label="পাসওয়ার্ড দেখুন" aria-controls="password"
                                            aria-pressed="false">

                                            <svg id="eye-open-icon" class="h-5 w-5" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .638C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>

                                            <svg id="eye-closed-icon" class="hidden h-5 w-5" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m3.98 8.223-1.934-1.934M20.02 15.777l1.934 1.934M9.88 9.88a3 3 0 1 0 4.24 4.24M6.228 6.228C4.326 7.53 2.88 9.42 2.036 11.683a1.012 1.012 0 0 0 0 .639C3.423 16.49 7.36 19.5 12 19.5a9.72 9.72 0 0 0 4.117-.903M9.75 4.75A9.755 9.755 0 0 1 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .638a10.12 10.12 0 0 1-1.005 2.022M3 3l18 18" />
                                            </svg>
                                        </button>
                                    </div>

                                    @error('password')
                                        <p class="mt-2 flex items-center gap-1 text-xs font-medium text-red-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v3.75m9-1.5a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 16.5h.008v.008H12V16.5Z" />
                                            </svg>

                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Remember me --}}
                                <div class="flex items-center">
                                    <input id="remember" name="remember" type="checkbox" value="1"
                                        @checked(old('remember'))
                                        class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">

                                    <label for="remember" class="ml-2 cursor-pointer text-sm text-slate-600">
                                        আমাকে মনে রাখুন
                                    </label>
                                </div>

                                {{-- Submit --}}
                                <button type="submit"
                                    class="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-lg shadow-amber-200 transition duration-200 hover:-translate-y-0.5 hover:from-amber-300 hover:to-amber-500 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-amber-200 active:translate-y-0">
                                    <span>{{ $currentAuth['title'] }} হিসেবে লগইন করুন</span>

                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </button>
                            </form>

                            {{-- Optional registration link --}}
                            @if (Route::has("{$activeAuth}.register"))
                                <p class="mt-8 text-center text-sm text-slate-500">
                                    এখনো অ্যাকাউন্ট নেই?

                                    <a href="{{ route("{$activeAuth}.register") }}"
                                        class="font-bold text-amber-700 transition hover:text-amber-800 hover:underline">
                                        নতুন অ্যাকাউন্ট তৈরি করুন
                                    </a>
                                </p>
                            @endif

                            <div class="mt-8 flex items-center justify-center gap-2 text-xs text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-.75 10.5h10.5a2.25 2.25 0 0 0 2.25-2.25v-6A2.25 2.25 0 0 0 17.25 10.5H6.75A2.25 2.25 0 0 0 4.5 12.75v6A2.25 2.25 0 0 0 6.75 21Z" />
                                </svg>

                                <span>আপনার তথ্য নিরাপদ ও এনক্রিপ্টেড</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.getElementById('password');
                const passwordToggle = document.getElementById('password-toggle');
                const openIcon = document.getElementById('eye-open-icon');
                const closedIcon = document.getElementById('eye-closed-icon');

                if (!passwordInput || !passwordToggle) {
                    return;
                }

                passwordToggle.addEventListener('click', function() {
                    const passwordIsVisible = passwordInput.type === 'text';

                    passwordInput.type = passwordIsVisible ? 'password' : 'text';

                    openIcon.classList.toggle('hidden', !passwordIsVisible);
                    closedIcon.classList.toggle('hidden', passwordIsVisible);

                    passwordToggle.setAttribute(
                        'aria-pressed',
                        passwordIsVisible ? 'false' : 'true'
                    );

                    passwordToggle.setAttribute(
                        'aria-label',
                        passwordIsVisible ? 'পাসওয়ার্ড দেখুন' : 'পাসওয়ার্ড লুকান'
                    );
                });
            });
        </script>
    @endpush
</x-layouts.app>
