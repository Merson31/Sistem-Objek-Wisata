<x-admin-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('admin.layouts.navbar')

                @if (session('success'))
                    <div id="successMessage" data-message="{{ session('success') }}" style="display:none;"></div>
                @endif

                <div class="bg-white rounded-lg p-6" style="margin: 1.5rem;">
                    <h1 class="text-xl font-bold mb-4">Kelola Tiket Elektronik</h1>

                    <form action="{{ route('admin.electronic_ticket.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6">
                            <div class="mb-4">
                                <label for="ticket_price_international"
                                    class="block text-base font-semibold text-gray-700">Harga
                                    Tiket Mancanegara (Rp)</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <span class="text-gray-400 text-lg">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_international"
                                        name="ticket_price_international"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_international }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('ticket_price_international')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_adult"
                                    class="block text-base font-semibold text-gray-700">Harga
                                    Tiket Dewasa/Umum/Wisnus (Rp)</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <span class="text-gray-400 text-lg">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_adult"
                                        name="ticket_price_adult"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_adult }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('ticket_price_adult')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_researcher"
                                    class="block text-base font-semibold text-gray-700">Harga
                                    Tiket Peneliti/Karyawisata/Tamu Daerah (Rp)</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <span class="text-gray-400 text-lg">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_researcher"
                                        name="ticket_price_researcher"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_researcher }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('ticket_price_researcher')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="ticket_price_child"
                                    class="block text-base font-semibold text-gray-700">Harga
                                    Tiket Anak-Anak/Siswa/Mahasiswa (Rp)</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <span class="text-gray-400 text-lg">Rp</span>
                                    </div>
                                    <input type="number" step="0.01" id="ticket_price_child"
                                        name="ticket_price_child"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $ticket_price_child }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('ticket_price_child')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                            <div class="">
                                <label for="payment_method" class="block text-base font-semibod text-gray-700">Metode
                                    Pembayaran</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-building-columns text-gray-400"></i>
                                    </div>
                                    <input type="text" id="payment_method" name="payment_method"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $payment_method }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('payment_method')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="">
                                <label for="account_holder_name"
                                    class="block text-base font-semibold text-gray-700">Nama
                                    Pemegang Rekening</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-user-large text-gray-400"></i>
                                    </div>
                                    <input type="text" id="account_holder_name" name="account_holder_name"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $account_holder_name }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('account_holder_name')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="">
                                <label for="account_number" class="block text-base font-semibold text-gray-700">Nomor
                                    Rekening</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-credit-card text-gray-400"></i>
                                    </div>
                                    <input type="text" id="account_number" name="account_number"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $account_number }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                                </div>
                                @error('account_number')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            @if ($isSubmitted)
                                <a href="{{ route('admin.electronic_ticket.edit', ['id' => $electronic_ticket->id]) }}"
                                    class="bg-green-600 text-white px-8 py-2 rounded-md hover:bg-green-700"
                                    style="font-weight: 600; box-shadow: 2px 2px 8px -3px rgb(68, 67, 67), -2px 2px 8px -3px rgb(68, 67, 67);">Edit</a>
                            @else
                                <button type="submit"
                                    class="bg-blue-600 text-white px-8 py-2 rounded-md hover:bg-blue-700"
                                    style="font-weight: 600; box-shadow: 2px 2px 8px -3px rgb(68, 67, 67), -2px 2px 8px -3px rgb(68, 67, 67);">Submit</button>
                            @endif
                        </div>

                    </form>
                </div>

                <!-- Retribusi Penjualan Tiket -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mx-6">
                    <div class="bg-white rounded-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h1 class="text-lg font-bold">Retribusi Penjualan Tiket</h1>

                            <form action="{{ route('admin.electronic_ticket.index') }}" method="GET"
                                id="retribusiPeriodForm">
                                <select name="retribusi_period" id="retribusiPeriodSelect" class="rounded-md"
                                    onchange="document.getElementById('retribusiPeriodForm').submit()">
                                    <option value="daily"
                                        {{ request('retribusi_period') == 'daily' ? 'selected' : '' }}>
                                        Periode Harian</option>
                                    <option value="monthly"
                                        {{ request('retribusi_period') == 'monthly' ? 'selected' : '' }}>Periode
                                        Bulanan
                                    </option>
                                    <option value="yearly"
                                        {{ request('retribusi_period') == 'yearly' ? 'selected' : '' }}>Periode Tahunan
                                    </option>
                                </select>
                            </form>
                        </div>
                        <div class="mt-4 flex justify-center">
                            <canvas id="retribusiChart" style="max-width: 300px; max-height: 300px;"></canvas>
                        </div>
                        <div class="text-gray-600 mt-4 flex justify-center">
                            @if ($periodInfo)
                                @switch($periodInfo['period'])
                                    @case('daily')
                                        Tanggal: {{ \Carbon\Carbon::parse($periodInfo['start_date'])->format('d F Y') }}
                                    @break

                                    @case('monthly')
                                        Bulan: {{ \Carbon\Carbon::parse($periodInfo['start_date'])->format('F Y') }}
                                    @break

                                    @case('yearly')
                                        Tahun: {{ \Carbon\Carbon::parse($periodInfo['start_date'])->format('Y') }}
                                    @break
                                @endswitch
                            @endif
                        </div>
                    </div>

                    <!-- Data Hasil Penjualan Tiket -->
                    <div class="bg-white rounded-lg p-6">
                        <div class="flex justify-between items-center">
                            <h1 class="text-lg font-bold">Data Hasil Penjualan Tiket</h1>

                            <form action="{{ route('admin.electronic_ticket.index') }}" method="GET"
                                id="ticketStatsPeriodForm">
                                <select name="ticket_stats_period" id="ticketStatsPeriodSelect" class="rounded-md"
                                    onchange="document.getElementById('ticketStatsPeriodForm').submit()">
                                    <option value="daily"
                                        {{ request('ticket_stats_period') == 'daily' ? 'selected' : '' }}>Periode
                                        Harian
                                    </option>
                                    <option value="monthly"
                                        {{ request('ticket_stats_period') == 'monthly' ? 'selected' : '' }}>Periode
                                        Bulanan
                                    </option>
                                    <option value="yearly"
                                        {{ request('ticket_stats_period') == 'yearly' ? 'selected' : '' }}>Periode
                                        Tahunan
                                    </option>
                                </select>
                            </form>
                        </div>
                        <div class="mt-4">
                            <canvas id="ticketStatsChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div id="successModal"
                    style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; align-items: center; justify-content: center; background-color: rgba(0,0,0,0.5); z-index: 9999;"
                    class="fixed inset-0 bg-black bg-opacity-50 z-50">
                    <div style="max-width: 24rem; width: 100%; margin: 0 auto; position: relative; transform: translate(0, 0);"
                        class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 transform transition-all duration-300 ease-in-out scale-95 opacity-0">
                        <div class="flex flex-col items-center space-y-4">
                            <div class="bg-green-100 text-green-600 rounded-full p-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">Sukses!</h2>
                            <p id="modalSuccessMessage" class="text-center text-gray-600"></p>
                            <button id="closeSuccessModal"
                                class="mt-2 px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-300">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            @include('admin.layouts.footer')

        </div>

        <!-- end of project -->
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('retribusiChart').getContext('2d');
            const retribusiPeriodSelect = document.getElementById('retribusiPeriodSelect');

            console.log('Data Pemda:', {{ $retribusiPemda }});
            console.log('Data Yayasan:', {{ $retribusiYayasan }});
            // Data untuk diagram pie
            const dataPemda = {{ $retribusiPemda }};
            const dataYayasan = {{ $retribusiYayasan }};
            console.log('Parsed Data Pemda:', dataPemda);
            console.log('Parsed Data Yayasan:', dataYayasan);

            // Cek apakah total data kosong
            if (dataPemda === 0 && dataYayasan === 0) {
                // Jika data kosong, tampilkan teks "Tidak ada data untuk periode ini"
                ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
                ctx.fillStyle = 'rgba(0, 0, 0, 0.7)';
                ctx.font = '16px Arial';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText('Tidak ada data untuk periode ini', ctx.canvas.width / 2, ctx.canvas.height / 2);
            } else {
                // Data untuk chart
                const data = {
                    labels: ['Pemerintah Daerah', 'Yayasan'],
                    datasets: [{
                        label: 'Hasil Pembagian Retribusi',
                        data: [dataPemda, dataYayasan],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)', // Warna untuk Pemerintah Daerah
                            'rgba(255, 99, 132, 0.7)' // Warna untuk Yayasan
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                };

                // Konfigurasi chart
                const config = {
                    type: 'pie',
                    data: data,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw;
                                        const formattedValue = new Intl.NumberFormat('id-ID', {
                                            style: 'currency',
                                            currency: 'IDR',
                                        }).format(value);
                                        return `${label}: ${formattedValue}`;
                                    }
                                }
                            }
                        }
                    }
                };

                // Render chart
                new Chart(ctx, config);
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('ticketStatsChart').getContext('2d');
            const ticketStatsPeriodSelect = document.getElementById('ticketStatsPeriodSelect');

            let ticketStats = @json($formattedStats);
            let chartInstance = null;

            function createTicketStatsChart(period) {
                let data, labels;

                // Pilih data berdasarkan periode
                switch (period) {
                    case 'daily':
                        data = ticketStats.daily.counts;
                        labels = ticketStats.daily.dates;
                        break;
                    case 'monthly':
                        data = ticketStats.monthly.counts;
                        labels = ticketStats.monthly.dates;
                        break;
                    case 'yearly':
                        data = ticketStats.yearly.counts;
                        labels = ticketStats.yearly.dates;
                        break;
                    default:
                        data = [];
                        labels = [];
                }

                // Cek apakah data kosong
                if (data.length === 0) {
                    // Hancurkan chart jika ada
                    if (chartInstance) {
                        chartInstance.destroy();
                        chartInstance = null;
                    }

                    // Tampilkan pesan data kosong
                    ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
                    ctx.fillStyle = 'rgba(0, 0, 0, 0.7)';
                    ctx.font = '16px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('Data belum ada untuk periode ini', ctx.canvas.width / 2, ctx.canvas.height / 2);

                    return;
                }

                // Konfigurasi chart dengan animasi halus
                const chartConfig = {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Penjualan',
                            data: data,
                            backgroundColor: 'rgba(75, 192, 192, 0.7)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 800, // Durasi animasi
                            easing: 'easeInOutQuart'
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Periode'
                                },
                                grid: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Jumlah Penjualan'
                                },
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        }
                    }
                };

                // Hancurkan chart yang ada sebelumnya
                if (chartInstance) {
                    chartInstance.destroy();
                }

                // Buat chart baru
                chartInstance = new Chart(ctx, chartConfig);
            }

            // Fungsi untuk memperbarui chart
            function updateChart(period) {
                createChart(period);
            }

            // Inisialisasi chart pertama kali
            createTicketStatsChart(ticketStatsPeriodSelect.value);

            // Event listener untuk perubahan periode
            ticketStatsPeriodSelect.addEventListener('change', function() {
                createTicketStatsChart(this.value);
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menampilkan modal
            function showSuccessModal(message) {
                const modal = document.getElementById('successModal');
                const modalContent = modal.querySelector('div');
                const modalMessage = document.getElementById('modalSuccessMessage');

                // Set pesan
                modalMessage.textContent = message;

                // Tampilkan modal
                modal.style.display = 'flex';

                // Animasi masuk
                setTimeout(() => {
                    modalContent.style.transform = 'scale(1)';
                    modalContent.style.opacity = '1';
                }, 50);
            }

            function closeSuccessModal() {
                const modal = document.getElementById('successModal');
                const modalContent = modal.querySelector('div');

                // Animasi keluar
                modalContent.style.transform = 'scale(0.95)';
                modalContent.style.opacity = '0';

                // Sembunyikan modal setelah animasi
                setTimeout(() => {
                    modal.style.display = 'none';
                }, 300);
            }

            // Event listener untuk tombol close
            document.getElementById('closeSuccessModal').addEventListener('click', closeSuccessModal);

            // Handler untuk menutup modal saat klik di luar modal
            document.getElementById('successModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeSuccessModal();
                }
            });

            // Cek apakah ada pesan sukses
            const successMessageElement = document.getElementById('successMessage');
            if (successMessageElement) {
                const message = successMessageElement.dataset.message;
                if (message) {
                    showSuccessModal(message);
                }
            }
        });
    </script>

</x-admin-app-layout>
