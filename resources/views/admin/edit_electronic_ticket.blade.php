<x-admin-app-layout>

    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('admin.layouts.navbar')

                <div class="bg-white rounded-lg p-6" style="margin: 1.5rem;">
                    <h1 class="text-xl font-bold mb-4">Pengelolaan Tiket Elektronik</h1>

                    <form action="{{ route('admin.electronic_ticket.update', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-2 gap-x-6">
                            <div class="mb-4">
                                <label for="ticket_price_international"
                                    class="block text-base font-medium text-gray-700">Harga
                                    Tiket Internasional</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-dollar-sign text-gray-400"></i>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_international"
                                        name="ticket_price_international"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_international }}" required>
                                </div>
                                @error('ticket_price_international')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_adult" class="block text-base font-medium text-gray-700">Harga
                                    Dewasa</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-dollar-sign text-gray-400"></i>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_adult"
                                        name="ticket_price_adult"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_adult }}" required>
                                </div>
                                @error('ticket_price_adult')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_researcher"
                                    class="block text-base font-medium text-gray-700">Harga
                                    Peneliti</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-dollar-sign text-gray-400"></i>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_researcher"
                                        name="ticket_price_researcher"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_researcher }}" required>
                                </div>
                                @error('ticket_price_researcher')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_child" class="block text-base font-medium text-gray-700">Harga
                                    Anak-anak</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-dollar-sign text-gray-400"></i>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_child"
                                        name="ticket_price_child"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_child }}" required>
                                </div>
                                @error('ticket_price_child')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div
                            style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); column-gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div class="">
                                <label for="payment_method" class="block text-base font-medium text-gray-700">Metode
                                    Pembayaran</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-building-columns text-gray-400"></i>
                                    </div>
                                    <input type="text" id="payment_method" name="payment_method"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $payment_method }}" required>
                                </div>
                                @error('payment_method')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="">
                                <label for="account_holder_name" class="block text-base font-medium text-gray-700">Nama
                                    Pemegang Rekening</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-user-large text-gray-400"></i>
                                    </div>
                                    <input type="text" id="account_holder_name" name="account_holder_name"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $account_holder_name }}" required>
                                </div>
                                @error('account_holder_name')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="">
                                <label for="account_number" class="block text-base font-medium text-gray-700">Nomor
                                    Rekening</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-credit-card text-gray-400"></i>
                                    </div>
                                    <input type="text" id="account_number" name="account_number"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $account_number }}" required>
                                </div>
                                @error('account_number')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end gap-x-2">
                            <a href="{{ route('admin.electronic_ticket.index', ['id' => $ticket->id]) }}"
                                class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700"
                                style="font-weight: 600; box-shadow: 2px 2px 8px -3px rgb(68, 67, 67), -2px 2px 8px -3px rgb(68, 67, 67);">Kembali</a>
                            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-md"
                                style="font-weight: 600; box-shadow: 2px 2px 8px -3px rgb(68, 67, 67), -2px 2px 8px -3px rgb(68, 67, 67);">Update</button>
                        </div>


                    </form>
                </div>



            </div>

            @include('admin.layouts.footer')

        </div>

        <!-- end of project -->
    </main>

</x-admin-app-layout>
