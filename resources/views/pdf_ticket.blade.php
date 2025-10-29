<!DOCTYPE html>
<html>

<head>
    <title>Ticket Wisata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* background-color: #f3f4f6; */
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px 15px;
        }

        .ticket-code {
            font-size: 16px;
            font-weight: 600;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="ticket-wrapper"
            style="background-color: white; border: 2px solid red; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); margin: 10px;">
            <div
                style="display: table; width: 100%; border-bottom: 1px solid black; padding-top: 12px; padding-bottom: 8px; padding-right: 12px;">
                <div style="display: table-row;">
                    <div style="display: table-cell; width: 50%; text-align: left; vertical-align: middle;">
                        <div style="display: inline-block; vertical-align: middle;">
                            <img src="{{ public_path('images/2.png') }}" alt="Logo"
                                style="width: 80px; height: auto; vertical-align: middle; margin-right: 15px;">
                            <span class="logo-title"
                                style="vertical-align: middle; display: inline-block; font-weight:600; font-size: 20px;">TorutDestination.com</span>
                        </div>
                    </div>
                    <div style="display: table-cell; width: 50%; text-align: right; vertical-align: middle;">
                        <div class="ticket-code" style="display: inline-block;">
                            Kode Tiket: {{ $ticketOrder->id }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="ticket-content" style="display: table; width: 100%; padding-left: 25px; padding-right: 25px;">
                <div style="display: table-row;">
                    <div style="display: table-cell; width: 70%; vertical-align: middle;">
                        <div class="ticket-details" style="line-height: 0.5;">
                            <h4>Nama Pemesan: {{ $ticketOrder->user->name }}</h4>

                            <h4>Objek Wisata: {{ $ticketOrder->touristAttraction->tourist_attraction_name }}</h4>

                            <h4>Kategori Tiket:</h4>
                        </div>

                        <ul style="list-style-type: disc; line-height: 1.8; margin-top: -12px;">
                            @if ($ticketOrder->international_ticket_quantity > 0)
                                <li>Mancanegara: <b>{{ $ticketOrder->international_ticket_quantity }} Orang</b></li>
                            @endif
                            @if ($ticketOrder->adult_ticket_quantity > 0)
                                <li>Dewasa/Umum/Wisnus: <b>{{ $ticketOrder->adult_ticket_quantity }} Orang</b></li>
                            @endif
                            @if ($ticketOrder->researcher_ticket_quantity > 0)
                                <li>Peneliti/Karyawisata/Tamu Daerah:
                                    <b>{{ $ticketOrder->researcher_ticket_quantity }} Orang</b>
                                </li>
                            @endif
                            @if ($ticketOrder->child_ticket_quantity > 0)
                                <li>Anak-Anak/Siswa/Mahasiswa: <b>{{ $ticketOrder->child_ticket_quantity }} Orang</b>
                                </li>
                            @endif
                        </ul>

                        <h4 style="margin-top: -8px;">Tanggal Kunjungan: {{ $ticketOrder->visit_date }}</h4>
                    </div>
                    <div style="display: table-cell; width: 30%; text-align: center; vertical-align: middle;">
                        <div class="qr-code-section">
                            <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" alt="QR Code Pembayaran"
                                style="width: 150px; height: 150px;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="warning-section"
                style="display: table; width: 100%; background-color: #fee2e2; padding-left: 10px; padding-right: 10px; color: #7f1d1d; border-radius: 8px;">
                <div style="display: table-row">
                    <div style="display: table-cell; width: 5%; vertical-align: middle;">
                        <img src="{{ $warningIconBase64 }}" alt="Warning" style="width: 24px; height: 24px;">
                    </div>

                    <div class="display: table-cell; width: 95%; vertical-align: middle;">
                        <p style="font-size: 14px;">
                            Tunjukkan tiket ini saat masuk ke lokasi wisata. Tiket berlaku hanya pada tanggal yang
                            tertera.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
