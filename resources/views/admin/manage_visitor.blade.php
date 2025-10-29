<x-admin-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])

            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">

                @include('admin.layouts.navbar')

                <div class="bg-white rounded-lg p-6 shadow" style="margin: 1.5rem;">
                    <div class="flex justify-between items-center mb-4">
                        <h1 class="text-xl font-bold">
                            Data Pengunjung
                        </h1>

                        <div class="">
                            <a href="{{ route('admin.visitor.export', ['period' => 'daily']) }}"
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
                    <div class="overflow-x-auto">
                        <table class="w-full bg-white border border-gray-300">
                            <thead>
                                <tr class="bordey-gray-400" style="background-color: rgb(51 65 85); color: white;">
                                    <th class="py-2 px-4 border-r" rowspan="4">Periode</th>
                                    <th class="py-2 px-4 border-r" rowspan="4">Jumlah Pengunjung</th>
                                    <th class="py-2 px-4 border-b" colspan="8">Kategori Pengunjung</th>
                                </tr>
                                <tr style="background-color: rgb(51 65 85); color: white;">
                                    <th class="py-2 px-4 border-r border-b" colspan="2">Mancanegara</th>
                                    <th class="py-2 px-4 border-r border-b" colspan="2">Dewasa/Umum/Wisnus</th>
                                    <th class="py-2 px-4 border-r border-b" colspan="2">Peneliti/Karyawisata/Tamu
                                        Daerah</th>
                                    <th class="py-2 px-4 border-b" colspan="2">Anak-Anak/Siswa/Mahasiswa</th>
                                </tr>
                                <tr style="background-color: rgb(51 65 85); color: white;">
                                    <th class="py-2 px-4 border-r">Lk</th>
                                    <th class="py-2 px-4 border-r">Pr</th>
                                    <th class="py-2 px-4 border-r">Lk</th>
                                    <th class="py-2 px-4 border-r">Pr</th>
                                    <th class="py-2 px-4 border-r">Lk</th>
                                    <th class="py-2 px-4 border-r">Pr</th>
                                    <th class="py-2 px-4 border-r">Lk</th>
                                    <th class="py-2 px-4 border-r">Pr</th>
                                </tr>
                            </thead>
                            <tbody id="visitorDataBody">
                                @php
                                    $visitorDataJson = json_encode($visitorData);
                                @endphp
                                <!-- Isi tabel akan diatur oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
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

                <div class="bg-white rounded-lg p-6 shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-bold mb-4">
                            Statistik Pengunjung
                        </h1>

                        <div class="mb-4">
                            <select id="periodSelect" class="rounded">
                                <option value="daily">Periode Harian</option>
                                <option value="monthly">Periode Bulanan</option>
                                <option value="yearly">Periode Tahunan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <canvas id="visitorStatsChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-bold mb-4">
                            Statistik Asal Negara Wisatawan Mancanegara
                        </h1>

                        <div class="mb-4">
                            <select id="periodSelectCountry" class="rounded">
                                <option value="daily">Periode Harian</option>
                                <option value="monthly">Periode Bulanan</option>
                                <option value="yearly">Periode Tahunan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <canvas id="visitorCountryChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            @include('admin.layouts.footer')

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitorStatsChart').getContext('2d');
            const periodSelect = document.getElementById('periodSelect');

            let visitorStats = @json($formattedStats);
            let chartInstance = null;

            function createChart(period) {
                let data, labels;

                // Pilih data berdasarkan periode
                switch (period) {
                    case 'daily':
                        data = visitorStats.daily.counts;
                        labels = visitorStats.daily.dates;
                        break;
                    case 'monthly':
                        data = visitorStats.monthly.counts;
                        labels = visitorStats.monthly.dates;
                        break;
                    case 'yearly':
                        data = visitorStats.yearly.counts;
                        labels = visitorStats.yearly.dates;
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
                            label: 'Jumlah Pengunjung',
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
                                    text: 'Jumlah Pengunjung'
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
            updateChart(periodSelect.value);

            // Event listener untuk perubahan periode
            periodSelect.addEventListener('change', function() {
                updateChart(this.value);
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const originalVisitorData = @json($visitorData);
            const dataPeriodSelect = document.getElementById('dataPeriodSelect');
            const itemsPerPageSelect = document.getElementById('itemsPerPage');
            const sortOrderSelect = document.getElementById('sortOrder');
            const visitorDataBody = document.getElementById('visitorDataBody');
            const paginationControls = document.getElementById('paginationControls');

            let currentPage = 1;
            let itemsPerPage = parseInt(itemsPerPageSelect.value);

            function groupVisitorData(data, period) {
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
                            total_visitors: 0,
                            male_international_visitors: 0,
                            female_international_visitors: 0,
                            male_adult_visitors: 0,
                            female_adult_visitors: 0,
                            male_researcher_visitors: 0,
                            female_researcher_visitors: 0,
                            male_child_visitors: 0,
                            female_child_visitors: 0,
                        };
                    }

                    groupedData[periodKey].total_visitors += parseInt(item.total_visitors);
                    groupedData[periodKey].male_international_visitors += parseInt(item
                        .male_international_visitors);
                    groupedData[periodKey].female_international_visitors += parseInt(item
                        .female_international_visitors);
                    groupedData[periodKey].male_adult_visitors += parseInt(item.male_adult_visitors);
                    groupedData[periodKey].female_adult_visitors += parseInt(item.female_adult_visitors);
                    groupedData[periodKey].male_researcher_visitors += parseInt(item
                        .male_researcher_visitors);
                    groupedData[periodKey].female_researcher_visitors += parseInt(item
                        .female_researcher_visitors);
                    groupedData[periodKey].male_child_visitors += parseInt(item.male_child_visitors);
                    groupedData[periodKey].female_child_visitors += parseInt(item.female_child_visitors);
                });

                return Object.values(groupedData);
            }

            function sortVisitorData(data, order) {
                return data.sort((a, b) => {
                    if (order === 'latest') {
                        return new Date(b.period) - new Date(a.period); // Urutkan dari terbaru
                    } else {
                        return new Date(a.period) - new Date(b.period); // Urutkan dari terlama
                    }
                });
            }

            function renderVisitorData(groupedData) {
                visitorDataBody.innerHTML = '';

                if (groupedData.length === 0) {
                    visitorDataBody.innerHTML = `
                <tr class="bg-gray-300">
                    <td colspan="10" class="py-2 px-4 border-b text-center">
                        Tidak ada data pengunjung untuk periode ini.
                    </td>
                </tr>`;
                    return;
                }

                // Urutkan data berdasarkan pilihan urutan
                const sortedData = sortVisitorData(groupedData, sortOrderSelect.value);

                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const paginatedData = sortedData.slice(start, end);

                paginatedData.forEach(row => {
                    const tableRow = `
                <tr class="bg-gray-300">
                    <td class="py-2 px-4 border-b border-r">${row.period}</td>
                    <td class="py-2 px-4 border-b border-r">${row.total_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.male_international_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.female_international_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.male_adult_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.female_adult_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.male_researcher_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.female_researcher_visitors}</td>
                    <td class="py-2 px-4 border-b border-r">${row.male_child_visitors}</td>
                    <td class="py-2 px-4 border-b">${row.female_child_visitors}</td>
                </tr>`;
                    visitorDataBody.innerHTML += tableRow;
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
                const groupedData = groupVisitorData(originalVisitorData, selectedPeriod);
                renderVisitorData(groupedData);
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitorCountryChart').getContext('2d');
            let visitorStatsByCountry = @json($visitorStatsByCountry);

            const labels = visitorStatsByCountry.map(item => item.international_visitor_country);
            const data = visitorStatsByCountry.map(item => item.total_visitors);

            let chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Pengunjung',
                        data: data,
                        backgroundColor: 'rgba(75, 192, 192, 0.7)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Jumlah Pengunjung'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Negara'
                            },
                            grid: {
                                display: false // Menonaktifkan garis horizontal
                            }
                        }
                    }
                }
            });

            const periodSelectCountry = document.getElementById('periodSelectCountry');
            periodSelectCountry.addEventListener('change', function() {
                const selectedPeriod = this.value;
                fetch(`/admin/manage-visitor/stats-by-country?period=${selectedPeriod}`)
                    .then(response => response.json())
                    .then(data => {
                        const labels = data.map(item => item.international_visitor_country);
                        const dataCounts = data.map(item => item.total_visitors);
                        chartInstance.data.labels = labels;
                        chartInstance.data.datasets[0].data = dataCounts;
                        chartInstance.update();
                    })
                    .catch(error => console.error('Error fetching data:', error));
            });
        });

        const periodSelectCountry = document.getElementById('periodSelectCountry');
        periodSelectCountry.addEventListener('change', function() {
            const selectedPeriod = this.value;
            // Panggil AJAX untuk mendapatkan data berdasarkan periode yang dipilih
            fetch(`/manage-visitor/stats-by-country?period=${selectedPeriod}`)
                .then(response => response.json())
                .then(data => {
                    // Update chart dengan data baru
                    const labels = data.map(item => item.international_visitor_country);
                    const dataCounts = data.map(item => item.total_visitors);
                    chartInstance.data.labels = labels;
                    chartInstance.data.datasets[0].data = dataCounts;
                    chartInstance.update();
                });
        });
    </script>
</x-admin-app-layout>
