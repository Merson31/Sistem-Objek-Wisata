<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar')

            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')

                <div class="p-6">
                    <h1 class="text-xl">Dashboard</h1>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="col-span-1 md:col-span-2 mt-2 lg:mb-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div class="relative card shadow w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                                    style="background-color: rgb(6 182 212);">
                                    <div class="card-body">
                                        <div class="flex items-center">
                                            <div class="flex flex-col justify-around h-full">
                                                <h2 class="text-white" style="font-size: 2.5rem; font-weight: 800">
                                                    {{ $attractions->tourist_count }}
                                                </h2>
                                                <h4 class="text-white text-lg">TOTAL OBJEK WISATA TERDAFTAR</h4>
                                            </div>
                                            <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                                style="background-color: rgb(8 145 178);">
                                                <i class="fa-solid fa-location-dot fa-4x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                                    style="background-color: rgb(34 197 94);">
                                    <div class="card-body">
                                        <div class="flex flex-col justify-around h-full">
                                            <h2 class="text-white" style="font-size: 2.5rem; font-weight: 800">
                                                {{ $totalVisitors }}</h2>
                                            <h4 class="text-white text-lg">TOTAL PENGUNJUNG</h4>
                                        </div>

                                        <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                            style="background-color: rgb(22 163 74);">
                                            <i class="fa-solid fa-users fa-4x"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="relative card shadow-lg w-full rounded-lg overflow-hidden transition-transform transform hover:scale-105"
                                    style="background-color: rgb(234 179 8);">
                                    <div class="card-body">
                                        <div class="flex flex-col justify-around h-full">
                                            <h2 class="text-white" style="font-size: 2rem; font-weight: 800">Rp
                                                {{ number_format($totalIncome, 0, ',', '.') }}</h2>
                                            <h4 class="text-white text-lg" style="margin-right: 15px;">TOTAL PENDAPATAN
                                                RETRIBUSI</h4>
                                        </div>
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
                                            <ul class="list-disc text-white"
                                                style="padding-left: 15px; margin-right: 68px;">
                                                <li>MANCANEGARA: <b>{{ $totalTicketsInternational }}</b></li>
                                                <li>DEWASA/UMUM/WISNUS: <b>{{ $totalTicketsAdult }}</b></li>
                                                <li>PENELITI/KARYAWISATA/TAMU DAERAH:
                                                    <b>{{ $totalTicketsResearcher }}</b>
                                                </li>
                                                <li>ANAK-ANAK/SISWA/MAHASISWA: <b>{{ $totalTicketsChild }}</b></li>
                                            </ul>
                                            <h4 class="text-white text-lg">TOTAL TIKET TERJUAL</h4>
                                        </div>

                                        <div class="absolute right-0 bottom-0 px-4 w-20 h-full text-gray-300 flex justify-center items-center"
                                            style="background-color: rgb(220 38 38);">
                                            <i class="fa-solid fa-ticket fa-4x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 rounded-lg shadow" style="background-color: rgb(16 185 129);">
                            <h2 class="text-lg font-bold py-2 text-white text-center">
                                Wisata Populer Bulan Ini</h2>
                            <div class="mt-1">
                                @foreach ($popularAttractions as $attraction)
                                    <div class="flex text-white px-2 py-3 pl-4 border-gray-300 border-t border-b">
                                        <span class="mr-4 text-lg font-bold">{{ $loop->iteration }}.</span>
                                        <div>
                                            <h4 class="text-white text-base font-medium">
                                                {{ $attraction->tourist_attraction_name }}</h4>
                                            <p class="">Jumlah Pengunjung:
                                                {{ $attraction->total_visitors }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>


                <div class="bg-white p-6 shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-semibold mb-4 text-gray-800">
                            Statistik Pengunjung</h1>
                        <form action="{{ route('department.dashboard') }}" method="GET">
                            <input type="hidden" name="chart" value="visitor">
                            <input type="hidden" name="category_period" value="{{ $categoryPeriod }}">
                            <input type="hidden" name="revenue_period" value="{{ $revenuePeriod }}">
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

                <div class="bg-white p-6 shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-semibold mb-4 text-gray-800">
                            Statistik Kategori Pengunjung</h1>
                        <form action="{{ route('department.dashboard') }}" method="GET">
                            <input type="hidden" name="chart" value="category">
                            <input type="hidden" name="visitor_period" value="{{ $visitorPeriod }}">
                            <input type="hidden" name="revenue_period" value="{{ $revenuePeriod }}">
                            <select name="category_period" id="categoryPeriod" onchange="this.form.submit()"
                                class="border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                <option value="daily" {{ $categoryPeriod === 'daily' ? 'selected' : '' }}>Periode
                                    Harian
                                </option>
                                <option value="monthly" {{ $categoryPeriod === 'monthly' ? 'selected' : '' }}>
                                    Periode
                                    Bulanan
                                </option>
                                <option value="yearly" {{ $categoryPeriod === 'yearly' ? 'selected' : '' }}>
                                    Periode
                                    Tahunan
                                </option>
                            </select>
                        </form>
                    </div>
                    <div class="mb-6" style="padding-left: 20px; padding-right: 20px;">
                        <canvas id="categoryChart" style="width: auto; height: 300px"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 shadow" style="margin: 1.5rem; margin-top: 0;">
                    <div class="flex justify-between items-center">
                        <h1 class="text-xl font-semibold mb-4 text-gray-800">Statistik Pendapatan Retribusi</h1>
                        <form action="{{ route('department.dashboard') }}" method="GET">
                            <input type="hidden" name="chart" value="revenue">
                            <input type="hidden" name="visitor_period" value="{{ $visitorPeriod }}">
                            <input type="hidden" name="category_period" value="{{ $categoryPeriod }}">
                            <select name="revenue_period" id="revenuePeriod" onchange="this.form.submit()"
                                class="border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                                <option value="daily" {{ $revenuePeriod === 'daily' ? 'selected' : '' }}>Periode
                                    Harian
                                </option>
                                <option value="monthly" {{ $revenuePeriod === 'monthly' ? 'selected' : '' }}>
                                    Periode
                                    Bulanan
                                </option>
                                <option value="yearly" {{ $revenuePeriod === 'yearly' ? 'selected' : '' }}>Periode
                                    Tahunan
                                </option>
                            </select>
                        </form>
                    </div>
                    <div class="mb-6" style="padding-left: 20px; padding-right: 20px;">
                        <canvas id="revenueChart" style="width: auto; height: 300px"></canvas>
                    </div>
                </div>
            </div>

            @include('department.layouts.footer')

        </div>
    </main>

    <script>
        const visitorLabels = @json($visitorLabels);
        const categoryLabels = @json($categoryLabels);
        const revenueLabels = @json($revenueLabels);
        const visitorData = @json($dataVisitor);
        const revenueData = @json($dataRevenue);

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
</x-department-app-layout>
