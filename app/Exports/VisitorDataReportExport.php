<?php

namespace App\Exports;

use App\Models\TicketOrder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class VisitorDataReportExport implements FromCollection, WithHeadings, WithStyles
{
    protected $visitorData;

    public function __construct($visitorData)
    {
        $this->visitorData = $visitorData;
    }

    public function collection()
    {
        return collect($this->visitorData);
    }

    public function headings(): array
    {
        return [
            'Objek Wisata',
            'Jumlah Pengunjung',
            'Mancanegara Lk',
            'Mancanegara Pr',
            'Dewasa/Umum/Wisnus Lk',
            'Dewasa/Umum/Wisnus Pr',
            'Peneliti/Karyawisata/Tamu Daerah Lk',
            'Peneliti/Karyawisata/Tamu Daerah Pr',
            'Anak-Anak/Siswa/Mahasiswa Lk',
            'Anak-Anak/Siswa/Mahasiswa Pr',
        ];
    }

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
}
