<x-admin-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])

            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">

                @include('admin.layouts.navbar')

                <div class="bg-white rounded-lg p-6 shadow" style="margin: 1.5rem">
                    <div class="flex justify-between items-center mb-4">
                        <h1 class="text-xl font-bold">
                            Data Pendapatan
                        </h1>

                        <div class="">
                            <a href="{{ route('admin.revenue.export', ['period' => 'daily']) }}"
                                class="text-white px-6 py-3 rounded font-bold"
                                style="background-color: rgb(51 65 85);">Export ke Excel</a>
                        </div>
                    </div>
                    <div class="flex justify-between items-center px-2 mb-4">
                        <div class="">
                            <select id="sortOrder" class="rounded">
                                <option value="latest">Data Terbaru</option>
                                <option value="oldest">Data Terlama</option>
                            </select>
                        </div>

                        <div class="">
                            <select id="dataPeriodSelect" class="rounded">
                                <option value="daily">Periode Harian</option>
                                <option value="monthly">Periode Bulanan</option>
                                <option value="yearly">Periode Tahunan</option>
                            </select>
                        </div>
                    </div>
                    <table class="w-full bg-white border border-gray-300">
                        <thead>
                            <tr class="bordey-gray-400" style="background-color: rgb(51 65 85); color: white;">
                                <th class="py-2 px-4 border-r">Periode</th>
                                <th class="py-2 px-4 border-r">Jumlah Pendapatan</th>
                                <th class="py-2 px-4 border-r">Retribusi Yayasan</th>
                                <th class="py-2 px-4 border-b">Retribusi Pemerintah Daerah</th>
                            </tr>
                        </thead>
                        <tbody id="revenueDataBody">
                            @php
                                $revenueDataJson = json_encode($revenueData);
                            @endphp
                            <!-- Isi tabel akan diatur oleh JavaScript -->
                        </tbody>
                    </table>
                    <div class="flex justify-between items-center mt-4">
                        <div class="">
                            <label for="itemsPerPage" class="mr-2">Tampilkan:</label>
                            <select id="itemsPerPage" class="rounded">
                                <option value="10">10</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div id="paginationControls">
                            <!-- Kontrol paginasi akan diisi oleh JavaScript -->
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-lg font-bold">Data Hasil Penjualan Tiket</h1>

                        <form action="{{ route('admin.revenue.index') }}" method="GET" id="ticketStatsPeriodForm">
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

            @include('admin.layouts.footer')

        </div>

    </main>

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
                            label: 'Jumlah Pendapatan',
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
                                    text: 'Jumlah Pendapatan (Rp)'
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
            const originalRevenueData = @json($revenueData);
            const dataPeriodSelect = document.getElementById('dataPeriodSelect');
            const itemsPerPageSelect = document.getElementById('itemsPerPage');
            const sortOrderSelect = document.getElementById('sortOrder');
            const revenueDataBody = document.getElementById('revenueDataBody');
            const paginationControls = document.getElementById('paginationControls');

            let currentPage = 1;
            let itemsPerPage = parseInt(itemsPerPageSelect.value);

            function groupRevenueData(data, period) {
                const groupedData = {};
                data.forEach(item => {
                    let periodKey;
                    switch (period) {
                        case 'daily':
                            periodKey = item.period;
                            break;
                        case 'monthly':
                            periodKey = item.period.substring(0, 7); // YYYY-MM
                            break;
                        case 'yearly':
                            periodKey = item.period.substring(0, 4); // YYYY
                            break;
                    }

                    if (!groupedData[periodKey]) {
                        groupedData[periodKey] = {
                            period: periodKey,
                            total_revenue: 0,
                            foundation_revenue: 0,
                            government_revenue: 0
                        };
                    }

                    groupedData[periodKey].total_revenue += parseFloat(item.total_revenue);
                    groupedData[periodKey].foundation_revenue += parseFloat(item.foundation_revenue);
                    groupedData[periodKey].government_revenue += parseFloat(item.government_revenue);
                });

                return Object.values(groupedData);
            }

            function sortRevenueData(data, order) {
                return data.sort((a, b) => {
                    if (order === 'latest') {
                        return new Date(b.period) - new Date(a.period); // Urutkan dari terbaru
                    } else {
                        return new Date(a.period) - new Date(b.period); // Urutkan dari terlama
                    }
                });
            }

            function renderRevenueData(groupedData) {
                revenueDataBody.innerHTML = '';

                if (groupedData.length === 0) {
                    revenueDataBody.innerHTML = `
                <tr class="bg-gray-300">
                    <td colspan="4" class="py-2 px-4 border-b text-center">
                        Tidak ada data pendapatan untuk periode ini.
                    </td>
                </tr>`;
                    return;
                }

                // Urutkan data berdasarkan pilihan urutan
                const sortedData = sortRevenueData(groupedData, sortOrderSelect.value);

                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const paginatedData = sortedData.slice(start, end);

                paginatedData.forEach(row => {
                    const tableRow = `
                <tr class="bg-gray-300">
                    <td class="py-2 px-4 border-b border-r">${row.period}</td>
                    <td class="py-2 px-4 border-b border-r">Rp ${row.total_revenue.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}</td>
                    <td class="py-2 px-4 border-b border-r">Rp ${row.foundation_revenue.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}</td>
                    <td class="py-2 px-4 border-b">Rp ${row.government_revenue.toLocaleString('id-ID', { minimumFractionDigits:0, maximumFractionDigits: 0 })}</td>
                </tr>`;
                    revenueDataBody.innerHTML += tableRow;
                });

                renderPaginationControls(sortedData.length);
            }

            function renderPaginationControls(totalItems) {
                paginationControls.innerHTML = '';

                const totalPages = Math.ceil(totalItems / itemsPerPage);
                for (let i = 1; i <= totalPages; i++) {
                    const pageButton = document.createElement('button');
                    pageButton.textContent = i;
                    pageButton.className = 'mx-1 px-2 py-1 border border-gray-400 rounded';
                    pageButton.onclick = () => {
                        currentPage = i;
                        updateTableData();
                    };
                    paginationControls.appendChild(pageButton);
                }
            }

            function updateTableData() {
                const selectedPeriod = dataPeriodSelect.value;
                const groupedData = groupRevenueData(originalRevenueData, selectedPeriod);
                renderRevenueData(groupedData);
            }

            itemsPerPageSelect.addEventListener('change', function() {
                itemsPerPage = parseInt(this.value);
                currentPage = 1; // Reset ke halaman pertama
                updateTableData();
            });

            sortOrderSelect.addEventListener('change', function() {
                updateTableData(); // Perbarui data saat urutan berubah
            });

            dataPeriodSelect.addEventListener('change', updateTableData);

            // Inisialisasi data tabel pertama kali
            updateTableData();
        });
    </script>
</x-admin-app-layout>
