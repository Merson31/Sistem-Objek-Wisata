<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Perbarui Kata Sandi') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.') }}
        </p>
    </header>

    <form method="post" action="{{ route('department.password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div class="mb-3">
            <x-input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')"
                style="color: black; font-size: 0.9rem;" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="mt-1 block w-full" style="color: black;" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" style="color: black;" />
        </div>

        <div class="mb-3">
            <x-input-label for="update_password_password" :value="__('Kata Sandi Baru')" style="color: black; font-size: 0.9rem;" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full"
                style="color: black;" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" style="color: black;" />
        </div>

        <div class="mb-3">
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi')"
                style="color: black; font-size: 0.9rem;" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full" style="color: black;" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" style="color: black;" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button style="background-color: rgb(51 65 85)">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
