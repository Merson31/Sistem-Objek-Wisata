<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-4xl text-white" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-2 md:mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <div class="p-4 md:p-8 bg-white shadow-lg sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="mt-6 md:mt-0 p-4 md:p-8 bg-white shadow-lg sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                <div class="p-4 md:p-8 bg-white shadow-lg sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
