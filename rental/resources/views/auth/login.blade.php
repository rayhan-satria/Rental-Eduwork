<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <h1 class="text-2xl font-bold">Masuk</h1>
    <p class="mt-1 mb-6 text-sm text-gray-600">Untuk customer dan admin, satu halaman yang sama.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Ingat saya -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-400 text-teal-700 shadow-sm focus:ring-teal-500" name="remember">
                <span class="ms-2 text-sm text-gray-700">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-teal-700 hover:underline" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full justify-center py-3">
            Masuk
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:underline">Daftar</a>
    </p>
</x-guest-layout>
