<x-guest-layout>
    <div class="grid grid-cols-1 md:grid-cols-2 px-2 md:px-0 md:pl-5 h-auto md:h-[26rem]">
        <div style="background-image: url('images/1.JPG'); background-size: cover; background-position: center;"
            class="relative  min-h-[20rem] md:h-full rounded-none md:rounded-lg">

            <div class="absolute inset-0 bg-black bg-opacity-20 z-10"></div>

            <img src="images/3.png" alt="logo" class="absolute top-0 left-0 w-20 h-auto m-2 rounded-lg z-20">

            <a href="{{ route('home') }}"
                class="bg-slate-100 absolute top-3 right-2 p-1 px-4 rounded-full font-sm z-20">Back
                to website
                <span class="ml-1">
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>
        <div class="px-5 md:px-10 pt-5 md:pt-10">
            <div class="text-white">
                <h1 class="text-2xl md:text-3xl font-black">Create an account</h1>
                <p class="my-2 md:my-4 text-sm md:text-base">Already have an account?
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">
                        Log in
                    </a>
                </p>
            </div>
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="relative mt-4">
                    <i class="fas fa-user absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="name" class="block mt-1 w-full pl-10" type="text" name="name"
                        :value="old('name')" placeholder="Name" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="relative mt-4">
                    <i class="fas fa-envelope absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="email" class="block mt-1 w-full pl-10" type="email" name="email"
                        :value="old('email')" placeholder="Email" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="relative mt-4">
                    <i class="fas fa-lock absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="password" class="block mt-1 w-full pl-10" type="password" name="password"
                        placeholder="Password" required autocomplete="new-password" />

                    <button type="button" onclick="togglePasswordVisibility('password')"
                        class="absolute top-3 right-2 text-slate-900">
                        <i class="fas fa-eye"></i>
                    </button>

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="relative mt-4">
                    <i class="fas fa-lock absolute left-3 top-3 text-slate-900"></i>
                    <x-text-input id="password_confirmation" class="block mt-1 w-full pl-10" type="password"
                        placeholder="Confirm Password" name="password_confirmation" required
                        autocomplete="new-password" />

                    <button type="button" onclick="togglePasswordVisibility('password_confirmation')"
                        class="absolute top-3 right-2 text-slate-900">
                        <i class="fas fa-eye"></i>
                    </button>

                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ms-4">
                        {{ __('Register') }}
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
