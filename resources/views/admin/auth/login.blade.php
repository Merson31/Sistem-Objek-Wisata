<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="grid grid-cols-1 md:grid-cols-2 px-2 md:px-0 md:pl-5 h-auto md:h-[26rem]">
        <div style="background-image: url('../images/1.JPG'); background-size: cover; background-position: center;"
            class="relative min-h-[20rem] md:h-full rounded-none md:rounded-lg">

            <div class="absolute inset-0 bg-black bg-opacity-20 z-10"></div>

            <img src="../images/3.png" alt="logo" class="absolute top-0 left-0 w-20 h-auto m-2 rounded-lg z-20">

            <a href="{{ route('home') }}"
                class="bg-slate-100 absolute top-3 right-2 p-1 px-4 rounded-full font-sm z-20">Back
                to website
                <span class="ml-1">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>
        <div class="px-5 md:px-10 pt-5 md:pt-20">
            <div class="text-white">
                <h1 class="text-xl md:text-2xl font-black text-center">Login Account Admin</h1>
            </div>
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <!-- Email Address -->
                <div class="relative mt-4">
                    <i class="fas fa-envelope absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="email" class="block mt-1 w-full pl-10" type="email" name="email"
                        :value="old('email')" placeholder="Email" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="relative mt-4">
                    <i class="fas fa-lock absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="password" class="block mt-1 w-full pl-10" type="password" name="password"
                        placeholder="Password" required autocomplete="current-password" />

                    <button type="button" onclick="togglePasswordVisibility('password')"
                        class="absolute top-3 right-2 text-slate-900">
                        <i class="fas fa-eye"></i>
                    </button>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                {{-- <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            name="remember">
                        <span class="ms-2 text-sm text-white">{{ __('Remember me') }}</span>
                    </label>
                </div> --}}

                <div class="my-4">
                    {{-- @if (Route::has('password.request'))
                        <a class="underline text-sm text-blue-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif --}}

                    <x-primary-button class="w-full flex justify-center uppercase">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <x-slot name="footerScripts">
        <script>
            function togglePasswordVisibility(fieldId) {
                const field = document.getElementById(fieldId);
                const icon = field.nextElementSibling.querySelector('i');
                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        </script>
    </x-slot>

</x-guest-layout>
