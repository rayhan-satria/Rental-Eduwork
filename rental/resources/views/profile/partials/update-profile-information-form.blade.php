<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    {{-- Status Verifikasi --}}
    <div class="mt-6 p-4 rounded-lg border
        {{ $user->is_verified
            ? 'bg-green-50 border-green-200'
            : ($user->verification_note
                ? 'bg-red-50 border-red-200'
                : 'bg-yellow-50 border-yellow-200') }}">

        @if ($user->is_verified)
            <h3 class="font-semibold text-green-800">
                Akun Terverifikasi
            </h3>
            <p class="text-sm text-green-700 mt-1">
                Dokumen Anda sudah diperiksa dan disetujui admin.
            </p>

        @elseif ($user->verification_note)
            <h3 class="font-semibold text-red-800">
                Verifikasi Ditolak
            </h3>
            <p class="text-sm text-red-700 mt-1">
                Catatan: {{ $user->verification_note }}
            </p>
            <p class="text-sm text-red-700 mt-2">
                Silakan perbaiki dokumen sesuai catatan admin, lalu unggah kembali.
            </p>

        @else
            @if (!$user->ktp_image || !$user->sim_image)
                <h3 class="font-semibold text-yellow-800">
                    Dokumen Belum Lengkap
                </h3>
                <p class="text-sm text-yellow-700 mt-1">
                    Silakan unggah foto KTP dan SIM untuk melanjutkan proses verifikasi.
                </p>
            @else
                <h3 class="font-semibold text-yellow-800">
                    Menunggu Verifikasi
                </h3>
                <p class="text-sm text-yellow-700 mt-1">
                    Dokumen Anda sedang menunggu pemeriksaan admin.
                </p>
            @endif
        @endif
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" 
        action="{{ route('profile.update') }}" 
        class="mt-6 space-y-6"
        enctype="multipart/form-data"
    >

        @csrf
        @method('patch')

        <!-- Name -->
        <div>
            <x-input-label 
                for="name" 
                :value="__('Name')" 
            />
            <x-text-input 
                id="name" 
                name="name" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('name', $user->name)" 
                required 
                autofocus 
                autocomplete="name" 
            />
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('name')" 
            />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label 
                for="email" 
                :value="__('Email')" 
            />
            <x-text-input 
                id="email" 
                name="email" 
                type="email" 
                class="mt-1 block w-full" 
                :value="old('email', $user->email)" 
                required 
                autocomplete="username" 
            />
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('email')" 
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Phone Number -->
        <div>
            <x-input-label 
                for="phone_number" 
                :value="__('Phone')" 
            />
            <x-text-input 
                id="phone_number" 
                name="phone_number" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('phone_number', $user->phone_number)" 
                required 
                autocomplete="phone_number" 
            />
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('phone_number')" 
            />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyPhone && ! $user->hasVerifiedPhone())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your phone number is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification phone number.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your phone number.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Address -->
        <div>
            <x-input-label 
                for="address" 
                :value="__('Address')" 
            />
            <x-text-input 
                id="address" 
                name="address" 
                type="text" 
                class="mt-1 block w-full" 
                :value="old('address', $user->address)" 
                required 
                autocomplete="address" 
            />
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('address')" 
            />
        </div>

        <!-- KTP Image -->
        <div>
            <x-input-label 
                for="ktp_image" 
                :value="__('KTP Image')" 
            />
            <x-text-input 
                id="ktp_image" 
                name="ktp_image" 
                type="file" 
                accept=".jpg,.jpeg,.png,.webp,.avif"
                class="mt-1 block w-full" 
            />
            @if ($user->ktp_image)
                <p class="text-sm text-green-600 mt-1">
                    KTP Sudah diunggah
                </p>
            @else
                <p class="text-sm text-red-600 mt-1">
                    KTP Belum diunggah
                </p>
            @endif
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('ktp_image')" 
            />
        </div>
        
        <!-- SIM Image -->
        <div>
            <x-input-label 
                for="sim_image" 
                :value="__('SIM Image')" 
            />
            <x-text-input 
                id="sim_image" 
                name="sim_image" 
                type="file" 
                accept=".jpg,.jpeg,.png,.webp,.avif"
                class="mt-1 block w-full" 
            />
            @if ($user->sim_image)
                <p class="text-sm text-green-600 mt-1">
                    SIM Sudah diunggah
                </p>
            @else
                <p class="text-sm text-red-600 mt-1">
                    SIM Belum diunggah
                </p>
            @endif
            <x-input-error 
                class="mt-2" 
                :messages="$errors->get('sim_image')" 
            />
        </div>

        <!-- Button -->
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
