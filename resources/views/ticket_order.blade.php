<x-app-layout>
    <x-slot name="header">
        <header class="relative h-96 w-full"
            style="background-image: url('{{ asset('storage/' . $attraction->hero_image) }}'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black bg-opacity-15 z-0"></div>
            <div class="flex flex-col items-center justify-center h-full">
                <h2 class="font-black text-2xl md:text-4xl text-white z-10"
                    style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
                    Detail Pesanan Tiket {{ $attraction->tourist_attraction_name }}
                </h2>
            </div>
        </header>
    </x-slot>

    <div class="">
        <div class="mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h2 class="text-lg font-semibold mb-4">Data Pembelian Tiket</h2>
                @if ($ticket_order)
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full bg-white rounded shadow">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="px-4 py-2">ID Pesanan</th>
                                    <th class="px-4 py-2">Tanggal Pesan</th>
                                    <th class="px-4 py-2">Tanggal Kunjungan</th>
                                    <th class="px-4 py-2">Jumlah Pengunjung</th>
                                    <th class="px-4 py-2">Harga dan Jumlah Tiket</th>
                                    <th class="px-4 py-2">Total Harga</th>
                                    <th class="px-4 py-2">Bukti Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border px-4 py-2 text-center">{{ $ticket_order->id }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        {{ \Carbon\Carbon::parse($ticket_order->purchase_date)->format('d-m-Y') }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        {{ \Carbon\Carbon::parse($ticket_order->visit_date)->format('d-m-Y') }}</td>

                                    <td class="border px-4 py-2 text-center">{{ $ticket_order->visitor_count }}</td>
                                    <td class="border px-4 py-2">
                                        <ul class="list-disc pl-5">
                                            @if ($ticket_order->international_ticket_quantity > 0)
                                                <li>
                                                    Mancanegara:
                                                    Rp
                                                    {{ number_format(optional($ticket_order->electronicTicket)->ticket_price_international ?? 0, 0, ',', '.') }}
                                                    x
                                                    {{ $ticket_order->international_ticket_quantity }}
                                                </li>
                                            @endif
                                            @if ($ticket_order->adult_ticket_quantity > 0)
                                                <li>
                                                    Dewasa/Umum/Wisnus:
                                                    Rp
                                                    {{ number_format(optional($ticket_order->electronicTicket)->ticket_price_adult ?? 0, 0, ',', '.') }}
                                                    x
                                                    {{ $ticket_order->adult_ticket_quantity }}
                                                </li>
                                            @endif
                                            @if ($ticket_order->researcher_ticket_quantity > 0)
                                                <li>
                                                    Peneliti/Karyawisata/Tamu Daerah:
                                                    Rp
                                                    {{ number_format(optional($ticket_order->electronicTicket)->ticket_price_researcher ?? 0, 0, ',', '.') }}
                                                    x
                                                    {{ $ticket_order->researcher_ticket_quantity }}
                                                </li>
                                            @endif
                                            @if ($ticket_order->child_ticket_quantity > 0)
                                                <li>
                                                    Anak-anak/Siswa/Mahasiswa:
                                                    Rp
                                                    {{ number_format(optional($ticket_order->electronicTicket)->ticket_price_child ?? 0, 0, ',', '.') }}
                                                    x
                                                    {{ $ticket_order->child_ticket_quantity }}
                                                </li>
                                            @endif
                                        </ul>
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        Rp
                                        {{ number_format($ticket_order->total_price ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        @if ($ticket_order->payment_receipt)
                                            <div class="inline-block">
                                                <a href="{{ asset('storage/' . $ticket_order->payment_receipt) }}"
                                                    target="_blank" class="relative">
                                                    <img src="{{ asset('storage/' . $ticket_order->payment_receipt) }}"
                                                        alt="Bukti Pembayaran" class="w-20 mb-3 border border-black">
                                                    <form
                                                        action="{{ route('ticket_order.delete.payment', $ticket_order->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="">
                                                            <span
                                                                class="text-base text-white bg-red-500 hover:bg-red-700 p-2 rounded-md">Hapus</span>
                                                        </button>
                                                    </form>
                                                </a>
                                            </div>
                                        @else
                                            <form
                                                action="{{ route('ticket_order.upload.payment', $ticket_order->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="">
                                                    <!-- Upload Area -->
                                                    <div id="upload-area"
                                                        class="relative border border-dashed border-blue-500 rounded-lg p-4 text-center hover:bg-blue-200 hover:text-white transition cursor-pointer mb-3">
                                                        <i id="upload-icon"
                                                            class="fa-solid fa-upload {{ $ticket_order->payment_status === 'bayar_ditempat' ? 'text-gray-500' : 'text-blue-500 hover:text-white' }} text-2xl"></i>
                                                        <span id="file-name"
                                                            class="block {{ $ticket_order->payment_status === 'bayar_ditempat' ? 'text-gray-500' : 'text-blue-500 hover:text-white' }} font-semibold">Pilih
                                                            File</span>
                                                        <input type="file" name="payment_receipt" accept="image/*"
                                                            required class="absolute inset-0 opacity-0 cursor-pointer"
                                                            onchange="handleFileSelection(event)"
                                                            {{ $ticket_order->payment_status === 'bayar_ditempat' ? 'disabled' : '' }}>
                                                    </div>
                                                    <!-- Submit Button -->
                                                    <button id="submit-button" type="submit" class="hidden"
                                                        {{ $ticket_order->payment_status === 'bayar_ditempat' ? 'disabled' : '' }}>
                                                        <span
                                                            class="text-base text-white bg-blue-500 hover:bg-blue-700 p-2 rounded-md">Upload</span>
                                                    </button>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>Tidak ada pesanan tiket yang ditemukan.</p>
                @endif


                <div class="mt-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col justify-center items-center">
                            <div class="border border-gray-300 py-2 px-16 md:px-20 rounded-lg shadow-lg">
                                <h2 class="font-bold">Metode Pembayaran:</h2>
                                <ul class="list-disc pl-6">
                                    <li>Transfer Bank : {{ $bankName }}</li>
                                    <li>Nominal Pembayaran: Rp {{ number_format($totalPrice, 0, ',', '.') }}</li>
                                    <li>Nomor Rekening: {{ $accountNumber }}</li>
                                    <li>Nama Akun: {{ $accountHolderName }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="flex flex-col justify-center items-center">
                            <div>
                                <div class="mb-3">
                                    @if ($ticket_order->payment_status === 'belum_bayar')
                                        <p>Lakukan upload bukti pembayaran sebelum tenggat waktu berakhir:</p>
                                        <span class="text-green-500 font-bold" id="countdown"></span>
                                    @endif
                                </div>
                                <div class="">
                                    <p>Status Pembayaran:
                                        @switch($ticket_order->payment_status)
                                            @case('belum_bayar')
                                                <span class="text-red-400 font-bold">Belum Bayar</span>
                                            @break

                                            @case('menunggu')
                                                <span class="text-yellow-500 font-bold">Menunggu Konfirmasi</span>
                                            @break

                                            @case('sukses')
                                                <span class="text-green-500 font-bold">Sukses</span>
                                            @break

                                            @case('bayar_ditempat')
                                                <span class="text-orange-500 font-bold">Bayar Ditempat</span>
                                            @break

                                            @case('tidak_valid')
                                                <span class="text-red-600 font-bold">Tidak Valid</span>
                                            @break

                                            @default
                                                <span>{{ $ticket_order->payment_status }}</span>
                                        @endswitch
                                    </p>
                                </div>
                                <div class="mt-4">
                                    @if ($ticket_order->payment_status === 'sukses')
                                        <a href="{{ route('ticket.index', ['id' => $ticket_order->id]) }}"
                                            class="text-white bg-blue-500 hover:bg-blue-700 rounded-lg py-3 px-8 font-bold shadow-lg transition ease-in-out">
                                            Lihat Tiket Anda
                                            <span class="pl-2"><i class="fa-solid fa-arrow-right-long"></i></span>
                                        </a>
                                    @else
                                        <p class="text-red-500">*Tiket akan tersedia setelah
                                            pembayaran
                                            dikonfirmasi</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </div>

    <script>
        const countdownElement = document.getElementById('countdown');
        const paymentStatus = '{{ $ticket_order->payment_status }}';
        const ticketOrderId = '{{ $ticket_order->id }}'; // Ambil ID pesanan tiket

        // Ambil purchase_date dan valid_until dari database
        const purchaseDateUTC = new Date('{{ $ticket_order->purchase_date }} UTC');
        const validUntilUTC = new Date('{{ $ticket_order->valid_until }} UTC');

        if (paymentStatus === 'belum_bayar') {
            const countdown = setInterval(() => {
                const now = new Date();
                const distance = validUntilUTC - now;

                if (distance < 0) {
                    clearInterval(countdown);
                    countdownElement.innerHTML = "Waktu habis. Pembayaran tidak valid.";

                    // Kirim permintaan AJAX untuk memperbarui status pembayaran
                    fetch(`/ticket-orders/${ticketOrderId}/update-status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Pastikan untuk menyertakan token CSRF
                            },
                            body: JSON.stringify({})
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                console.log("Status pembayaran berhasil diperbarui menjadi tidak valid.");
                                // Anda bisa memperbarui tampilan status pembayaran di sini jika perlu
                                // Misalnya, Anda bisa memuat ulang bagian status pembayaran
                                location.reload(); // Memuat ulang halaman untuk memperbarui status
                            }
                        })
                        .catch(error => console.error('Error:', error));
                } else {
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    countdownElement.innerHTML =
                        `${hours} jam ${minutes} menit ${seconds} detik`;
                }
            }, 1000);
        } else {
            countdownElement.innerHTML = "Waktu habis. Pembayaran tidak valid.";
        }
    </script>

    <script>
        function handleFileSelection(event) {
            const fileInput = event.target;
            const fileName = fileInput.files[0]?.name || "Pilih File";

            // Update the file name display
            document.getElementById("file-name").textContent = fileName;

            // Hide the upload icon if a file is selected
            const uploadIcon = document.getElementById("upload-icon");
            if (fileInput.files[0]) {
                uploadIcon.style.display = "none"; // Hide the upload icon
            } else {
                uploadIcon.style.display = "block"; // Show the upload icon if no file selected
            }

            // Show the submit button only if a file is selected
            const submitButton = document.getElementById("submit-button");
            submitButton.classList.toggle("hidden", !fileInput.files[0]);
        }
    </script>

</x-app-layout>
