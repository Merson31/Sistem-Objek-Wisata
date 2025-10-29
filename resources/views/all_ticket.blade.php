<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-4xl text-white" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);">
            {{ __('Tiket Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if ($userTickets->isEmpty())
                        <p class="text-gray-500">Belum ada tiket yang dipesan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Objek Wisata
                                        </th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Kunjungan
                                        </th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah Pengunjung
                                        </th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total Harga
                                        </th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status Pembayaran
                                        </th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($userTickets as $ticket)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $ticket->electronicTicket->touristAttraction->tourist_attraction_name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $ticket->visit_date }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $ticket->visitor_count }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                Rp {{ number_format($ticket->total_price, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @switch($ticket->payment_status)
                                                    @case('belum_bayar')
                                                        <span class="text-red-400 font-bold">Belum Bayar</span><br>
                                                        <span id="countdown" class="text-green-500 font-bold"></span>
                                                    @break

                                                    @case('menunggu')
                                                        <span class="text-yellow-500 font-bold">Menunggu Konfirmasi</span>
                                                    @break

                                                    @case('sukses')
                                                        <span class="text-green-500 font-bold">Pembayaran Sukses</span>
                                                    @break

                                                    @case('bayar_ditempat')
                                                        <span class="text-orange-500 font-bold">Bayar Ditempat</span>
                                                    @break

                                                    @case('tidak_valid')
                                                        <span class="text-red-600 font-bold">Pembayaran Tidak Valid</span>
                                                    @break

                                                    @default
                                                        <span>{{ $ticket->payment_status }}</span>
                                                @endswitch
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap flex gap-x-2">
                                                <a href="{{ route('ticket_order.index', ['id' => $ticket->id]) }}"
                                                    class="flex justify-center border bg-blue-400 text-white p-2 hover:bg-blue-500 hover:cursor-pointer rounded-lg">Lihat
                                                    Detail</a>
                                                <form action="{{ route('ticket.my_ticket.delete', $ticket->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="flex justify-center border bg-red-400 text-white py-2 px-6 hover:bg-red-500 hover:cursor-pointer rounded-lg">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
