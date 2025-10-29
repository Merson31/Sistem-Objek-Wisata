<?php

namespace App\Exports;

use App\Models\TicketOrder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VisitorDataExport implements FromCollection, WithHeadings, WithStyles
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
            'Periode',
            'Jumlah Pengunjung',
            'Mancanegara',
            'Dewasa/Umum/Wisnus',
            'Peneliti/Karyawisata/Tamu Daerah',
            'Anak-Anak/Siswa/Mahasiswa',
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
