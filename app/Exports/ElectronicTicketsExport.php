<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class ElectronicTicketsExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    WithColumnFormatting
{
    protected $tickets;

    public function __construct($tickets)
    {
        $this->tickets = $tickets;
    }

    public function collection()
    {
        return $this->tickets;
    }

    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Tanggal Pembelian',
            'Tanggal Kunjungan',
            'Jumlah Pengunjung',
            'Wisatawan Mancanegara',
            'Wisatawan Dewasa/Umum/Wisnus',
            'Wisatawan Peneliti/Karyawisata/Tamu Daerah',
            'Wisatawan Anak-anak/Siswa/Mahasiswa',
            'Total Harga',
            'Opsi Pembayaran',
            'Status Pembayaran'
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->id,
            \Carbon\Carbon::parse($ticket->purchase_date)
            ->setTimezone('Asia/Makassar')
            ->format('d-m-Y H:i:s'),
            \Carbon\Carbon::parse($ticket->visit_date)
            ->setTimezone('Asia/Makassar')
            ->format('d-m-Y'),
            $ticket->visitor_count,
            $ticket->international_ticket_quantity,
            $ticket->adult_ticket_quantity,
            $ticket->researcher_ticket_quantity,
            $ticket->child_ticket_quantity,
            // Tambahkan 'Rp ' di depan total harga
            'Rp ' . number_format($ticket->total_price, 0, ',', '.'),
            $this->mapPaymentOption($ticket->payment_option),
            $this->mapPaymentStatus($ticket->payment_status),
        ];
    }

    // Styling header
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => Color::COLOR_WHITE]
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['argb' => '2E8B57']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                ]
            ]
        ];
    }

    // Format kolom untuk total harga
    public function columnFormats(): array
    {
        return [
            // Kolom Total Harga (indeks 8)
            'I' => NumberFormat::FORMAT_TEXT
        ];
    }

    // Tambahan method untuk menerjemahkan opsi pembayaran
    private function mapPaymentOption($option)
    {
        switch ($option) {
            case 'bayar_sekarang':
                return 'Bayar Sekarang';
            case 'bayar_nanti':
                return 'Bayar Nanti';
            default:
                return $option;
        }
    }
   
    private function mapPaymentStatus($status)
    {
        switch ($status) {
            case 'belum_bayar':
                return 'Belum Bayar';
            case 'menunggu':
                return 'Menunggu Konfirmasi';
            case 'sukses':
                return 'Pembayaran Sukses';
            default:
                return $status;
        }
    }
}