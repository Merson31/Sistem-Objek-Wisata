<x-admin-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('admin.layouts.sidebar', ['admin' => $admin])
            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('admin.layouts.navbar')

                @if (session('success'))
                    <div id="successMessage" data-message="{{ session('success') }}" style="display:none;"></div>
                @endif

                <div class="bg-white rounded-lg p-6"
                    style="margin: 1.5rem; box-shadow: 2px 2px 8px -3px rgb(68, 67, 67), -2px 2px 8px -3px rgb(68, 67, 67);">
                    <h1 class="text-xl font-bold text-gray-800 mb-6">Input Data Objek Wisata</h1>
                    <form action="{{ route('admin.tourist_attraction.store') }}" method="POST"
                        enctype="multipart/form-data" class="px-6">
                        @csrf

                        <!-- Nama Objek Wisata -->
                        <div class="mb-4">
                            <label for="tourist_attraction_name"
                                class="block text-base font-semibold text-gray-700">Nama
                                Objek Wisata</label>
                            <div class="relative">
                                <div class="h-full w-10 flex justify-center items-center"
                                    style="position: absolute; background-color: rgb(51 65 85);">
                                    <i class="fa-solid fa-map-location-dot text-gray-400"></i>
                                </div>
                                <input type="text" name="tourist_attraction_name" id="tourist_attraction_name"
                                    class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                    style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                    value="{{ $tourist_attraction_name }}"
                                    {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }} required>
                            </div>
                            @error('tourist_attraction_name')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Foto Latar Belakang -->
                        <div class="mb-8">
                            <h2 class="block text-base font-semibold text-gray-700">Foto Latar Belakang</h2>
                            <div
                                class="relative border-dashed border-2 border-gray-300 rounded-lg p-4 flex justify-center items-center">
                                @if (isset($isSubmitted) && $isSubmitted && !empty($hero_image))
                                    <img src="{{ asset('storage/' . $hero_image) }}" alt="Foto Latar Belakang"
                                        class="object-cover rounded-lg w-full max-h-64">
                                @else
                                    <label for="hero_image"
                                        class="flex flex-col items-center justify-center cursor-pointer">
                                        <i class="fas fa-plus-circle text-5xl text-blue-500 mb-2"></i>
                                        <span id="hero_image_label" class="text-sm text-gray-600">Upload Foto Latar
                                            Belakang</span>
                                        <input type="file" id="hero_image" name="hero_image" accept="image/*"
                                            class="hidden" onchange="updateFileBackgroundName()">
                                    </label>
                                @endif
                            </div>
                            @error('hero_image')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="description"
                                class="block text-base font-semibold text-gray-700">Deskripsi</label>
                            <textarea name="description" id="description" class="mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85); resize: none; overflow:hidden;">{!! $description !!}</textarea>
                            @error('description')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label for="location" class="block text-base font-semibold text-gray-700">Lokasi</label>
                            <div class="relative">
                                <div class="h-full w-10 flex justify-center items-center"
                                    style="position: absolute; background-color: rgb(51 65 85);">
                                    <i class="fa-solid fa-location-dot text-gray-400"></i>
                                </div>
                                <input type="text" name="location" id="location"
                                    class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                    style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                    value="{{ $location }}"
                                    {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }}>
                            </div>
                            @error('location')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Koordinat -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
                            <div>
                                <label for="latitude" class="block text-base font-semibold text-gray-700">Koordinat
                                    Latitude</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-thumbtack text-gray-400"></i>
                                    </div>
                                    <input type="text" name="latitude" id="latitude"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $latitude }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }}>
                                </div>
                                @error('latitude')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="longitude" class="block text-base font-semibold text-gray-700">Koordinat
                                    Longitude</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-thumbtack text-gray-400"></i>
                                    </div>
                                    <input type="text" name="longitude" id="longitude"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                        style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                        value="{{ $longitude }}"
                                        {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }}>
                                </div>
                                @error('longitude')
                                    <span class="text-red-500 text-base">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="mb-4">
                            <label class="block text-base font-semibold text-gray-700">Kategori Wisata</label>
                            <div class="relative">
                                <div class="h-full w-10 flex justify-center items-center absolute"
                                    style="background-color: rgb(51 65 85);">
                                    <i class="fa-solid fa-list text-gray-400"></i>
                                </div>
                                <div id="categoryDropdown"
                                    class="cursor-pointer mt-1 w-full p-2 flex justify-between items-center"
                                    style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85);">
                                    <span class="flex-grow">
                                        {{ isset($category) && count($category) > 0 ? implode(', ', $category) : 'Pilih Kategori' }}
                                    </span>
                                    <i class="fas fa-chevron-down mr-2 text-gray-500"></i>
                                </div>
                                <div id="categoryOptions"
                                    class="hidden absolute z-50 bg-white border border-gray-300 rounded-md shadow-lg mt-1 w-full">
                                    <div class="p-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Alam"
                                                class="category-checkbox"
                                                {{ in_array('Alam', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Alam</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Kuliner"
                                                class="category-checkbox"
                                                {{ in_array('Kuliner', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Kuliner</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Budaya"
                                                class="category-checkbox"
                                                {{ in_array('Budaya', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Budaya</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Sejarah"
                                                class="category-checkbox"
                                                {{ in_array('Sejarah', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Sejarah</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Seni"
                                                class="category-checkbox"
                                                {{ in_array('Seni', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Seni</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Rekreasi"
                                                class="category-checkbox"
                                                {{ in_array('Rekreasi', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Rekreasi</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Desa Wisata"
                                                class="category-checkbox"
                                                {{ in_array('Desa Wisata', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Desa Wisata</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="category[]" value="Religi"
                                                class="category-checkbox"
                                                {{ in_array('Religi', $category) ? 'checked' : '' }}
                                                {{ isset($isSubmitted) && $isSubmitted ? 'disabled' : '' }}>
                                            <span class="ml-2">Religi</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('category')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Fasilitas -->
                        <div class="mb-4">
                            <label for="facilities" class="block text-base font-semibold text-gray-700">Fasilitas
                                Wisata</label>
                            <div class="relative">
                                <div class="h-full w-10 flex justify-center items-center"
                                    style="position: absolute; background-color: rgb(51 65 85);">
                                    <i class="fa-solid fa-shop text-gray-400"></i>
                                </div>
                                <input type="text" name="facilities" id="facilities"
                                    class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300"
                                    style="padding-left: 2.8rem; border: 1px solid rgb(51 65 85)"
                                    value="{{ $facilities ?? old('facilities') }}"
                                    {{ isset($isSubmitted) && $isSubmitted ? 'readonly' : '' }}>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Masukkan fasilitas, pisahkan dengan koma (misalnya:
                                Gazebo, toilet, amfiteater).</p>
                            @error('facilities')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>


                        <!-- Foto Objek Wisata -->
                        <div class="mb-8">
                            <h2 class="text-base font-semibold text-gray-800 mb-4">Foto Objek Wisata</h2>
                            @if (isset($isSubmitted) && $isSubmitted)
                                @if (!empty($tourist_attraction_photos) && json_decode($tourist_attraction_photos, true))
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach (json_decode($tourist_attraction_photos, true) as $photo)
                                            <div class="relative">
                                                <img src="{{ asset('storage/' . $photo) }}" alt="Foto Objek Wisata"
                                                    class="object-cover rounded-lg h-40 w-full">
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>Tidak ada foto yang diupload.</p>
                                @endif
                            @else
                                <label for="tourist_attraction_photos"
                                    class="flex flex-col items-center justify-center border-dashed border-2 border-gray-300 rounded-lg cursor-pointer py-3">
                                    <i class="fas fa-plus-circle text-5xl text-blue-500 mb-2"></i>
                                    <span id="tourist_attraction_photo_label" class="text-sm text-gray-600">Tambah
                                        Foto</span>
                                    <input type="file" id="tourist_attraction_photos"
                                        name="tourist_attraction_photos[]" multiple accept="image/*" class="hidden"
                                        onchange="updateFilePhotoName()">
                                </label>
                            @endif
                            @error('tourist_attraction_photos.*')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                            @error('tourist_attraction_photos')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Video Objek Wisata -->
                        <div class="mb-8">
                            <h2 class="text-base font-semibold text-gray-800 mb-4">Video Objek Wisata</h2>
                            @if (isset($isSubmitted) && $isSubmitted)
                                @if (!empty($tourist_attraction_videos) && json_decode($tourist_attraction_videos, true))
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach (json_decode($tourist_attraction_videos, true) as $video)
                                            <div class="relative">
                                                <video controls class="w-full rounded-lg">
                                                    <source src="{{ asset('storage/' . $video) }}" type="video/mp4">
                                                </video>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p>Tidak ada video yang diupload.</p>
                                @endif
                            @else
                                <label for="tourist_attraction_videos"
                                    class="flex flex-col items-center justify-center border-dashed border-2 border-gray-300 rounded-lg h-40 cursor-pointer py-3">
                                    <i class="fas fa-plus-circle text-5xl text-blue-500 mb-2"></i>
                                    <span id="tourist_attraction_video_label" class="text-sm text-gray-600">Tambah
                                        Video</span>
                                    <input type="file" id="tourist_attraction_videos"
                                        name="tourist_attraction_videos[]" multiple accept="video/*" class="hidden"
                                        onchange="updateFileVideoName()">
                                </label>
                            @endif
                            @error('tourist_attraction_videos')
                                <span class="text-red-500 text-base">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            @if (isset($touristAttraction) && !empty($tourist_attraction_name))
                                <a href="{{ route('admin.tourist_attraction.edit', ['id' => $touristAttraction->id]) }}"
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
            @include('admin.layouts.footer')
        </div>
    </main>

    <script>
        function updateFileBackgroundName() {
            const fileInput = document.getElementById('hero_image');
            const fileNameLabel = document.getElementById('hero_image_label');

            if (fileInput.files.length > 0) {
                fileNameLabel.textContent = fileInput.files[0].name;
            }
        }

        function updateFilePhotoName() {
            const fileInput = document.getElementById('tourist_attraction_photos');
            const fileNameLabel = document.getElementById('tourist_attraction_photo_label');

            if (fileInput.files.length > 0) {
                const fileNames = Array.from(fileInput.files).map(file => file.name).join(', ');
                fileNameLabel.textContent = fileNames;
            } else {
                fileNameLabel.textContent = "Tambah Foto";
            }
        }

        function updateFileVideoName() {
            const fileInput = document.getElementById('tourist_attraction_videos');
            const fileNameLabel = document.getElementById('tourist_attraction_video_label');

            if (fileInput.files.length > 0) {
                const fileNames = Array.from(fileInput.files).map(file => file.name).join(', ');
                fileNameLabel.textContent = fileNames;
            } else {
                fileNameLabel.textContent = "Tambah Video";
            }
        }
    </script>


    <script>
        document.querySelectorAll('.delete-photo').forEach(button => {
            button.addEventListener('click', function() {
                const photoPath = this.getAttribute('data-photo');
                fetch(`/delete-photo`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            file: photoPath
                        })
                    }).then(response => response.json())
                    .then(data => {
                        if (data.success) this.parentElement.remove();
                    });
            });
        });

        document.querySelectorAll('.delete-video').forEach(button => {
            button.addEventListener('click', function() {
                const videoPath = this.getAttribute('data-video');
                fetch(`/delete-video`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            file: videoPath
                        })
                    }).then(response => response.json())
                    .then(data => {
                        if (data.success) this.parentElement.remove();
                    });
            });
        });
    </script>

    <script>
        tinymce.init({
            selector: '#description',
            valid_elements: 'p,strong,em,br,ul,ol,li',
            menubar: false,
            branding: false,
            height: 500, // Set default height to 500px
            setup: (editor) => {
                editor.on('init', () => {
                    adjustEditorHeight(editor);
                    // Atur mode readonly jika diperlukan
                    if ({{ isset($isSubmitted) && $isSubmitted ? 'true' : 'false' }}) {
                        editor.setMode('readonly');
                    }
                });

                editor.on('input', () => {
                    adjustEditorHeight(editor);
                });

                editor.on('change', () => {
                    tinyMCE.triggerSave();
                });

                editor.on('SetContent', () => {
                    adjustEditorHeight(editor);
                });

                editor.on('SkinLoaded', () => {
                    const warningMessage = document.querySelector('.tox-notification--in');
                    if (warningMessage) {
                        warningMessage.remove();
                    }
                });
            }
        });

        // Fungsi untuk menyesuaikan tinggi editor
        function adjustEditorHeight(editor) {
            setTimeout(() => {
                const body = editor.getBody();
                const height = body.scrollHeight; // Ambil tinggi konten
                const minHeight = 500; // Minimum height

                // Set height to the greater of the content height or the minimum height
                editor.getContainer().style.height = `${Math.max(height, minHeight)}px`;
            }, 0);
        }

        document.querySelector('form').addEventListener('submit', (e) => {
            tinyMCE.triggerSave();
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

    <script>
        document.getElementById('categoryDropdown').addEventListener('click', function() {
            const categoryOptions = document.getElementById('categoryOptions');
            categoryOptions.classList.toggle('hidden');
        });

        document.addEventListener('click', function(event) {
            const categoryDropdown = document.getElementById('categoryDropdown');
            const categoryOptions = document.getElementById('categoryOptions');

            if (!categoryDropdown.contains(event.target) && !categoryOptions.contains(event.target)) {
                categoryOptions.classList.add('hidden'); // Sembunyikan dropdown
            }
        });

        document.querySelectorAll('.category-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const selectedCategories = [];
                document.querySelectorAll('.category-checkbox:checked').forEach(checked => {
                    selectedCategories.push(checked.value);
                });
                // Update dropdown text
                document.getElementById('categoryDropdown').textContent = selectedCategories.length > 0 ?
                    selectedCategories.join(', ') : 'Pilih Kategori';
            });
        });
    </script>

</x-admin-app-layout>
