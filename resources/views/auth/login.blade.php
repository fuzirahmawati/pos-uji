<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form
        method="POST"
        action="{{ route('login') }}"
        autocomplete="on"
        id="login-form"
    >
        @csrf

        {{-- EMAIL --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        {{-- PASSWORD --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div style="position: relative; margin-top: 4px; width: 100%;">

                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    style="padding-right: 48px;"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                />

                {{-- TOMBOL LIHAT PASSWORD --}}
                <button
                    type="button"
                    id="toggle-password"
                    aria-label="Lihat password"
                    aria-pressed="false"
                    title="Lihat password"
                    style="
                        position: absolute;
                        right: 12px;
                        top: 50%;
                        transform: translateY(-50%);
                        width: 28px;
                        height: 28px;
                        padding: 0;
                        margin: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: transparent;
                        border: none;
                        color: #927d70;
                        cursor: pointer;
                        z-index: 5;
                    "
                >
                    {{-- IKON MATA TERBUKA --}}
                    <svg
                        id="eye-open"
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    {{-- IKON MATA TERTUTUP --}}
                    <svg
                        id="eye-closed"
                        xmlns="http://www.w3.org/2000/svg"
                        width="21"
                        height="21"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        style="display: none;"
                    >
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 4.1"/>
                        <path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                    </svg>
                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        {{-- REMEMBER ME --}}
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-[#C9B8A8] text-[#B77B4B] shadow-sm focus:ring-[#B77B4B]"
                    name="remember"
                >

                <span class="ms-2 text-sm text-gray-600">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>

        {{-- TOMBOL LOGIN --}}
        <div class="flex items-center justify-end mt-4">

            @if (Route::has('password.request'))
                <a
                    class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#B77B4B]"
                    href="{{ route('password.request') }}"
                >
                    Lupa password? Klik disini!
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>

        </div>
    </form>

    {{-- JAVASCRIPT LIHAT / SEMBUNYIKAN PASSWORD --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (!passwordInput || !toggleButton) {
                return;
            }

            toggleButton.addEventListener('click', function () {

                const isHidden = passwordInput.type === 'password';

                passwordInput.type = isHidden ? 'text' : 'password';

                eyeOpen.style.display = isHidden ? 'none' : 'block';
                eyeClosed.style.display = isHidden ? 'block' : 'none';

                toggleButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Lihat password'
                );

                toggleButton.setAttribute(
                    'aria-pressed',
                    isHidden ? 'true' : 'false'
                );

                toggleButton.setAttribute(
                    'title',
                    isHidden ? 'Sembunyikan password' : 'Lihat password'
                );

            });

        });
    </script>

</x-guest-layout>