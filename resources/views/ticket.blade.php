<x-app-layout>
    <x-slot name="header">
        <header class="relative h-96 w-full"
            style="background-image: url('{{ asset('storage/' . $ticket_order->touristAttraction->hero_image) }}'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black bg-opacity-15 z-0"></div>
            <div class="flex flex-col items-center justify-center h-full">
                <h2 class="font-black text-2xl md:text-4xl text-white z-10"
                    style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                    Tiket Wisata {{ $ticket_order->touristAttraction->tourist_attraction_name }}
                </h2>
            </div>
        </header>
    </x-slot>

    <div class="py-6">
        <div class="flex justify-center">
            <div class="w-full max-w-2xl px-4">
                <div class="mb-6 flex justify-end">
                    <a href="{{ route('ticket.download', $ticket_order->id) }}"
                        class="bg-blue-500 w-fit text-white px-4 py-2 rounded flex items-center duration-300 ease-in-out transform hover:bg-blue-400 hover:scale-105">
                        <i class="fa-solid fa-download mr-2"></i>Download Tiket</a>
                </div>
                <div class="bg-blue-500 p-3 max-w-4xl shadow-[10px_10px_15px_-5px_gray]">
                    <div class="p-4 rounded-lg" style="background: linear-gradient(to bottom, #f0f4f8, #d9e2ec);">
                        <div class="flex justify-between items-center pr-2 border-b border-gray-500 pb-3">
                            <div class="flex items-center">
                                <x-application-logo class="w-20 md:w-24 h-auto rounded-full"></x-application-logo>
                                <h1 class="font-black text-base md:text-lg">TorutDestination.com</h1>
                            </div>
                            <div>
                                <h2 class="font-black text-base md:text-lg">Kode Tiket: {{ $ticket_order->id }}</h2>
                            </div>
                        </div>

                        <div class="flex justify-between items-center px-2 mt-3">
                            <div class="font-base md:font-bold text-sm md:text-base">
                                <p>Nama Pemesan: {{ $ticket_order->user->name }}</p>
                                <p>Nama Objek Wisata:
                                    {{ $ticket_order->touristAttraction->tourist_attraction_name }}
                                </p>
                                <p>Kategori Tiket: </p>
                                <ul class="list-disc pl-10">
                                    @if ($ticket_order->international_ticket_quantity > 0)
                                        <li>
                                            Mancanegara: {{ $ticket_order->international_ticket_quantity }} Orang
                                        </li>
                                    @endif
                                    @if ($ticket_order->adult_ticket_quantity > 0)
                                        <li>Dewasa/Umum/Wisnus: {{ $ticket_order->adult_ticket_quantity }} Orang</li>
                                    @endif
                                    @if ($ticket_order->researcher_ticket_quantity > 0)
                                        <li>Peneliti/Karyawisata/Tamu Daerah:
                                            {{ $ticket_order->researcher_ticket_quantity }} Orang</li>
                                    @endif
                                    @if ($ticket_order->child_ticket_quantity > 0)
                                        <li>Anak-Anak/Siswa/Mahasiswa: {{ $ticket_order->child_ticket_quantity }} Orang
                                        </li>
                                    @endif
                                </ul>
                                <p>Tanggal Kunjungan: {{ $ticket_order->visit_date }}</p>
                            </div>

                            <div>
                                @if (isset($qrCode))
                                    {!! $qrCode !!}
                                @else
                                    <p>QR Code tidak tersedia</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center text-[0.82rem] font-light text-red-600">
                            <i class="fa-solid fa-warning mx-3"></i>
                            <p>tunjukkan tiket ini saat masuk ke lokasi wisata. Tiket berlaku hanya pada tanggal
                                yang
                                tertera.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
