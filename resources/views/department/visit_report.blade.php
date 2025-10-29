<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar')
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem;">
                    <div class="flex justify-between items-center mb-4">
                        <h1 class="text-xl font-semibold text-gray-800">Data Pengunjung per Objek Wisata</h1>
                        <form action="{{ route('department.visit_report.export') }}" method="GET">
                            <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                            <button type="submit" class="text-white px-4 py-2 rounded"
                                style="background-color: rgb(51 65 85);">Ekspor ke
                                Excel</button>
                        </form>
                    </div>
                    <form action="{{ route('department.visit_report.index') }}" method="GET">
                        <input type="hidden" name="data" value="data">
                        <input type="hidden" name="visitor_period" value="{{ $visitorPeriod }}">
                        <input type="hidden" name="category_period" value="{{ $categoryPeriod }}">
                        <input type="hidden" name="country_period" value="{{ $countryPeriod }}">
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
                                <tr class="bordey-gray-400" style="background-color: rgb(51 65 85); color: white;">
                                    <th class="py-2 px-4 border-r" rowspan="3">Nama Objek Wisata</th>
                                    <th class="py-2 px-4 border-r" rowspan="3">Jumlah Pengunjung</th>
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
                                    <th class="py-2 px-4">Pr</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tableVisitorData as $data)
                                    <tr class="bg-gray-300">
                                        <td class="py-2 px-4 border-b border-r">{{ $data['tourist_attraction_name'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['visitor_count'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['male_international_ticket_quantity'] }}</td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['female_international_ticket_quantity'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['male_adult_ticket_quantity'] }}</td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['female_adult_ticket_quantity'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['male_researcher_ticket_quantity'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['female_researcher_ticket_quantity'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b border-r text-center">
                                            {{ $data['male_child_ticket_quantity'] }}
                                        </td>
                                        <td class="py-2 px-4 border-b text-center">
                                            {{ $data['female_child_ticket_quantity'] }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-400 font-bold">
                                    <td class="py-2 px-4 border-b border-r text-center">Total</td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalVisitorCount }}</td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalMaleInternational }}
                                    </td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalFemaleInternational }}
                                    </td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalMaleAdult }}</td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalFemaleAdult }}</td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalMaleResearcher }}</td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalFemaleResearcher }}
                                    </td>
                                    <td class="py-2 px-4 border-b border-r text-center">{{ $totalMaleChild }}</td>
                                    <td class="py-2 px-4 border-b text-center">{{ $totalFemaleChild }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div>
                        <div class="flex justify-between items-center">
                            <h1 class="text-xl font-semibold mb-4 text-gray-800">Statistik Pengunjung</h1>
                            <form action="{{ route('department.visit_report.index') }}" method="GET">
                                <input type="hidden" name="chart" value="visitor">
                                <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                                <input type="hidden" name="category_period" value="{{ $categoryPeriod }}">
                                <input type="hidden" name="country_period" value="{{ $countryPeriod }}">
                                <select name="visitor_period" id="visitorPeriod" onchange="this.form.submit()"
                                    class=" border border-gray-300 rounded-md focus:outline:none focus:ring focus:ring-blue-500">
                                    <option value="daily" {{ $visitorPeriod === 'daily' ? 'selected' : '' }}>Periode
                                        Harian
                                    </option>
                                    <option value="monthly" {{ $visitorPeriod === 'monthly' ? 'selected' : '' }}>
                                        Periode
                                        Bulanan
                                    </option>
                                    <option value="yearly" {{ $visitorPeriod === 'yearly' ? 'selected' : '' }}>Periode
                                        Tahunan
                                    </option>
                                </select>
                            </form>
                        </div>
                        <div style="padding-left: 20px; padding-right: 20px;">
                            <canvas id="visitorChart" style="width: auto; height: 300px"></canvas>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-semibold mb-4 text-gray-800">Statistik Kategori Pengunjung</h1>
                        <form action="{{ route('department.visit_report.index') }}" method="GET">
                            <input type="hidden" name="chart" value="category">
                            <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                            <input type="hidden" name="visitor_period" value="{{ $visitorPeriod }}">
                            <input type="hidden" name="country_period" value="{{ $countryPeriod }}">
                            <select name="category_period" id="categoryPeriod" onchange="this.form.submit()"
                                class="border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                <option value="daily" {{ $categoryPeriod === 'daily' ? 'selected' : '' }}>Periode
                                    Harian
                                </option>
                                <option value="monthly" {{ $categoryPeriod === 'monthly' ? 'selected' : '' }}>
                                    Periode
                                    Bulanan
                                </option>
                                <option value="yearly" {{ $categoryPeriod === 'yearly' ? 'selected' : '' }}>Periode
                                    Tahunan
                                </option>
                            </select>
                        </form>
                    </div>
                    <div class="mb-6" style="padding-left: 20px; padding-right: 20px;">
                        <canvas id="categoryChart" style="width: auto; height: 300px"></canvas>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-semibold mb-4 text-gray-800">Statistik Pengunjung Berdasarkan Negara
                        </h1>
                        <form action="{{ route('department.visit_report.index') }}" method="GET">
                            <input type="hidden" name="chart" value="country">
                            <input type="hidden" name="data_period" value="{{ $dataPeriod }}">
                            <input type="hidden" name="visitor_period" value="{{ $visitorPeriod }}">
                            <input type="hidden" name="category_period" value="{{ $categoryPeriod }}">
                            <select name="country_period" id="countryPeriod" onchange="this.form.submit()"
                                class="border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                <option value="daily" {{ $countryPeriod === 'daily' ? 'selected' : '' }}>Periode
                                    Harian</option>
                                <option value="monthly" {{ $countryPeriod === 'monthly' ? 'selected' : '' }}>Periode
                                    Bulanan</option>
                                <option value="yearly" {{ $countryPeriod === 'yearly' ? 'selected' : '' }}>Periode
                                    Tahunan</option>
                            </select>
                        </form>
                    </div>
                    <div style="padding-left: 20px; padding-right: 20px;">
                        <canvas id="countryVisitorChart" style="width: auto; height: 300px"></canvas>
                    </div>
                </div>
            </div>

        </div>

        @include('department.layouts.footer')

        </div>
    </main>

    <script>
        const visitorLabels = @json($visitorLabels);
        const categoryLabels = @json($categoryLabels);
        const visitorData = @json($dataVisitor);

        const ctxVisitor = document.getElementById('visitorChart').getContext('2d');
        const visitorChart = new Chart(ctxVisitor, {
            type: 'bar',
            data: {
                labels: visitorLabels,
                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: visitorData,
                    backgroundColor: 'rgba(75, 192, 192, 1)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctxCategory = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(ctxCategory, {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                        label: 'Wisatawan Mancanegara',
                        data: @json($dataCategories['international']),
                        backgroundColor: 'rgba(255, 99, 132, 1)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1,
                    },
                    {
                        label: 'Wisatawan Dewasa',
                        data: @json($dataCategories['adult']),
                        backgroundColor: 'rgba(54, 162, 235, 1)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                    },
                    {
                        label: 'Wisatawan Peneliti',
                        data: @json($dataCategories['researcher']),
                        backgroundColor: 'rgba(255, 206, 86, 1)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1,
                    },
                    {
                        label: 'Wisatawan Anak-Anak',
                        data: @json($dataCategories['child']),
                        backgroundColor: 'rgba(75, 192, 192, 1)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1,
                    }
                ]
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
        const countryLabels = @json($countryLabels);
        const countryData = @json($countryData);

        const ctxCountry = document.getElementById('countryVisitorChart').getContext('2d');
        const countryVisitorChart = new Chart(ctxCountry, {
            type: 'bar',
            data: {
                labels: countryLabels,
                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: countryData,
                    backgroundColor: 'rgba(75, 192, 192, 1)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y', // Mengubah sumbu x menjadi horizontal
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Jumlah Pengunjung'
                        },
                        beginAtZero: true
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Negara'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</x-department-app-layout>
