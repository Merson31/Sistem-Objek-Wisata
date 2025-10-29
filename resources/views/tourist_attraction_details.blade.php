<x-app-layout>
    <x-slot name="header">
        <header class="relative h-96 w-full"
            style="background-image: url('{{ asset('storage/' . $attraction->hero_image) }}'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black bg-opacity-15 z-0"></div>
            <div class="flex flex-col items-center justify-center h-full">
                <h2 class="font-black text-4xl text-white z-10" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                    {{ $attraction->tourist_attraction_name }}
                </h2>
            </div>
        </header>
    </x-slot>

    <div class="">
        <div class="mx-auto">
            <div class="overflow-hidden shadow-sm">

                <div class="p-6 text-gray-900">
                    <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-4">
                        <div class="bg-white shadow p-4">
                            <div class="flex">
                                <h1 class="relative text-2xl font-black">
                                    Deskripsi
                                    <span
                                        class="absolute left-1/2 bottom-[-6px] w-1/2 h-[3px] bg-red-500 transform -translate-x-1/2"></span>
                                </h1>
                            </div>
                            <div class="mt-4 text-justify">{!! $attraction->description !!}</div>
                        </div>
                        <div class="">
                            <div class="bg-white shadow p-4">
                                <div class="flex">
                                    <h1 class="relative text-2xl font-black">
                                        Fasilitas
                                        <span
                                            class="absolute left-1/2 bottom-[-6px] w-1/2 h-[3px] bg-red-500 transform -translate-x-1/2"></span>
                                    </h1>
                                </div>
                                <div class="my-4 ml-4">
                                    @if (!empty($facilities))
                                        <ul class="list-disc list-inside space-y-2">
                                            @foreach ($facilities as $facility)
                                                <li>{{ $facility }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Tidak ada fasilitas yang tersedia.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="bg-white shadow mt-4 p-4">
                                <div class="flex">
                                    <h1 class="relative text-2xl font-black">
                                        Lokasi
                                        <span
                                            class="absolute left-1/2 bottom-[-6px] w-1/2 h-[3px] bg-red-500 transform -translate-x-1/2"></span>
                                    </h1>
                                </div>

                                <h2 class="text-lg font-semibold mt-4">
                                    <i class="fa-solid fa-location-dot text-red-500"></i>
                                    {{ $attraction->location }}
                                </h2>
                                @if (empty($attraction->latitude) || empty($attraction->longitude))
                                    <p class="flex justify-center items-center">
                                        {{ $message ?? 'Koordinat Lokasi Belum Ditentukan' }}
                                    </p>
                                @else
                                    <div id="map" style="height: 400px; z-index:1;"></div>
                                @endif
                            </div>

                            <div class="mt-4 px-6">
                                <a href="{{ route('buy_ticket.index', $attraction->id) }}"
                                    class="flex items-center justify-center px-6 py-3 text-white bg-blue-600 rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:bg-blue-700 hover:scale-105">
                                    Beli Tiket Masuk
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Menampilkan semua foto -->
                    <div class="mt-6">
                        <div class="flex justify-center">
                            <h1 class="relative text-2xl font-black">Foto Destinasi
                                <span
                                    class="absolute bottom-[-6px] left-1/2 transform -translate-x-1/2 w-32 h-[3px] bg-red-500"></span>
                            </h1>
                        </div>
                        @if (!empty($photos) && is_array($photos))
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
                                @foreach ($photos as $index => $photo)
                                    <div class="shadow-[10px_10px_15px_-5px_gray] rounded-lg overflow-hidden">
                                        <img class="w-full h-96 object-cover cursor-pointer transition-transform duration-200 hover:scale-105"
                                            src="{{ asset('storage/' . $photo) }}"
                                            alt="{{ $attraction->tourist_attraction_name }}"
                                            data-photo-index="{{ $index }}"
                                            data-photo-src="{{ asset('storage/' . $photo) }}">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="flex justify-center mt-8">
                                <p>Tidak ada foto yang tersedia.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Pop-up Modal -->
                    <div id="photo-modal"
                        class="fixed inset-0 bg-black bg-opacity-80 flex justify-center items-center hidden z-50">
                        <div class="relative max-w-4xl w-full">
                            <!-- Close Button -->
                            <button id="close-modal"
                                class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-gray-400">✕</button>
                            <!-- Left Arrow -->
                            <button id="prev-photo"
                                class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white text-4xl font-bold hover:text-gray-400">
                                ❮
                            </button>
                            <!-- Right Arrow -->
                            <button id="next-photo"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-4xl font-bold hover:text-gray-400">
                                ❯
                            </button>
                            <!-- Photo -->
                            <img id="modal-photo" class="w-full max-h-screen object-contain rounded-lg shadow-lg"
                                src="" alt="">
                        </div>
                    </div>

                    <!-- Menampilkan semua video -->
                    <div class="mt-10">
                        <div class="flex justify-center">
                            <h1 class="relative text-2xl font-black">Video Destinasi
                                <span
                                    class="absolute bottom-[-6px] left-1/2 transform -translate-x-1/2 w-32 h-[3px] bg-red-500"></span>
                            </h1>
                        </div>
                        @if (!empty($videos) && is_array($videos))
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                                @foreach ($videos as $video)
                                    <video class="w-full h-48" controls>
                                        <source src="{{ asset('storage/' . $video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @endforeach
                            </div>
                        @else
                            <div class="flex justify-center mt-8">
                                <p>Tidak ada video yang tersedia.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Menampilkan Rekomendasi Destinasi Wisata --}}
                    <div class="mt-8">
                        <div class="flex justify-center">
                            <h1 class="relative text-2xl font-black">Rekomendasi Destinasi Wisata
                                <span
                                    class="absolute bottom-[-6px] left-1/2 transform -translate-x-1/2 w-32 h-[3px] bg-red-500"></span>
                            </h1>
                        </div>
                        <div class="mt-8">
                            @if ($recommendations === null)
                                <p class="flex justify-center items-center text-gray-500">
                                    Tidak ada rekomendasi destinasi wisata yang dapat ditampilkan.
                                </p>
                            @else
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($recommendations as $recommendation)
                                        <div class="bg-white shadow-md rounded-lg overflow-hidden">
                                            <div class="w-full h-48 bg-cover bg-center"
                                                style="background-image:url('{{ asset('storage/' . $recommendation['attraction']->hero_image) }}')"
                                                alt="{{ $recommendation['attraction']->tourist_attraction_name }}">
                                            </div>
                                            <div class="p-4">
                                                <h2 class="font-bold text-lg">
                                                    {{ $recommendation['attraction']->tourist_attraction_name }}
                                                </h2>
                                                <p class="text-sm text-gray-600">
                                                    {!! Str::limit(strip_tags($recommendation['attraction']->description, '<p><strong><em><br><ul><ol><li>'), 100) !!}
                                                </p>
                                                <div class="flex justify-between items-center mt-2">
                                                    <a href="{{ route('tourist_detail.index', $recommendation['attraction']->id) }}"
                                                        class="text-blue-500 hover:underline">Lihat Detail</a>
                                                    <span class="text-sm text-gray-500">
                                                        Kesamaan:
                                                        {{ number_format($recommendation['similarity'] * 100, 2) }}%
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyClzj2c2FiIjuTJmEKMQnzrDQ8QGUGTmsM&callback=initMap" async
        defer></script>
    <script>
        function initMap() {
            // Lokasi Latitude dan Longitude
            var location = {
                lat: {{ $attraction->latitude }},
                lng: {{ $attraction->longitude }}
            };

            // Inisialisasi Map
            var map = new google.maps.Map(document.getElementById("map"), {
                zoom: 13,
                center: location,
            });

            // Marker
            var marker = new google.maps.Marker({
                position: location,
                map: map,
                title: "{{ $attraction->tourist_attraction_name }}",
            });

            // InfoWindow
            var infoWindow = new google.maps.InfoWindow({
                content: `<h3>{{ $attraction->tourist_attraction_name }}</h3>
                      <p>{{ $attraction->location }}</p>`,
            });

            marker.addListener("click", function() {
                infoWindow.open(map, marker);
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('photo-modal');
            const modalPhoto = document.getElementById('modal-photo');
            const closeModal = document.getElementById('close-modal');
            const prevButton = document.getElementById('prev-photo');
            const nextButton = document.getElementById('next-photo');
            const photos = Array.from(document.querySelectorAll('.grid img'));

            let currentIndex = 0;

            // Fungsi untuk membuka modal dengan foto tertentu
            function openModal(index) {
                if (index < 0 || index >= photos.length) return; // Validasi indeks
                currentIndex = index; // Tetapkan indeks saat ini
                modalPhoto.src = photos[currentIndex].dataset.photoSrc; // Perbarui foto
                updateNavigationButtons(); // Perbarui tombol navigasi
                modal.classList.remove('hidden'); // Tampilkan modal
            }


            // Fungsi untuk menutup modal
            function closeModalHandler() {
                modal.classList.add('hidden');
            }

            // Fungsi untuk navigasi ke foto sebelumnya
            function showPrevPhoto() {
                if (currentIndex > 0) {
                    currentIndex--;
                    modalPhoto.src = photos[currentIndex].dataset.photoSrc;
                    updateNavigationButtons(); // Perbarui tombol navigasi
                }
            }

            // Fungsi untuk navigasi ke foto berikutnya
            function showNextPhoto() {
                if (currentIndex < photos.length - 1) {
                    currentIndex++;
                    modalPhoto.src = photos[currentIndex].dataset.photoSrc;
                    updateNavigationButtons(); // Perbarui tombol navigasi
                }
            }

            // Fungsi untuk memperbarui tombol navigasi
            function updateNavigationButtons() {
                // Periksa apakah ada foto sebelumnya
                if (currentIndex <= 0) {
                    prevButton.classList.add('hidden'); // Sembunyikan tombol "ke kiri"
                } else {
                    prevButton.classList.remove('hidden'); // Tampilkan tombol "ke kiri"
                }

                // Periksa apakah ada foto berikutnya
                if (currentIndex >= photos.length - 1) {
                    nextButton.classList.add('hidden'); // Sembunyikan tombol "ke kanan"
                } else {
                    nextButton.classList.remove('hidden'); // Tampilkan tombol "ke kanan"
                }
            }

            // Event listener untuk setiap foto
            photos.forEach((photo, index) => {
                photo.addEventListener('click', () => openModal(index));
            });

            // Event listener tombol close
            closeModal.addEventListener('click', closeModalHandler);

            // Event listener tombol navigasi
            prevButton.addEventListener('click', showPrevPhoto);
            nextButton.addEventListener('click', showNextPhoto);

            // Tutup modal jika pengguna mengklik area luar foto
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModalHandler();
                }
            });

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (!modal.classList.contains('hidden')) {
                    if (e.key === 'ArrowLeft') showPrevPhoto();
                    if (e.key === 'ArrowRight') showNextPhoto();
                    if (e.key === 'Escape') closeModalHandler();
                }
            });
        });
    </script>


</x-app-layout>
