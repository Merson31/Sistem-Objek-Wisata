<x-admin-app-layout>
    <main>

        <div id="app-layout" class="flex flex-col min-h-screen">

            @include('admin.layouts.sidebar', ['admin' => $admin])

            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">

                @include('admin.layouts.navbar')

                <div class="p-6 bg-white">

                    <h1 class="text-xl font-bold mb-2">Daftar Pesanan Belum Diperiksa</h1>

                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="text-white" style="background-color: rgb(51 65 85);">
                                <th class="border border-gray-200 p-2">ID Pesanan</th>
                                <th class="border border-gray-200 p-2">Tanggal Pembelian</th>
                                <th class="border border-gray-200 p-2">Tanggal Kunjungan</th>
                                <th class="border border-gray-200 p-2">Jumlah Pengunjung</th>
                                <th class="border border-gray-200 p-2">Jumlah Tiket</th>
                                <th class="border border-gray-200 p-2">Total Harga</th>
                                <th class="border border-gray-200 p-2">Opsi Pembayaran</th>
                                <th class="border border-gray-200 p-2">Status Bayar</th>
                                <th class="border border-gray-200 p-2">Bukti Pembayaran</th>
                                <th class="border border-gray-200 p-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($tickets->isEmpty())
                                <tr>
                                    <td colspan="10" class="border border-gray-200 p-2 text-center text-gray-600">
                                        Belum ada pesanan tiket.
                                    </td>
                                </tr>
                            @else
                                @foreach ($tickets as $ticket)
                                    <tr class="bg-gray-300">
                                        <td class="border border-gray-200 p-2 text-center">{{ $ticket->id }}
                                        </td>

                                        <td class="border border-gray-200 p-2">
                                            {{ \Carbon\Carbon::parse($ticket->purchase_date)->setTimezone('Asia/Makassar')->format('d-m-Y H:i:s') }}
                                        </td>
                                        <td class="border border-gray-200 p-2">{{ $ticket->visit_date }}</td>
                                        <td class="border border-gray-200 p-2 text-center">
                                            {{ $ticket->visitor_count }}
                                        </td>
                                        <td class="border border-gray-200 p-2">
                                            <ul class="list-disc ml-3 pl-5">
                                                @if ($ticket->international_ticket_quantity > 0)
                                                    <li>Mancanegara:
                                                        {{ $ticket->international_ticket_quantity }}
                                                    </li>
                                                @endif
                                                @if ($ticket->adult_ticket_quantity > 0)
                                                    <li>Dewasa/Umum/Wisnus:
                                                        {{ $ticket->adult_ticket_quantity }}
                                                    </li>
                                                @endif
                                                @if ($ticket->researcher_ticket_quantity > 0)
                                                    <li>Peneliti/Karyawisata/Tamu Daerah:
                                                        {{ $ticket->researcher_ticket_quantity }}</li>
                                                @endif
                                                @if ($ticket->child_ticket_quantity > 0)
                                                    <li>Anak-anak/Siswa/Mahasiswa:
                                                        {{ $ticket->child_ticket_quantity }}
                                                    </li>
                                                @endif
                                            </ul>
                                        </td>
                                        <td class="border border-gray-200 p-2">
                                            Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                                        <td class="border border-gray-200 p-2">
                                            @switch($ticket->payment_option)
                                                @case('bayar_sekarang')
                                                    <span>Bayar Sekarang</span>
                                                @break

                                                @case('bayar_nanti')
                                                    <span>Bayar Nanti</span>
                                                @break

                                                @default
                                                    <span>{{ $ticket->payment_option }}</span>
                                            @endswitch
                                        </td>
                                        <td class="border border-gray-200 p-2">
                                            @switch($ticket->payment_status)
                                                @case('belum_bayar')
                                                    <span>Belum Bayar</span>
                                                @break

                                                @case('menunggu')
                                                    <span>Menunggu</span>
                                                @break

                                                @case('sukses')
                                                    <span>Sukses</span>
                                                @break

                                                @case('bayar_ditempat')
                                                    <span>Bayar Ditempat</span>
                                                @break

                                                @case('tidak_valid')
                                                    <span>Tidak Valid</span>
                                                @break

                                                @default
                                                    <span>{{ $ticket->payment_status }}</span>
                                            @endswitch
                                        </td>
                                        <td class="border border-gray-200 p-2">
                                            @if ($ticket->payment_receipt)
                                                <a href="#"
                                                    onclick="openImage('{{ asset('storage/' . $ticket->payment_receipt) }}')"
                                                    style="display: inline-block;">
                                                    <img src="{{ asset('storage/' . $ticket->payment_receipt) }}"
                                                        alt="Bukti Pembayaran" class="">
                                                </a>
                                            @else
                                                <span>Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-200 p-2">
                                            <div class="flex flex-col gap-2">
                                                <a href="{{ route('admin.dashboard.confirm', $ticket->id) }}"
                                                    class="bg-green-600 text-white font-semibold p-2 rounded">Konfirmasi</a>
                                                <a href="{{ route('admin.dashboard.unValid', $ticket->id) }}"
                                                    class="bg-red-600 text-white font-semibold py-2 px-5 rounded">Invalid</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="my-4">
                        {{ $tickets->links() }}
                    </div>

                    <h1 class="text-xl font-bold mb-2">Dashboard</h1>

                    <div class="mx-2 mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                            style="background-color: rgb(6 182 212);">
                            <div class="card-body">
                                <div class="flex flex-col justify-around h-full">
                                    <ul class="list-disc text-white" style="padding-left: 15px">
                                        <li class="font-bold">MANCANEGARA:
                                            {{ number_format($ticketStats->international_tickets) }}
                                        </li>
                                        <li class="font-bold">DEWASA/UMUM/WISNUS:
                                            {{ number_format($ticketStats->adult_tickets) }}
                                        </li>
                                        <li class="font-bold">PENELITI/KARYAWISATA/TAMU DAERAH:
                                            {{ number_format($ticketStats->researcher_tickets) }}
                                        </li>
                                        <li class="font-bold">ANAK-ANAK/SISWA/MAHASISWA:
                                            {{ number_format($ticketStats->child_tickets) }}
                                        </li>
                                    </ul>
                                    <h4 class="text-white text-lg">JUMLAH TIKET TERJUAL</h4>
                                </div>

                            </div>
                            <div class="flex justify-between items-center">
                                <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                    style="background-color: rgb(8 145 178);">
                                    <i class="fa-solid fa-ticket fa-4x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                            style="background-color: rgb(34 197 94);">
                            <div class="card-body">
                                <div class="flex flex-col justify-around h-full">
                                    <h2 class="text-white" style="font-size: 2rem; font-weight: 800">
                                        Rp {{ number_format($ticketStats->total_income, 0, ',', '.') }}
                                    </h2>
                                    <h4 class="text-white text-lg">TOTAL PENDAPATAN</h4>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                    style="background-color: rgb(22 163 74);">
                                    <i class="fa-solid fa-dollar-sign fa-4x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                            style="background-color: rgb(234 179 8);">
                            <div class="card-body">
                                <div class="flex flex-col justify-around h-full">
                                    <h2 class="text-white" style="font-size: 1.5rem; font-weight: 800">
                                        Yayasan: Rp
                                        {{ number_format($ticketStats->foundationRevenue, 0, ',', '.') }}
                                    </h2>
                                    <h2 class="text-white" style="font-size: 1.5rem; font-weight: 800">
                                        Pemerintah Daerah: Rp
                                        {{ number_format($ticketStats->governmentRevenue, 0, ',', '.') }}
                                    </h2>
                                    <h4 class="text-white text-lg">HASIL PEMBAGIAN RETRIBUSI</h4>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                    style="background-color: rgb(202 138 4);">
                                    <i class="fa-solid fa-dollar-sign fa-4x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                            style="background-color: rgb(239 68 68);">
                            <div class="card-body">

                                <div class="flex flex-col justify-around h-full">
                                    <h2 class="text-white" style="font-size: 2rem; font-weight: 800">
                                        {{ number_format($ticketStats->total_visitors) }}
                                    </h2>
                                    <h4 class="text-white text-lg">TOTAL PENGUNJUNG</h4>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                    style="background-color: rgb(220 38 38);">
                                    <i class="fa-solid fa-users fa-4x"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            @include('admin.layouts.footer')

        </div>

    </main>
</x-admin-app-layout>
