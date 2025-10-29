<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Informasi Data Dinas') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Perbarui informasi nama akun dan email Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('department.profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="mb-3">
            <x-input-label for="name" :value="__('Name')" style="color: black; font-size:0.9rem;" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" style="color: black;"
                :value="old('name', $department->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" style="color: black;" :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" style="color: black; font-size: 0.9rem;" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" style="color: black;"
                :value="old('email', $department->email)" required autocomplete="adminname" />
            <x-input-error class="mt-2" style="color: black;" :messages="$errors->get('email')" />

            @if ($department instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$department->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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

        <div class="flex items-center gap-4">
            <x-primary-button style="background-color: rgb(51 65 85)">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
