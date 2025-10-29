<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar', ['department' => $department])
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')
                <div class="bg-white rounded-lg p-6" style="margin: 1.5rem">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Department Profile') }}
                    </h2>

                    <div class="py-12">
                        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                                <div class="max-w-xl">
                                    @include('department.profile.partials.update-profile-information-form')
                                </div>
                            </div>

                            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                                <div class="max-w-xl">
                                    @include('department.profile.partials.update-password-form')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-department-app-layout>
