<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-slate-100 px-4 py-6">

        {{-- LOGIN CARD --}}
        <div class="w-full max-w-sm overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">

            <div class="px-5 py-6 sm:px-7 sm:py-7">

                {{-- HEADING --}}
                <div class="mb-6">
                    <h2 class="text-lg font-semibold tracking-tight text-slate-900">
                        Masuk ke Akun
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Silakan masuk untuk melanjutkan pembelajaran.
                    </p>
                </div>

                {{-- SESSION STATUS --}}
                <x-auth-session-status class="mb-3" :status="session('status')" />

                {{-- LOGIN FORM --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    {{-- EMAIL --}}
                    <div>
                        <x-input-label for="email" :value="__('Email Address')"
                            class="text-xs font-medium text-slate-700" />

                        <x-text-input id="email"
                            class="mt-1.5 block w-full rounded-md border-slate-300 px-3 py-2.5 text-xs shadow-none placeholder:text-slate-400 focus:border-slate-700 focus:ring-1 focus:ring-slate-700"
                            type="email" name="email" :value="old('email')" placeholder="nama@email.com" required
                            autofocus autocomplete="username" />

                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    {{-- PASSWORD --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')"
                            class="text-xs font-medium text-slate-700" />

                        <x-text-input id="password"
                            class="mt-1.5 block w-full rounded-md border-slate-300 px-3 py-2.5 text-xs shadow-none placeholder:text-slate-400 focus:border-slate-700 focus:ring-1 focus:ring-slate-700"
                            type="password" name="password" placeholder="Masukkan password" required
                            autocomplete="current-password" />

                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- REMEMBER & FORGOT --}}
                    <div class="flex items-center justify-between gap-2">

                        <label for="remember_me" class="inline-flex items-center gap-1.5">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="h-3.5 w-3.5 rounded border-slate-300 text-slate-800 focus:ring-slate-700">

                            <span class="text-xs text-slate-600">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs text-slate-600 transition hover:text-slate-900 hover:underline">
                            Lupa password?
                        </a>
                        @endif

                    </div>

                    {{-- LOGIN BUTTON --}}
                    <button type="submit"
                        class="w-full rounded-md bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                        Masuk ke Sistem
                    </button>

                </form>

                {{-- DIVIDER --}}
                <div class="relative my-5">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>

                    <div class="relative flex justify-center">
                        <span class="bg-white px-3 text-[10px] text-slate-400">
                            ATAU
                        </span>
                    </div>
                </div>

                {{-- GOOGLE LOGIN --}}
                <a href="{{ route('auth.google.redirect') }}"
                    class="flex w-full items-center justify-center gap-2 rounded-md border border-slate-300 bg-white px-3 py-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400">

                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 48 48">
                        <path fill="#EA4335"
                            d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                        <path fill="#4285F4"
                            d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.74 7.18l7.27 5.64c4.24-3.91 6.69-9.68 6.69-17.29z" />
                        <path fill="#FBBC05"
                            d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.75-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.88.93 7.55 2.56 10.78l7.97-6.19z" />
                        <path fill="#34A853"
                            d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.27-5.64c-2.02 1.35-4.61 2.16-8.64 2.16-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                    </svg>

                    Login dengan Google
                </a>

            </div>
        </div>

    </div>

</x-guest-layout>