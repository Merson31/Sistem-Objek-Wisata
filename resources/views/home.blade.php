<x-app-layout>
    <div id="ticketModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
        <div class="bg-white m-8 py-4 px-8 shadow-[10px_10px_15px_-8px_black] overflow-y-auto h-full">
            <div class="">
                <div class="border border-red-600 rounded-xl p-4 shadow-[10px_10px_15px_-8px_black]">
                    <h1 class="text-xl font-bold">Syarat dan Ketentuan :</h1>
                    <ol class="list-decimal ml-6">
                        <li>
                            <p>Tiket yang sudah dibeli tidak dapat dikembalikan atau diuangkan.
                            </p>
                        </li>
                        <li>
                            <p>Harap menunjukkan tiket elektronik yang valid saat masuk ke lokasi wisata.</p>
                        </li>
                        <li>
                            <p>Tiket hanya berlaku untuk tanggal yang dipilih saat pembelian.</p>
                        </li>
                        <li>
                            <p>Setiap pengunjung wajib mematuhi peraturan yang berlaku di lokasi wisata.
                            </p>
                        </li>
                    </ol type="1">
                </div>
                <div class="border border-red-600 rounded-xl my-5 p-4 shadow-[10px_10px_15px_-8px_black]">
                    <div id="ticket-info"></div>
                </div>
            </div>
            <h1 class="text-xl font-bold mb-2">Pesan Tiketmu Sekarang!</h1>
            <form action="" method="post" id="ticketForm">
                @csrf
                <div class="mb-4">
                    <h2 class="block font-semibold uppercase text-sm">Objek Wisata</h2>
                    <select name="tourist_attraction_id" id="tourist_attraction_id"
                        class="my-2 block w-full border-red-600 rounded-md shadow-sm" required>
                        <option value="">Pilih Objek Wisata</option>
                        @foreach ($dataAttraction as $attraction)
                            <option value="{{ $attraction->id }}">
                                {{ $attraction->tourist_attraction_name }}</option>
                        @endforeach
                    </select>
                    @error('tourist_attraction_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Tanggal Kunjungan --}}
                <div class="mb-4">
                    <h2 class="block font-semibold text-sm uppercase">Tanggal Kunjungan</h2>
                    <input type="date" id="visit_date" name="visit_date"
                        class="border-red-600 mt-2 block w-full rounded-md shadow-sm" required
                        min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                        max="{{ \Carbon\Carbon::now()->addDays(3)->format('Y-m-d') }}">
                    @error('visit_date')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <h2 class="font-semibold uppercase text-sm mb-2">Jumlah Tiket</h2>
                    {{-- Klasifikasi Tiket Mancanegara --}}
                    <div class="mb-4">
                        <h2>Wisatawan Mancanegara</h2>
                        <div class="flex gap-x-4 mt-2 mb-4">
                            <input type="number" id="male_international_ticket_quantity"
                                name="male_international_ticket_quantity" placeholder="Jumlah Laki-laki"
                                class="block w-full border-red-600 rounded-md shadow-sm">
                            @error('male_international_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <input type="number" id="female_international_ticket_quantity"
                                name="female_international_ticket_quantity" placeholder="Jumlah Perempuan"
                                class="block w-full border-red-600 rounded-md shadow-sm">
                            @error('female_international_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <input type="text" id="international_visitor_country" name="international_visitor_country"
                            placeholder="Asal Negara" class="my-2 block w-full border-red-600 rounded-md shadow-sm">
                        @error('international_visitor_country')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Klasifikasi Tiket Dewasa/Umum/Wisnus --}}
                    <div class="mb-4">
                        <h2>Wisatawan Dewasa/Umum/Wisnus</h2>

                        <div class="flex gap-x-4">
                            <input type="number" id="male_adult_ticket_quantity" name="male_adult_ticket_quantity"
                                placeholder="Jumlah Laki-laki"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('male_adult_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <input type="number" id="female_adult_ticket_quantity" name="female_adult_ticket_quantity"
                                placeholder="Jumlah Perempuan"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('female_adult_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Klasifikasi Tiket Peneliti/Karyawisata/Tamu Daerah --}}
                    <div class="mb-4">
                        <h2>Wisatawan Peneliti/Karyawisata/Tamu Daerah</h2>

                        <div class="flex gap-x-4">
                            <input type="number" id="male_researcher_ticket_quantity"
                                name="male_researcher_ticket_quantity" placeholder="Jumlah Laki-laki"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('male_researcher_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <input type="number" id="female_researcher_ticket_quantity"
                                name="female_researcher_ticket_quantity" placeholder="Jumlah Perempuan"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('female_researcher_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Klasifikasi Tiket Anak-Anak/Siswa/Mahasiswa --}}
                    <div class="mb-4">
                        <h2>Wisatawan Anak-Anak/Siswa/Mahasiswa</h2>

                        <div class="flex gap-x-4">
                            <input type="number" id="male_child_ticket_quantity" name="male_child_ticket_quantity"
                                placeholder="Jumlah Laki-laki"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('male_child_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                            <input type="number" id="female_child_ticket_quantity" name="female_child_ticket_quantity"
                                placeholder="Jumlah Perempuan"
                                class="mt-2 block w-full border-red-600 rounded-md shadow-sm">
                            @error('female_child_ticket_quantity')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h2 class="block font-semibold uppercase text-sm">Opsi Pembayaran</h2>
                    <select name="payment_option" id="payment_option"
                        class="my-2 block w-full border-red-600 rounded-md shadow-sm" required>
                        <option value="bayar_sekarang">Bayar Sekarang (melalui sistem ini)</option>
                        <option value="bayar_nanti">Bayar Nanti (bayar di objek wisata)</option>
                    </select>
                    @error('payment_option')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button"
                        class="bg-red-600 hover:bg-red-500 text-white py-2 px-7 rounded font-medium"
                        onclick="closeModal()">Batal</button>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-500 text-white py-2 px-8 rounded font-medium">Beli</button>
                </div>
            </form>
        </div>
    </div>
    <x-slot name="header">
        <div id="home" class="flex flex-col items-center mt-12 text-center">
            <h2 class="font-black text-2xl sm:text-3xl md:text-4xl text-white"
                style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                {{ __('Welcome to Tourist Destinations') }}
            </h2>

            <a href="javascript:void(0);" onclick="openModal({{ $firstAttraction->id }})"
                class="bg-red-700 text-white px-4 py-2 rounded-lg font-semibold mt-8 hover:bg-red-600 transition duration-300 ease-in-out">Beli
                Tiket Masuk</a>

            <x-secondary-button class="w-36 mt-2 flex justify-center"
                onclick="window.open('https://wa.me/6282290616640', '_blank')">
                Hubungi Kami
            </x-secondary-button>
        </div>


        <form action="{{ route('home') }}" method="GET">
            <div
                class="absolute -bottom-11 left-4 right-4 sm:left-12 sm:right-12 md:left-44 md:right-44 bg-white 
                flex flex-col sm:flex-row justify-between py-4 shadow-lg rounded-[20px] px-4 sm:px-8 
                items-center space-y-4 sm:space-y-0">

                <div class="flex justify-between items-center space-x-12 md:space-x-40 ">
                    <div class="flex flex-col items-start">
                        <div class="flex items-center space-x-4">
                            <i class="fa-solid fa-location-dot text-red-600"></i>
                            <h2>Lokasi</h2>
                        </div>
                        <div>
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button id="location-button" type="button"
                                        class="inline-flex items-center py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div>{{ $selectedLocation ?? __('Pilih Lokasi') }}</div>
                                        <i class="fa-solid fa-chevron-down ml-2"></i>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="#" onclick="selectLocation('')">
                                        {{ __('Pilih Lokasi') }}
                                    </x-dropdown-link>
                                    @foreach ($locations as $location)
                                        <x-dropdown-link href="#"
                                            onclick="selectLocation('{{ trim($location) }}')">
                                            {{ trim($location) }}
                                        </x-dropdown-link>
                                    @endforeach
                                </x-slot>
                            </x-dropdown>
                            <input type="hidden" name="location" id="selected-location"
                                value="{{ $selectedLocation }}">
                        </div>
                    </div>

                    <div class="">
                        <div class="flex items-center justify-evenly space-x-4">
                            <i class="fa-solid fa-layer-group text-yellow-600"></i>
                            <h2>Kategori</h2>
                        </div>
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button id="category-button" type="button"
                                    class="inline-flex items-center py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ $selectedCategory ?? __('Pilih Kategori') }}</div>
                                    <i class="fa-solid fa-chevron-down ml-2"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link href="#" onclick="selectCategory('')">
                                    {{ __('Pilih Kategori') }}
                                </x-dropdown-link>
                                @foreach ($categories as $category)
                                    <x-dropdown-link href="#" onclick="selectCategory('{{ $category }}')">
                                        {{ $category }}
                                    </x-dropdown-link>
                                @endforeach
                            </x-slot>
                        </x-dropdown>
                        <input type="hidden" name="category" id="selected-category"
                            value="{{ $selectedCategory }}">
                    </div>

                    <div>
                        <div class="flex items-center justify-evenly  space-x-4">
                            <i class="fa-solid fa-toolbox text-blue-600"></i>
                            <h2>Fasilitas</h2>
                        </div>
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button id="facility-button" type="button"
                                    class="inline-flex items-center py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>
                                        {{ $selectedFacilities ? implode(', ', $selectedFacilities) : __('Pilih Fasilitas') }}
                                    </div>
                                    <i class="fa-solid fa-chevron-down ml-2"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="max-h-60 w-[650px] overflow-y-auto px-2 bg-white">
                                    <x-dropdown-link href="#" onclick="clearFacilities()">
                                        {{ __('Pilih Fasilitas') }}
                                    </x-dropdown-link>
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-{{ min(10, ceil(count($facilities) / 10)) }} gap-4 max-h-60 px-2">
                                        @foreach ($facilities as $facility)
                                            <div class="flex items-center">
                                                <input type="checkbox" id="facility-{{ $facility }}"
                                                    name="facilities[]" value="{{ $facility }}"
                                                    style="box-shadow: none;"
                                                    onclick="toggleFacilitySelection(event, '{{ $facility }}')"
                                                    {{ in_array($facility, $selectedFacilities ?? []) ? 'checked' : '' }}>
                                                <label for="facility-{{ $facility }}"
                                                    class="ml-2">{{ $facility }}</label>
                                                <span id="checkmark-{{ $facility }}"
                                                    class="ml-2 hidden text-green-500">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>

                <div class="bg-blue-600">
                    <x-primary-button type="submit" class="bg-green-700 shadow-lg">
                        {{ __('Temukan Wisata') }}
                    </x-primary-button>
                </div>

            </div>
        </form>

    </x-slot>

    <div class="py-6">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">

                <div id="tourist_attraction" class="pt-[80px] mt-[-70px]">
                    <div class="flex justify-center mt-20 mb-6">
                        <h1 class="relative text-4xl font-black">Destinasi Wisata
                            <span
                                class="absolute bottom-[-8px] left-1/2 transform -translate-x-1/2 w-1/2 h-[5px] bg-red-500"></span>
                        </h1>
                    </div>

                    <div class="flex justify-center md:justify-end mb-6 md:pr-8">
                        <form action="{{ route('home') }}" method="GET" class="flex items-center relative">
                            <input type="text" name="search" placeholder="Cari objek wisata..."
                                class="border rounded-md p-2 pl-10 w-[18rem]" />
                            <button type="submit"
                                class="absolute left-3 top-1/2 transform -translate-y-1/2 bg-transparent border-none cursor-pointer">
                                <i class="fa-solid fa-magnifying-glass text-gray-500"></i>
                            </button>
                        </form>
                    </div>

                    <div class="flex justify-center">
                        @if ($touristAttractions->isEmpty())
                            <p class="text-center text-gray-500">
                                {{ $message ?? 'Belum ada objek wisata yang tersedia.' }}
                            </p>
                        @else
                            <div id="attractions-container"
                                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-4">
                                @foreach ($touristAttractions as $attraction)
                                    <div class="relative w-72 h-80 overflow-hidden rounded-2xl shadow-2xl group">
                                        <a href="{{ route('tourist_detail.index', $attraction->id) }}"
                                            class="block h-full">
                                            <div class="relative h-full w-full overflow-hidden">
                                                <div class="absolute h-full w-[120%] bg-cover bg-center transition-transform duration-500 transform group-hover:translate-x-5"
                                                    style="background-image: url('{{ asset('storage/' . $attraction->hero_image) }}');">
                                                </div>
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent transition-opacity duration-500 group-hover:opacity-80">
                                                </div>
                                                <div
                                                    class="absolute inset-0 flex flex-col justify-end p-4 transition-transform duration-500 group-hover:translate-x-3 gap-2">
                                                    <div class="flex gap-2">
                                                        <i class="fa-solid fa-location-dot text-red-500"></i>
                                                        <span
                                                            class="text-sm text-gray-300">{{ $attraction->location }}</span>
                                                    </div>
                                                    <h2 class="text-lg font-bold text-white">
                                                        {{ $attraction->tourist_attraction_name }}
                                                    </h2>
                                                    <span class="text-sm text-white flex items-center">
                                                        Selengkapnya →
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                        @endif
                    </div>
                    @if ($remainingAttractions > 0)
                        <div class="w-full flex justify-center mt-6">
                            <a href="{{ route('home', array_merge(request()->query(), ['load_more' => $loadMoreCount])) }}"
                                class="bg-red-700 font-bold text-white px-4 py-2 rounded hover:bg-red-600">
                                LOAD MORE ({{ $remainingAttractions }})
                            </a>
                        </div>
                    @endif
                </div>


                <div id="about" class="pt-[10px] mt-[-10px]">
                    <div class="flex justify-center mt-20 mb-10">
                        <h1 class="relative text-4xl font-black">About Us
                            <span
                                class="absolute bottom-[-8px] left-1/2 transform -translate-x-1/2 w-1/2 h-[5px] bg-red-500"></span>
                        </h1>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-4 md:px-16">

                        <div
                            class="relative bg-white shadow-lg rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-red-500 text-white w-14 h-14 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-bullseye text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold">Misi Kami</h3>
                            </div>
                            <p class="mt-4 text-gray-600">
                                Memberikan informasi tentang destinasi wisata di
                                Toraja Utara,
                                mendukung wisatawan dengan rekomendasi terbaik, dan mempromosikan keindahan budaya
                                lokal Toraja Utara.
                            </p>
                        </div>

                        <div
                            class="relative bg-white shadow-lg rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-blue-500 text-white w-14 h-14 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-globe text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold">Visi Kami</h3>
                            </div>
                            <p class="mt-4 text-gray-600">
                                Menjadikan Toraja Utara sebagai destinasi wisata unggulan yang dikenal secara
                                global,
                                dengan
                                pengelolaan berbasis teknologi.
                            </p>
                        </div>

                        <div
                            class="relative bg-white shadow-lg rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                            <div class="flex items-center gap-4">
                                <div
                                    class="bg-green-500 text-white w-14 h-14 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-handshake text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold">Tujuan Kami</h3>
                            </div>
                            <p class="mt-4 text-gray-600">
                                Mempermudah pengelolaan objek wisata dan meningkatkan efisiensi penyampaian informasi
                                pariwisata di Toraja Utara.
                            </p>
                        </div>
                    </div>

                    <div class="mt-16 bg-gray-100 p-8 rounded-xl">
                        <div class="flex flex-col items-center text-center">
                            <h2 class="text-2xl font-bold mb-4">Mengapa Memilih Kami?</h2>
                            <p class="text-gray-600 max-w-3xl">
                                Sistem informasi ini dirancang untuk memberikan pengalaman wisata yang mudah dan
                                terpercaya,
                                didukung dengan data akurat dan teknologi modern.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">

                            <div class="flex flex-col items-center text-center">
                                <div
                                    class="bg-yellow-400 text-white w-16 h-16 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-map-marked-alt text-2xl"></i>
                                </div>
                                <h3 class="font-bold mt-4">Destinasi Tervalidasi</h3>
                                <p class="text-sm text-gray-600">
                                    Semua destinasi terdaftar secara resmi dan dikelola oleh pengelola yang
                                    berpengalaman.
                                </p>
                            </div>

                            <div class="flex flex-col items-center text-center">
                                <div
                                    class="bg-purple-400 text-white w-16 h-16 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-star text-2xl"></i>
                                </div>
                                <h3 class="font-bold mt-4">Rekomendasi Terbaik</h3>
                                <p class="text-sm text-gray-600">
                                    Kami memberikan rekomendasi berdasarkan objek wisata yang anda minati.
                                </p>
                            </div>

                            <div class="flex flex-col items-center text-center">
                                <div
                                    class="bg-green-400 text-white w-16 h-16 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-lock text-2xl"></i>
                                </div>
                                <h3 class="font-bold mt-4">Keamanan Data</h3>
                                <p class="text-sm text-gray-600">
                                    Sistem ini menjaga privasi dan keamanan data pengguna secara maksimal.
                                </p>
                            </div>

                            <div class="flex flex-col items-center text-center">
                                <div
                                    class="bg-red-400 text-white w-16 h-16 flex justify-center items-center rounded-full">
                                    <i class="fa-solid fa-users text-2xl"></i>
                                </div>
                                <h3 class="font-bold mt-4">Layanan Responsif</h3>
                                <p class="text-sm text-gray-600">
                                    Tim kami siap membantu Anda dengan layanan cepat dan efisien.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="panduan" class="pt-[10px] mt-[-10px]">
                    <div class="flex justify-center mt-20">
                        <h1 class="relative text-4xl font-black">Panduan
                            <span
                                class="absolute bottom-[-8px] left-1/2 transform -translate-x-1/2 w-1/2 h-[5px] bg-red-500"></span>
                        </h1>
                    </div>
                    <div class="flex justify-center py-12 px-20">
                        <div class="relative w-full h-auto md:pt-14">
                            <div
                                class="absolute left-1/2 bottom-0 transform -translate-x-1/2 bg-gray-600 w-2 h-full hidden xl:block">
                            </div>

                            <div class="flex flex-row-reverse justify-start items-center mb-16 -mr-9 md:mr-11">
                                <div class="flex items-center flex-row-reverse md:flex-row">
                                    <div
                                        class="w-[22rem] lg:w-80 text-right md:text-left bg-white border border-green-500 p-4 rounded-lg shadow-md">
                                        <h3 class="text-lg lg:text-xl font-bold text-green-600">Step 1</h3>
                                        <p class="text-sm lg:text-base text-gray-600">Cari destinasi wisata yang
                                            ingin
                                            Anda
                                            kunjungi.</p>
                                    </div>
                                    <div
                                        class="w-10 h-10 m-2 bg-blue-600 text-white flex items-center justify-center rounded-full shadow-md font-bold">
                                        1
                                    </div>
                                </div>

                                <div class="hidden xl:flex items-center">
                                    <div class="w-24 lg:w-32 h-2 bg-gray-600"></div>
                                    <div
                                        class="w-0 h-0 border-t-[12px] border-b-[12px] border-l-[12px] border-transparent border-l-gray-600">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-start items-center mb-16 -ml-12 md:ml-11">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 m-2 bg-blue-600 text-white flex items-center justify-center rounded-full shadow-md font-bold">
                                        2
                                    </div>
                                    <div
                                        class="w-[22rem] lg:w-80 bg-white text-left md:text-right border border-green-500 p-4 rounded-lg shadow-md">
                                        <h3 class="text-lg lg:text-xl font-bold text-green-600">Step 2</h3>
                                        <p class="text-sm lg:text-base text-gray-600">Masuk ke halaman detail objek
                                            wisata
                                            untuk melihat informasi lebih lanjut.</p>
                                    </div>
                                </div>

                                <div class="hidden xl:flex items-center">
                                    <div
                                        class="w-0 h-0 border-t-[12px] border-b-[12px] border-r-[12px] border-transparent border-r-gray-600">
                                    </div>
                                    <div class="w-24 lg:w-32 h-2 bg-gray-600"></div>
                                </div>
                            </div>

                            <div class="flex flex-row-reverse justify-start items-center mb-16 -mr-9 md:mr-11">
                                <div class="flex items-center flex-row-reverse md:flex-row">
                                    <div
                                        class="w-[22rem] lg:w-80 bg-white text-right md:text-left border border-green-500 p-4 rounded-lg shadow-md">
                                        <h3 class="text-lg lg:text-xl font-bold text-green-600">Step 3</h3>
                                        <p class="text-sm lg:text-base text-gray-600">Klik beli tiket untuk
                                            mendapatkan
                                            tiket elektronik untuk masuk ke destinasi wisata.</p>
                                    </div>
                                    <div
                                        class="w-10 h-10 m-2 bg-blue-600 text-white flex items-center justify-center rounded-full shadow-md font-bold">
                                        3
                                    </div>
                                </div>

                                <div class="hidden xl:flex items-center">
                                    <div class="w-24 lg:w-32 h-2 bg-gray-600"></div>
                                    <div
                                        class="w-0 h-0 border-t-[12px] border-b-[12px] border-l-[12px] border-transparent border-l-gray-600">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-start items-center mb-16 -ml-12 md:ml-11">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 m-2 bg-blue-600 text-white flex items-center justify-center rounded-full shadow-md font-bold">
                                        4
                                    </div>
                                    <div
                                        class="w-[22rem] lg:w-80 bg-white text-left md:text-right border border-green-500 p-4 rounded-lg shadow-md">
                                        <h3 class="text-lg lg:text-xl font-bold text-green-600">Step 4</h3>
                                        <p class="text-sm lg:text-base text-gray-600">Perlihatkan tiket elektronik
                                            kepada
                                            pengelola objek wisata untuk masuk.</p>
                                    </div>
                                </div>

                                <div class="hidden xl:flex items-center">
                                    <div
                                        class="w-0 h-0 border-t-[12px] border-b-[12px] border-r-[12px] border-transparent border-r-gray-600">
                                    </div>
                                    <div class="w-24 lg:w-32 h-2 bg-gray-600"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>

    <script>
        function openModal(attractionId) {
            // Cek apakah pengguna sudah login
            const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

            if (!isLoggedIn) {
                // Arahkan pengguna ke halaman login
                window.location.href = "{{ route('login') }}"; // Ganti dengan rute login Anda
                return; // Hentikan eksekusi jika belum login
            }

            // Ambil data tiket untuk objek wisata yang dipilih
            fetch(`{{ url('/attraction') }}/${attractionId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Set data ke dalam modal
                    document.getElementById('tourist_attraction_id').value = attractionId; // Set ID objek wisata
                    document.getElementById('visit_date').value = ''; // Reset tanggal kunjungan

                    // Update informasi tiket di modal
                    updateTicketInfo(data.ticket);
                    document.getElementById('ticketModal').classList.remove('hidden'); // Tampilkan modal
                })
                .catch(error => {
                    console.error('Error fetching attraction data:', error);
                });
        }

        function updateTicketInfo(ticket) {
            if (ticket) {
                document.getElementById('ticket-info').innerHTML = `
            <h1 class="text-xl font-bold">Kategori Harga Tiket:</h1>
            <ol class="list-decimal ml-6">
                <li>Wisatawan Mancanegara: <b>Rp ${new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(ticket.ticket_price_international)}</b></li>
                <li>Wisatawan Dewasa/Umum/Wisnus: <b>Rp ${new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(ticket.ticket_price_adult)}</b></li>
                <li>Wisatawan Peneliti/Karyawisata/Tamu Daerah: <b>Rp ${new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(ticket.ticket_price_researcher)}</b></li>
                <li>Wisatawan Anak-Anak/Siswa/Mahasiswa: <b>Rp ${new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(ticket.ticket_price_child)}</b></li>
            </ol>
        `;
            } else {
                document.getElementById('ticket-info').innerHTML = `
            <h1 class="text-xl font-bold text-red-600">Tiket untuk objek wisata ini tidak tersedia.</h1>
        `;
            }
        }

        document.getElementById('tourist_attraction_id').addEventListener('change', function() {
            const attractionId = this.value;
            if (attractionId) {
                openModal(attractionId);
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const maleInternationalInput = document.getElementById('male_international_ticket_quantity');
            const femaleInternationalInput = document.getElementById('female_international_ticket_quantity');
            const countryInput = document.getElementById('international_visitor_country');

            function updateCountryInputRequirement() {
                const maleQuantity = parseInt(maleInternationalInput.value) || 0;
                const femaleQuantity = parseInt(femaleInternationalInput.value) || 0;

                if (maleQuantity > 0 || femaleQuantity > 0) {
                    countryInput.setAttribute('required', 'required');
                } else {
                    countryInput.removeAttribute('required');
                }
            }

            maleInternationalInput.addEventListener('input', updateCountryInputRequirement);
            femaleInternationalInput.addEventListener('input', updateCountryInputRequirement);
        });

        document.getElementById('ticketForm').onsubmit = function() {
            const attractionId = document.getElementById('tourist_attraction_id').value;
            this.action = `{{ url('/buy-ticket') }}/${attractionId}`;
        };

        function closeModal() {
            document.getElementById('ticketModal').classList.add('hidden');
        }
    </script>

    <script>
        function selectLocation(location) {
            document.getElementById('location-button').innerText = location ? location : 'Pilih Lokasi';
            document.getElementById('selected-location').value = location;
        }

        function selectCategory(category) {
            document.getElementById('category-button').innerText = category ? category : 'Pilih Kategori';
            document.getElementById('selected-category').value = category;
        }

        function toggleFacilitySelection(event, facility) {
            event.stopPropagation(); // Mencegah event klik dari menutup dropdown
            const checkmark = document.getElementById(`checkmark-${facility}`);
            const checkbox = document.getElementById(`facility-${facility}`);
            const facilityButton = document.getElementById('facility-button');

            // Tampilkan atau sembunyikan checkmark
            if (checkbox.checked) {
                checkmark.classList.remove('hidden');
            } else {
                checkmark.classList.add('hidden');
            }

            // Ambil semua fasilitas yang dipilih
            const selectedFacilities = document.querySelectorAll('input[name="facilities[]"]:checked');
            const selectedFacilitiesArray = Array.from(selectedFacilities).map(facility => facility.value);

            // Update teks tombol dropdown
            if (selectedFacilitiesArray.length > 0) {
                facilityButton.innerText = selectedFacilitiesArray.join(', ');
            } else {
                facilityButton.innerText = 'Pilih Fasilitas';
            }
        }

        function clearFacilities() {
            // Mengosongkan semua checkbox
            const checkboxes = document.querySelectorAll('input[name="facilities[]"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = false; // Uncheck all checkboxes
            });

            // Update teks tombol dropdown
            const facilityButton = document.getElementById('facility-button');
            facilityButton.innerText = 'Pilih Fasilitas'; // Set to default text
        }
    </script>

</x-app-layout>
