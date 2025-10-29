<x-app-layout>
    <x-slot name="header">
        <header class="relative h-96 w-full"
            style="background-image: url('{{ asset('storage/' . $attraction->hero_image) }}'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black bg-opacity-15 z-0"></div>
            <div class="flex flex-col items-center justify-center h-full">
                <h2 class="font-black text-4xl text-white z-10" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                    Beli Tiket {{ $attraction->tourist_attraction_name }}
                </h2>
            </div>
        </header>
    </x-slot>

    <div class="">
        <div class="mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="grid grid-cols-1 md:grid-cols-2">
                    <div class="">
                        @if ($ticket)
                            <div class="border border-red-600 rounded-xl m-8 p-4 shadow-[10px_10px_15px_-8px_black]">
                                <h1 class="text-xl font-bold">Kategori Harga Tiket :</h1>
                                <ol class="list-decimal ml-6">
                                    <li>Wisatawan Mancanegara: <b>Rp
                                            {{ number_format($ticket->ticket_price_international, 0, ',', '.') }}</b>
                                    </li>
                                    <li>Wisatawan Dewasa, Umum, dan Wisatawan Nusantara: <b>Rp
                                            {{ number_format($ticket->ticket_price_adult, 0, ',', '.') }}</b></li>
                                    <li>Wisatawan Peneliti, Karyawisata, dan Tamu Daerah: <b>Rp
                                            {{ number_format($ticket->ticket_price_researcher, 0, ',', '.') }}</b></li>
                                    <li>Wisatawan Anak-Anak, Siswa, dan Mahasiswa: <b>Rp
                                            {{ number_format($ticket->ticket_price_child, 0, ',', '.') }}</b></li>
                                </ol>
                            </div>
                        @else
                            <div class="border border-red-600 rounded-xl m-8 p-4 shadow-[10px_10px_15px_-8px_black]">
                                <h1 class="text-xl font-bold text-red-600">{{ $message }}</h1>
                            </div>
                        @endif

                        <div class="border border-red-600 rounded-xl m-8 p-4 shadow-[10px_10px_15px_-8px_black]">
                            <h1 class="text-xl font-bold">Syarat dan Ketentuan :</h1>
                            <ol class="list-decimal ml-6">
                                <li>
                                    <p>Tiket yang sudah dibeli tidak dapat dikembalikan atau diuangkan.
                                    </p>
                                </li>
                                <li>
                                    <p>Harap menunjukkan tiket elektronik yang valid saat masuk ke lokasi wisata.</p>
                                </li>
                                <li>
                                    <p>Tiket hanya berlaku untuk tanggal yang dipilih saat pembelian.</p>
                                </li>
                                <li>
                                    <p>Setiap pengunjung wajib mematuhi peraturan yang berlaku di lokasi wisata.
                                    </p>
                                </li>
                            </ol type="1">
                        </div>
                    </div>

                    <div
                        class="bg-white border border-red-600 m-8 py-4 px-8 shadow-[10px_10px_15px_-8px_black] rounded-2xl">
                        <h1 class="text-xl font-bold mb-2">Pesan Tiketmu Sekarang!</h1>
                        <form action="{{ route('buy_ticket.store', $attraction->id) }}" method="post">
                            @csrf

                            {{-- Tanggal Kunjungan --}}
                            <div class="mb-4">
                                <h2 class="block font-semibold text-sm uppercase">Tanggal Kunjungan</h2>
                                <input type="date" id="visit_date" name="visit_date"
                                    class="border-red-600 mt-2 block w-full rounded-md shadow-sm"
                                    {{ $ticket ? '' : 'disabled' }} required
                                    min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                                    max="{{ \Carbon\Carbon::now()->addDays(3)->format('Y-m-d') }}">
                                @error('visit_date')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <h2 class="font-semibold uppercase text-sm mb-2">Jumlah Tiket</h2>
                                {{-- Klasifikasi Tiket Mancanegara --}}
                                <div class="mb-4">
                                    <h2>Wisatawan Mancanegara</h2>
                                    <div class="flex gap-x-4 mt-2 mb-4">
                                        <input type="number" id="male_international_ticket_quantity"
                                            name="male_international_ticket_quantity" placeholder="Jumlah Laki-laki"
                                            class="block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('male_international_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror

                                        <input type="number" id="female_international_ticket_quantity"
                                            name="female_international_ticket_quantity" placeholder="Jumlah Perempuan"
                                            class="block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('female_international_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <input type="text" id="international_visitor_country"
                                        name="international_visitor_country" placeholder="Asal Negara"
                                        class="my-2 block w-full border-red-600 rounded-md shadow-sm"
                                        {{ $ticket ? '' : 'disabled' }}>
                                    @error('international_visitor_country')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Klasifikasi Tiket Dewasa/Umum/Wisnus --}}
                                <div class="mb-4">
                                    <h2>Wisatawan Dewasa/Umum/Wisnus</h2>

                                    <div class="flex gap-x-4">
                                        <input type="number" id="male_adult_ticket_quantity"
                                            name="male_adult_ticket_quantity" placeholder="Jumlah Laki-laki"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('male_adult_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror

                                        <input type="number" id="female_adult_ticket_quantity"
                                            name="female_adult_ticket_quantity" placeholder="Jumlah Perempuan"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('female_adult_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Klasifikasi Tiket Peneliti/Karyawisata/Tamu Daerah --}}
                                <div class="mb-4">
                                    <h2>Wisatawan Peneliti/Karyawisata/Tamu Daerah</h2>

                                    <div class="flex gap-x-4">
                                        <input type="number" id="male_researcher_ticket_quantity"
                                            name="male_researcher_ticket_quantity" placeholder="Jumlah Laki-laki"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('male_researcher_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror

                                        <input type="number" id="female_researcher_ticket_quantity"
                                            name="female_researcher_ticket_quantity" placeholder="Jumlah Perempuan"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('female_researcher_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Klasifikasi Tiket Anak-Anak/Siswa/Mahasiswa --}}
                                <div class="mb-4">
                                    <h2>Wisatawan Anak-Anak/Siswa/Mahasiswa</h2>

                                    <div class="flex gap-x-4">
                                        <input type="number" id="male_child_ticket_quantity"
                                            name="male_child_ticket_quantity" placeholder="Jumlah Laki-laki"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('male_child_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror

                                        <input type="number" id="female_child_ticket_quantity"
                                            name="female_child_ticket_quantity" placeholder="Jumlah Perempuan"
                                            class="mt-2 block w-full border-red-600 rounded-md shadow-sm"
                                            {{ $ticket ? '' : 'disabled' }}>
                                        @error('female_child_ticket_quantity')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h2 class="block font-semibold uppercase text-sm">Opsi Pembayaran</h2>
                                <select name="payment_option" id="payment_option"
                                    class="my-2 block w-full border-red-600 rounded-md shadow-sm"
                                    {{ $ticket ? '' : 'disabled' }} required>
                                    <option value="bayar_sekarang">Bayar Sekarang (melalui sistem ini)</option>
                                    <option value="bayar_nanti">Bayar Nanti (bayar di objek wisata)</option>
                                </select>
                                @error('payment_option')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <a href="{{ route('tourist_detail.index', $attraction->id) }}"
                                    class="bg-red-600 hover:bg-red-500 text-white py-2 px-4 rounded font-medium">Kembali</a>
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-500 text-white py-2 px-8 rounded font-medium"
                                    {{ $ticket ? '' : 'disabled' }}>Beli</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const maleInternationalInput = document.getElementById('male_international_ticket_quantity');
            const femaleInternationalInput = document.getElementById('female_international_ticket_quantity');
            const countryInput = document.getElementById('international_visitor_country');

            function updateCountryInputRequirement() {
                const maleQuantity = parseInt(maleInternationalInput.value) || 0;
                const femaleQuantity = parseInt(femaleInternationalInput.value) || 0;

                if (maleQuantity > 0 || femaleQuantity > 0) {
                    countryInput.setAttribute('required', 'required');
                } else {
                    countryInput.removeAttribute('required');
                }
            }

            maleInternationalInput.addEventListener('input', updateCountryInputRequirement);
            femaleInternationalInput.addEventListener('input', updateCountryInputRequirement);
        });
    </script>
</x-app-layout>
