<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar')
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem">
                    <h1 class="text-xl font-semibold mb-4">Daftar Objek Wisata</h1>
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full rounded shadow">
                            <thead>
                                <tr style="background-color: rgb(51 65 85); color: white;">
                                    <th class="px-4 py-2 uppercase tracking-wider font-medium">Nama Objek Wisata</th>
                                    <th class="px-4 py-2 uppercase tracking-wider font-medium">Nama Pengelola</th>
                                    <th class="px-4 py-2 uppercase tracking-wider font-medium">Lokasi Wisata</th>
                                    <th class="px-4 py-2 uppercase tracking-wider font-medium">Harga Tiket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($touristAttraction as $attraction)
                                    <tr class="bg-gray-200">
                                        <td class="border-r border-b border-gray-300 px-4 py-2">
                                            @if ($attraction->touristAttractions)
                                                {{ $attraction->touristAttractions->tourist_attraction_name }}
                                            @else
                                                <p>Data Belum Ditambahkan Admin</p>
                                            @endif
                                        </td>
                                        <td class="border-r border-b border-gray-300 px-4 py-2">{{ $attraction->name }}
                                        </td>
                                        <td class="border-r border-b border-gray-300 px-4 py-2">
                                            @if ($attraction->touristAttractions)
                                                {{ $attraction->touristAttractions->location }}
                                            @else
                                                <p>Data Belum Ditambahkan Admin</p>
                                            @endif
                                        </td>
                                        <td class="border-b border-gray-300 px-4 py-2">
                                            @if ($attraction->electronicTickets)
                                                <ul class="list-disc list-inside space-y-2">
                                                    <li>
                                                        Mancanegara:
                                                        Rp{{ number_format($attraction->electronicTickets->first()->ticket_price_international, 0, ',', '.') }}
                                                    </li>
                                                    <li>
                                                        Dewasa/Umum/Wisnus:
                                                        Rp{{ number_format($attraction->electronicTickets->first()->ticket_price_adult, 0, ',', '.') }}
                                                    </li>
                                                    <li>
                                                        Peneliti/Karyawisata/Tamu Daerah:
                                                        Rp{{ number_format($attraction->electronicTickets->first()->ticket_price_researcher, 0, ',', '.') }}
                                                    </li>
                                                    <li>
                                                        Anak-Anak/Siswa/Mahasiswa:
                                                        Rp{{ number_format($attraction->electronicTickets->first()->ticket_price_child, 0, ',', '.') }}
                                                    </li>
                                                </ul>
                                            @else
                                                <p>Harga Belum Tersedia</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @include('department.layouts.footer')

        </div>
    </main>

</x-department-app-layout>
