<x-admin-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('admin.layouts.navbar')

                <div class="bg-white rounded-lg p-4" style="margin: 1.5rem;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-bold mb-4">
                            Data Pemesanan Tiket
                        </h1>

                        <div class="mb-4">
                            <a href="{{ route('admin.electronic_ticket.export') }}"
                                class="text-white py-3 px-4 rounded-lg" style="background-color: rgb(51 65 85);">
                                Export ke Excel
                            </a>
                        </div>
                    </div>

                    <div class="mb-4 flex justify-between">
                        <form id="filterForm" method="GET"
                            action="{{ route('admin.electronic_ticket.order_ticket') }}">
                            <select id="filter" name="filter" class="rounded"
                                style="border: 1px solid rgb(51 65 85);">
                                <option value="latest" {{ $filter === 'latest' ? 'selected' : '' }}>Data Terbaru
                                </option>
                                <option value="oldest" {{ $filter === 'oldest' ? 'selected' : '' }}>Data Terlama
                                </option>
                            </select>
                        </form>

                        <div class="rounded px-2 flex items-center" style="border: 1px solid rgb(51 65 85);">
                            <form id="searchForm" method="GET"
                                action="{{ route('admin.electronic_ticket.order_ticket') }}" class="flex items-center">
                                <i class="fas fa-search mr-2 cursor-pointer"
                                    onclick="document.getElementById('searchForm').submit()"></i>
                                <input type="text" id="search" name="search_id" placeholder="Cari ID Pesanan"
                                    value="{{ $search_id ?? '' }}" style="box-shadow: none; border:none;">
                            </form>
                        </div>
                    </div>

                    @if ($dataNotFound)
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <strong class="font-bold">Perhatian!</strong>
                            <span class="block sm:inline">Data pesanan dengan ID {{ $search_id }} tidak
                                ditemukan.</span>
                        </div>
                    @endif

                    @if (!$dataNotFound)
                        <div class="overflow-x-auto w-full">
                            <!-- Table -->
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
                                            <td colspan="10"
                                                class="border border-gray-200 p-2 text-center text-gray-600">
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
                                                    @if ($ticket->payment_status === 'sukses' || $ticket->payment_status === 'tidak_valid')
                                                        <div class="flex flex-col space-y-2">
                                                            <a href="{{ route('admin.electronic_ticket.unconfirm', $ticket->id) }}"
                                                                class="bg-yellow-500 text-white font-semibold p-2 rounded text-center">
                                                                Batalkan
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="flex flex-col gap-2">
                                                            <a href="{{ route('admin.electronic_ticket.confirm', $ticket->id) }}"
                                                                class="bg-green-600 text-white font-semibold p-2 rounded">Konfirmasi</a>
                                                            <a href="{{ route('admin.electronic_ticket.unValid', $ticket->id) }}"
                                                                class="bg-red-600 text-white font-semibold py-2 px-5 rounded">Invalid</a>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-600">Tidak ada data yang dapat ditampilkan.</p>
                        </div>
                    @endif

                    <!-- Paginasi -->
                    <div class="mt-4 flex justify-between items-center">
                        <form id="dataCountForm" method="GET"
                            action="{{ route('admin.electronic_ticket.order_ticket') }}" class="flex items-center">
                            <input type="hidden" name="filter" value="{{ $filter ?? 'latest' }}">
                            <input type="hidden" name="search_id" value="{{ $search_id ?? '' }}">

                            <label for="data_count" class="mr-2">Tampilkan:</label>
                            <select id="data_count" name="data_count" class="border rounded"
                                onchange="this.form.submit()">
                                <option value="10" {{ ($data_count ?? 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="50" {{ ($data_count ?? 10) == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ ($data_count ?? 10) == 100 ? 'selected' : '' }}>100</option>
                                <option value="all" {{ ($data_count ?? 10) == 'all' ? 'selected' : '' }}>Semua Data
                                </option>
                            </select>
                        </form>

                        @if ($data_count !== 'all')
                            <div>
                                {{ $tickets->appends([
                                        'filter' => $filter,
                                        'search_id' => $search_id,
                                        'data_count' => $data_count,
                                    ])->links() }}
                            </div>
                        @else
                            <div class="text-sm text-gray-600">
                                Menampilkan {{ $tickets->count() }} dari total {{ $tickets->count() }} data
                            </div>
                        @endif
                    </div>

                </div>

            </div>

            @include('admin.layouts.footer')
        </div>

        <div id="imageOverlay"
            style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
            box-sizing: border-box;
        ">
            <div
                style="
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        ">
                <span onclick="closeImage()"
                    style="
                position: absolute;
                top: -20px;
                right: 0;
                color: white;
                font-size: 30px;
                cursor: pointer;
                z-index: 1001;
            ">&times;</span>
                <img id="fullSizeImage" src="" alt="Bukti Pembayaran"
                    style="
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
                cursor: zoom-in;
            ">
            </div>
        </div>

        <!-- end of project -->
    </main>

</x-admin-app-layout>

<script>
    // Auto submit filter
    document.getElementById('filter').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });

    // Submit search on Enter
    document.getElementById('search').addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            document.getElementById('searchForm').submit();
        }
    });

    // Submit search on icon click
    document.querySelector('.fa-search').addEventListener('click', function() {
        document.getElementById('searchForm').submit();
    });
</script>

<script>
    function openImage(src) {
        const overlay = document.getElementById('imageOverlay');
        const fullSizeImage = document.getElementById('fullSizeImage');

        fullSizeImage.src = src;
        overlay.style.display = 'flex';

        // Tambahkan event listener untuk zoom
        fullSizeImage.addEventListener('click', toggleZoom);
    }

    function closeImage() {
        const overlay = document.getElementById('imageOverlay');
        const fullSizeImage = document.getElementById('fullSizeImage');

        overlay.style.display = 'none';
        fullSizeImage.style.transform = 'scale(1)';
        fullSizeImage.removeEventListener('click', toggleZoom);
    }

    function toggleZoom(event) {
        const img = event.target;
        const currentScale = img.style.transform ?
            parseFloat(img.style.transform.replace('scale(', '').replace(')', '')) : 1;

        // Toggle between 1x and 2x zoom
        const newScale = currentScale === 1 ? 2 : 1;
        img.style.transform = `scale(${newScale})`;
        img.style.cursor = newScale === 2 ? 'zoom-out' : 'zoom-in';
    }
</script>
