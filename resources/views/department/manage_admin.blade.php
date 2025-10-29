<x-department-app-layout>
    <main>
        <div id="app-layout" class="flex flex-col min-h-screen">
            @include('department.layouts.sidebar')

            <div id="app-layout-content" class="flex flex-col flex-grow ml-[15.625rem] transition-all duration-300">
                @include('department.layouts.navbar')

                @if (session('success'))
                    <div id="successMessage" data-message="{{ session('success') }}" style="display:none;"></div>
                @endif

                <div class="p-6 bg-white rounded-lg shadow" style="margin: 1.5rem; padding-bottom: 0;">
                    <h2 class="text-xl font-semibold">Tambah Akun Pengelola</h2>
                    <form action="{{ route('department.manage_admin.store') }}" method="POST" class="mb-6 py-4 px-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            <div class="">
                                <label for="tourist_attraction" class="block text-base font-bold text-gray-700">Objek
                                    Wisata</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-map-location-dot text-gray-400"></i>
                                    </div>
                                    <input type="text" name="tourist_attraction" id="tourist_attraction"
                                        placeholder="Masukkan nama objek wisata"
                                        class="block mt-1 w-full rounded-sm border-slate-700 focus:ring-blue-300 focus:border-blue-300 shadow"
                                        style="padding-left: 3rem; border: 1px solid rgb(51 65 85)">
                                </div>
                                @error('tourist_attraction')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="">
                                <label for="name" class="block text-base font-bold text-gray-700">Nama
                                    Pengelola</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="name" id="name"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300 shadow"
                                        placeholder="Masukkan nama pengelola"
                                        style="padding-left: 3rem; border: 1px solid rgb(51 65 85)">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="">
                                <label for="email" class="block text-base font-bold text-gray-700">Email</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="email" id="email"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300 shadow"
                                        placeholder="Masukkan email"
                                        style="padding-left: 3rem; border: 1px solid rgb(51 65 85)">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="">
                                <label for="password" class="block text-base font-bold text-gray-700">Password</label>
                                <div class="relative">
                                    <div class="h-full w-10 flex justify-center items-center p-2"
                                        style="position: absolute; background-color: rgb(51 65 85);">
                                        <i class="fa-solid fa-lock text-gray-400"></i>
                                    </div>
                                    <input type="password" name="password" id="password"
                                        class="block mt-1 w-full focus:ring-blue-300 focus:border-blue-300 shadow"
                                        placeholder="Masukkan password"
                                        style="padding-left: 3rem; border: 1px solid rgb(51 65 85)">
                                    <button type="button" onclick="togglePasswordVisibility('password')"
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%);">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="text-white px-4 py-2 rounded"
                                style="background-color: rgb(51 65 85)">Tambah</button>
                        </div>
                    </form>
                </div>

                <div class="p-6 bg-white rounded-lg shadow overflow-x-auto" style="margin: 1.5rem; margin-top: 0;">
                    <h2 class="text-xl font-semibold mb-4">Daftar Akun Pengelola</h2>
                    <table class="table-auto w-full bg-white rounded shadow">
                        <thead>
                            <tr class="" style="background-color: rgb(51 65 85); color: white;">
                                <th class="px-4 uppercase font-medium tracking-wider">No</th>
                                <th class="px-4 uppercase font-medium tracking-wider">Objek Wisata</th>
                                <th class="px-4 uppercase font-medium tracking-wider">Nama Pengelola</th>
                                <th class="px-4 uppercase font-medium tracking-wider">Email</th>
                                <th class="px-4 uppercase font-medium tracking-wider py-3">Status</th>
                                <th class="px-4 uppercase font-medium tracking-wider">Aksi</th>
                                <th class="px-4 uppercase font-medium tracking-wider">Aksi Lanjutan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-600">
                            @foreach ($admins as $index => $admin)
                                <tr class="bg-white">
                                    <td class="px-4 py-2 text-center">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 ">{{ $admin->tourist_attraction }}</td>
                                    <td class="px-4 py-2 ">{{ $admin->name }}</td>
                                    <td class="px-4 py-2">{{ $admin->email }}</td>
                                    <td class="px-4 py-2">
                                        <span
                                            class="px-2 py-1 rounded-full {{ $admin->status === 'verified' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">{{ $admin->status }}</span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="flex justify-center space-x-2">
                                            <!-- Tombol untuk mengubah status ke verified -->
                                            <form
                                                action="{{ route('department.manage_admin.update_status', $admin->id) }}"
                                                method="POST" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit"
                                                    class="bg-green-600 text-white px-4 py-2 rounded {{ $admin->status === 'verified' ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $admin->status === 'verified' ? 'disabled' : '' }}>
                                                    Verified
                                                </button>
                                            </form>

                                            <!-- Tombol untuk mengubah status ke unverified -->
                                            <form
                                                action="{{ route('department.manage_admin.update_status', $admin->id) }}"
                                                method="POST" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="status" value="unverified">
                                                <button type="submit"
                                                    class="bg-red-600 text-white px-2 py-2 rounded {{ $admin->status === 'unverified' ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $admin->status === 'unverified' ? 'disabled' : '' }}>
                                                    Unverified
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <button onclick="openEditModal({{ $admin->id }})"
                                                class="bg-blue-500 text-white px-8 py-2 rounded">
                                                Edit
                                            </button>
                                            <button onclick="confirmDelete({{ $admin->id }})"
                                                class="bg-red-500 text-white px-6 py-2 rounded">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Modal Edit -->
                <div id="editModal"
                    style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; align-items: center; justify-content: center; background-color: rgba(0,0,0,0.5); z-index: 9999;"
                    class="fixed inset-0 bg-black bg-opacity-50 z-50">
                    <div style="max-width: 32rem; width: 100%; margin: 0 auto; position: relative; transform: translate(0, 0);"
                        class="bg-white rounded shadow max-w-md w-full p-6 transform transition-all duration-300 ease-in-out scale-95 opacity-0">
                        <div class="flex flex-col space-y-4">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-xl font-semibold">Edit Akun Pengelola</h2>
                                <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <form id="editForm" action="" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label for="edit_tourist_attraction"
                                            class="block text-base font-bold text-gray-700">Objek Wisata</label>
                                        <div class="relative">
                                            <div class="h-full w-10 flex justify-center items-center"
                                                style="position: absolute; background-color: rgb(51 65 85);">
                                                <i class="fa-solid fa-map-location-dot text-gray-400"></i>
                                            </div>
                                            <input type="text" name="tourist_attraction"
                                                id="edit_tourist_attraction"
                                                class="block mt-1 w-full rounded-sm border-slate-700 focus:ring-blue-300 focus:border-blue-300 shadow"
                                                style="padding-left: 3rem; border: 1px solid rgb(51 65 85)" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="edit_name" class="block text-base font-bold text-gray-700">Nama
                                            Pengelola</label>
                                        <div class="relative">
                                            <div class="h-full w-10 flex justify-center items-center"
                                                style="position: absolute; background-color: rgb(51 65 85);">
                                                <i class="fa-solid fa-user text-gray-400"></i>
                                            </div>
                                            <input type="text" name="name" id="edit_name"
                                                class="block mt-1 w-full rounded-sm border-slate-700 focus:ring-blue-300 focus:border-blue-300 shadow"
                                                style="padding-left: 3rem; border: 1px solid rgb(51 65 85)" required>
                                        </div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="edit_email"
                                            class="block text-base font-bold text-gray-700">Email</label>
                                        <div class="relative">
                                            <div class="h-full w-10 flex justify-center items-center"
                                                style="position: absolute; background-color: rgb(51 65 85);">
                                                <i class="fa-solid fa-envelope text-gray-400"></i>
                                            </div>
                                            <input type="email" name="email" id="edit_email"
                                                class="block mt-1 w-full rounded-sm border-slate-700 focus:ring-blue-300 focus:border-blue-300 shadow"
                                                style="padding-left: 3rem; border: 1px solid rgb(51 65 85)" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-end space-x-2">
                                    <button type="button" onclick="closeEditModal()"
                                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition duration-200">
                                        Batal
                                    </button>
                                    <button type="submit"
                                        class="px-4 py-2 text-white rounded-md transition duration-200"
                                        style="background-color: rgb(51 65 85)">
                                        Simpan
                                    </button>
                                </div>
                            </form>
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
</x-department-app-layout>
<script>
    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling.querySelector('i');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

<script>
    function openEditModal(adminId) {
        const modal = document.getElementById('editModal');
        const modalContent = modal.querySelector('div');

        // Ambil data admin yang akan diedit
        fetch(`/department/manage-admin/${adminId}/edit`)
            .then(response => response.json())
            .then(data => {
                // Isi form edit dengan data
                document.getElementById('edit_tourist_attraction').value = data.tourist_attraction;
                document.getElementById('edit_name').value = data.name;
                document.getElementById('edit_email').value = data.email;

                // Set form action
                document.getElementById('editForm').action = `/department/manage-admin/${adminId}`;

                // Tampilkan modal
                modal.style.display = 'flex';

                // Animasi masuk
                setTimeout(() => {
                    modalContent.style.transform = 'scale(1)';
                    modalContent.style.opacity = '1';
                }, 50);
            });
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        const modalContent = modal.querySelector('div');

        // Animasi keluar
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';

        // Sembunyikan modal setelah animasi
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    // Handler untuk menutup modal saat klik di luar modal
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    function confirmDelete(adminId) {
        if (confirm('Apakah Anda yakin ingin menghapus akun pengelola ini?')) {
            // Kirim request hapus
            fetch(`/department/manage-admin/${adminId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    if (response.ok) {
                        // Reload halaman atau hapus baris dari tabel
                        window.location.reload();
                    }
                });
        }
    }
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
