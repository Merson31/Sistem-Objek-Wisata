<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar')
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')

                @if (session('success'))
                    <div id="successMessage" data-message="{{ session('success') }}" style="display:none;"></div>
                @endif

                <div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
                        <div class="p-6 bg-white rounded-lg shadow">
                            <h2 class="text-xl font-semibold mb-4">Input Retribusi</h2>
                            <form action="{{ route('department.retribution_report.store') }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="tourist_attraction_id"
                                        class="block text-base font-semibold mb-1 text-gray-700">Objek
                                        Wisata</label>
                                    <select name="tourist_attraction_id" id="tourist_attraction_id" required
                                        class="border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 w-full"
                                        style="border: 1px solid rgb(51 65 85);">
                                        <option value="">--Pilih Objek Wisata--</option>
                                        @foreach ($touristAttractions as $attraction)
                                            <option value="{{ $attraction->id }}"
                                                {{ $selectedAttraction && $selectedAttraction->id == $attraction->id ? 'selected' : '' }}>
                                                {{ $attraction->tourist_attraction_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="foundation_retribution"
                                        class="block text-base font-semibold mb-1 text-gray-700">Retribusi
                                        Yayasan</label>
                                    <div class="relative">
                                        <div class="h-full w-10 flex justify-center items-center p-2"
                                            style="position: absolute; background-color: rgb(51 65 85);">
                                            <i class="fa-solid fa-percent text-gray-400"></i>
                                        </div>
                                        <input type="number" name="foundation_retribution" id="foundation_retribution"
                                            step="0.01" min="0" placeholder="Minimal 0 dan Maximal 100 Persen"
                                            required
                                            class="block rounded-md focus:outline-none focus:ring focus:ring-blue-500 w-full"
                                            style="border: 1px solid rgb(51 65 85); padding-left: 2.8rem;">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="government_retribution"
                                        class="block text-base font-semibold mb-1 text-gray-700">Retribusi Pemerintah
                                        Daerah</label>
                                    <div class="relative">
                                        <div class="h-full w-10 flex justify-center items-center p-2"
                                            style="position: absolute; background-color: rgb(51 65 85);">
                                            <i class="fa-solid fa-percent text-gray-400"></i>
                                        </div>
                                        <input type="number" name="government_retribution" id="government_retribution"
                                            step="0.01" min="0" placeholder="Minimal 0 dan Maximal 100 Persen"
                                            required
                                            class="block rounded-md focus:outline-none focus:ring focus:ring-blue-500 w-full"
                                            style="border: 1px solid rgb(51 65 85); padding-left: 2.8rem">
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="text-white rounded-md px-4 py-2"
                                        style="background-color: rgb(51 65 85)">Simpan
                                        Retribusi</button>
                                </div>
                            </form>
                        </div>

                        <div class="p-6 bg-white rounded-lg shadow">
                            <h1 class="text-xl font-semibold mb-4 text-gray-800">Data Retribusi</h1>
                            <table class="min-w-full border border-gray-300">
                                <thead>
                                    <tr style="background-color: rgb(51 65 85); color: white;">
                                        <th class="py-2 px-4 border-b">Nama Objek Wisata</th>
                                        <th class="py-2 px-4 border-b">Retribusi Yayasan</th>
                                        <th class="py-2 px-4 border-b">Retribusi Pemerintah Daerah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($touristAttractions as $attraction)
                                        @php
                                            $electronicTicket = $attraction->electronicTicket;
                                        @endphp
                                        <tr class="bg-gray-200">
                                            <td class="py-2 px-4 border-b">{{ $attraction->tourist_attraction_name }}
                                            </td>
                                            <td class="py-2 px-4 border-b text-center">
                                                {{ (int) ($attraction->electronicTickets->foundation_retribution ?? 0) }}%
                                            </td>
                                            <td class="py-2 px-4 border-b text-center">
                                                {{ (int) ($attraction->electronicTickets->government_retribution ?? 0) }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem; margin-top: 0;">
                        <div class="flex justify-between items-center mb-4">
                            <h1 class="text-xl font-semibold text-gray-800">Data Retribusi per Objek Wisata</h1>
                            <form action="{{ route('department.retribution_report.export') }}" method="GET">
                                <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                                <button type="submit" class="text-white px-4 py-2 rounded"
                                    style="background-color: rgb(51 65 85);">Ekspor ke Excel</button>
                            </form>
                        </div>
                        <form action="{{ route('department.retribution_report.index') }}" method="GET">
                            <input type="hidden" name="data" value="data">
                            <input type="hidden" name="revenue_period" value="{{ $revenuePeriod }}">
                            <input type="hidden" name="retribution_period" value="{{ $retributionPeriod }}">
                            <div class="">
                                <select name="data_period" id="dataPeriod" onchange="this.form.submit()"
                                    class="mb-2 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                    <option value="daily" {{ $dataPeriod === 'daily' ? 'selected' : '' }}>Periode Hari
                                        Ini
                                    </option>
                                    <option value="weekly" {{ $dataPeriod === 'weekly' ? 'selected' : '' }}>Periode
                                        Minggu
                                        Ini
                                    </option>
                                    <option value="monthly" {{ $dataPeriod === 'monthly' ? 'selected' : '' }}>Periode
                                        Bulan
                                        Ini
                                    </option>
                                    <option value="yearly" {{ $dataPeriod === 'yearly' ? 'selected' : '' }}>Periode
                                        Tahun
                                        Ini
                                    </option>
                                </select>
                            </div>
                        </form>
                        <div class="overflow-x-auto">
                            <table class="w-full" style="border-radius: 8px; overflow: hidden;">
                                <thead>
                                    <tr class="bordey-gray-400"
                                        style="background-color: rgb(51 65 85); color: white;">
                                        <th class="py-2 px-4 border-r" rowspan="2">Nama Objek Wisata</th>
                                        <th class="py-2 px-4 border-r" rowspan="2">Jumlah Pendapatan Objek Wisata
                                        </th>
                                        <th class="py-2 px-4 border-b" colspan="2">Pembagian Retribusi</th>
                                    </tr>
                                    <tr style="background-color: rgb(51 65 85); color: white;">
                                        <th class="py-2 px-4 border-r">Yayasan</th>
                                        <th class="py-2 px-4 border-r">Pemerintah Daerah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tableRevenueData as $data)
                                        <tr class="bg-gray-300">
                                            <td class="py-2 px-4 border-b border-r">
                                                {{ $data['tourist_attraction_name'] }}
                                            </td>
                                            <td class="py-2 px-4 border-b border-r text-center">
                                                Rp {{ number_format($data['total_price'], 0, ',', '.') }}
                                            </td>
                                            <td class="py-2 px-4 border-b border-r text-center">
                                                Rp {{ number_format($data['foundation_revenue'], 0, ',', '.') }}
                                            </td>
                                            <td class="py-2 px-4 border-b border-r text-center">
                                                Rp {{ number_format($data['government_revenue'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-gray-400 font-bold">
                                        <td class="py-2 px-4 border-b border-r text-center">Total</td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            Rp {{ number_format($totalAllPrice, 0, ',', '.') }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            Rp {{ number_format($totalFoundationRevenue, 0, ',', '.') }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            Rp {{ number_format($totalGovernmentRevenue, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mx-6 mb-4 overflow-hidden" style="">
                        <div class="p-6 bg-white rounded-lg shadow" style="">
                            <div class="flex justify-between items-center mb-4">
                                <h1 class="text-xl font-semibold text-gray-800">Pendapatan Retribusi</h1>
                                <form action="{{ route('department.retribution_report.index') }}" method="GET">
                                    <input type="hidden" name="chart" value="revenue">
                                    <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                                    <input type="hidden" name="retribution_period"
                                        value="{{ $retributionPeriod }}">
                                    <select name="revenue_period" id="revenuePeriod" onchange="this.form.submit()"
                                        class="rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                        <option value="daily" {{ $revenuePeriod === 'daily' ? 'selected' : '' }}>
                                            Periode
                                            Harian
                                        </option>
                                        <option value="monthly" {{ $revenuePeriod === 'monthly' ? 'selected' : '' }}>
                                            Periode
                                            Bulanan
                                        </option>
                                        <option value="yearly" {{ $revenuePeriod === 'yearly' ? 'selected' : '' }}>
                                            Periode
                                            Tahunan
                                        </option>
                                    </select>
                                </form>
                            </div>
                            <div class="mb-6" style="padding-left: 20px; padding-right: 20px;">
                                <canvas id="revenueChart" style="width: auto; height: 300px"></canvas>
                            </div>
                        </div>
                        <div class="p-6 bg-white rounded-lg shadow" style="">
                            <div class="flex justify-between items-center mb-4">
                                <h1 class="text-xl font-semibold text-gray-800">Pembagian Retribusi</h1>
                                <form action="{{ route('department.retribution_report.index') }}" method="GET">
                                    <input type="hidden" name="chart" value="retribution">
                                    <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                                    <input type="hidden" name="revenue_period" value="{{ $revenuePeriod }}">
                                    <select name="retribution_period" id="retributionPeriod"
                                        onchange="this.form.submit()"
                                        class="rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                        <option value="daily" {{ $retributionPeriod === 'daily' ? 'selected' : '' }}>
                                            Periode
                                            Harian
                                        </option>
                                        <option value="monthly"
                                            {{ $retributionPeriod === 'monthly' ? 'selected' : '' }}>
                                            Periode
                                            Bulanan
                                        </option>
                                        <option value="yearly"
                                            {{ $retributionPeriod === 'yearly' ? 'selected' : '' }}>
                                            Periode
                                            Tahunan
                                        </option>
                                    </select>
                                </form>
                            </div>
                            <div class="mb-6" style="padding-left: 20px; padding-right: 20px;">
                                <canvas id="retributionPie" style="width: auto; height: 300px"></canvas>
                            </div>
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
                            <h2 class="text-2xl font-bold text-gray-800">Berhasil!</h2>
                            <p id="modalSuccessMessage" class="text-center text-gray-600"></p>
                            <button id="closeSuccessModal"
                                class="mt-2 px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-300">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @include('department.layouts.footer')

        </div>
    </main>

    <script>
        const revenueLabels = @json($revenueLabels);
        const revenueData = @json($dataRevenue);

        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Pendapatan Retribusi',
                    data: revenueData,
                    backgroundColor: 'rgba(153, 102, 255, 1)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const retributionData = @json($retributionData);
            const ctxPie = document.getElementById('retributionPie').getContext('2d');
            let retributionPieChart = null;

            function createRetributionPieChart(data) {
                // Hancurkan chart yang ada sebelumnya
                if (retributionPieChart) {
                    retributionPieChart.destroy();
                }

                // Cek apakah data kosong
                if (data.foundation_revenue === 0 && data.government_revenue === 0) {
                    ctxPie.clearRect(0, 0, ctxPie.canvas.width, ctxPie.canvas.height);
                    ctxPie.fillStyle = 'rgba(0, 0, 0, 0.7)';
                    ctxPie.font = '10px Arial';
                    ctxPie.textAlign = 'center';
                    ctxPie.textBaseline = 'middle';
                    ctxPie.fillText('Tidak ada data untuk periode ini',
                        ctxPie.canvas.width / 3,
                        ctxPie.canvas.height / 2);
                    return;
                }

                // Buat chart pie baru
                retributionPieChart = new Chart(ctxPie, {
                    type: 'pie',
                    data: {
                        labels: ['Retribusi Yayasan', 'Retribusi Pemerintah Daerah'],
                        datasets: [{
                            data: [
                                data.foundation_revenue,
                                data.government_revenue
                            ],
                            backgroundColor: [
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(255, 99, 132, 0.7)'
                            ],
                            borderColor: [
                                'rgba(75, 192, 192, 1)',
                                'rgba(255, 99, 132, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let value = context.parsed;
                                        return `Rp ${value.toLocaleString('id-ID')}`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Inisialisasi chart pertama kali
            createRetributionPieChart(retributionData);

            // Event listener untuk perubahan periode
            document.getElementById('retributionPeriod').addEventListener('change', function() {
                // Reload halaman dengan parameter periode baru
                window.location.href =
                    `{{ route('department.retribution_report.index') }}?retribution_period=${this.value}&chart=revenue`;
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

</x-department-app-layout>
