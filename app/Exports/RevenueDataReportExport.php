<?php

namespace App\Exports;

use App\Models\TicketOrder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class RevenueDataReportExport implements FromCollection, WithHeadings, WithStyles
{
    protected $revenueData;

    public function __construct($revenueData)
    {
        $this->revenueData = $revenueData;
    }

    public function collection()
    {
        return collect($this->revenueData);
    }

    public function headings(): array
    {
        return [
            'Objek Wisata',
            'Jumlah Pendapatan',
            'Retribusi Yayasan',
            'Retribusi Pemerintah Daerah',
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
