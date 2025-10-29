<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ElectronicTicket;
use App\Models\TouristAttraction;
use App\Exports\RevenueDataExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ElectronicTicketsExport; 

class RevenueController extends Controller
{   
    public function index(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);
        $period = $request->input('ticket_stats_period', 'daily');

        // Periode untuk Ticket Stats
        $ticketStatsPeriod = $request->input('ticket_stats_period', 'daily');

        $today = Carbon::today();

        $getDateRange = function($period, $today) {
            switch ($period) {
                case 'monthly':
                    $startDate = $today->copy()->startOfMonth();
                    $endDate = $today->copy()->endOfMonth();
                    break;
                case 'yearly':
                    $startDate = $today->copy()->startOfYear();
                    $endDate = $today->copy()->endOfYear();
                    break;
                case 'daily':
                default:
                    $startDate = $today->copy()->startOfDay();
                    $endDate = $today->copy()->endOfDay();
                    break;
            }
            return [$startDate, $endDate];
        };

        // Rentang waktu untuk ticket stats
        list($ticketStatsStartDate, $ticketStatsEndDate) = $getDateRange($ticketStatsPeriod, $today);

        // Dapatkan stats untuk ticket
        $formattedStats = [
            'daily' => $this->getTicketStats ($adminID, 'daily'),
            'monthly' => $this->getTicketStats($adminID, 'monthly'),
            'yearly' => $this->getTicketStats($adminID, 'yearly')
        ];

         // Ambil data pendapatan
        $revenueData = $this->getRevenueData($adminID, $period);

        return view('admin.manage_revenue', [
            'admin' => $admin, 
            'formattedStats' => $formattedStats,
            'revenueData' => $revenueData,
        ]);
    }

    private function getRevenueData($adminID, $period)
    {
        $today = Carbon::today();

        // Ambil tanggal paling awal dari data pendapatan
        $earliestDate = DB::table('ticket_orders')
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->min('visit_date');

        // Jika tidak ada data, kembalikan array kosong
        if (!$earliestDate) {
            return [];
        }

        // Konversi ke Carbon
        $startDate = Carbon::parse($earliestDate);

        // Ambil semua data dari tanggal paling awal hingga hari ini
        $revenueData = DB::table('ticket_orders')
            ->select(
                'visit_date',
                DB::raw('SUM(total_price) as total_revenue'),
                DB::raw('SUM(foundation_revenue) as foundation_revenue'),
                DB::raw('SUM(government_revenue) as government_revenue')
            )
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->whereBetween('visit_date', [$startDate, $today])
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'asc')
            ->get();

        // Format data untuk ditampilkan di view
        $formattedData = [];
        foreach ($revenueData as $data) {
            $date = Carbon::parse($data->visit_date);
            $formattedPeriod = $date->format('Y-m-d'); // Format default YYYY-MM-DD

            // Akumulasi data berdasarkan periode
            if (!isset($formattedData[$formattedPeriod])) {
                $formattedData[$formattedPeriod] = [
                    'period' => $formattedPeriod,
                    'total_revenue' => 0,
                    'foundation_revenue' => 0,
                    'government_revenue' => 0,
                ];
            }

            $formattedData[$formattedPeriod]['total_revenue'] += $data->total_revenue;
            $formattedData[$formattedPeriod]['foundation_revenue'] += $data->foundation_revenue;
            $formattedData[$formattedPeriod]['government_revenue'] += $data->government_revenue;
        }

        // Jika periode bulanan atau tahunan, kita perlu mengelompokkan data
        if ($period === 'monthly' || $period === 'yearly') {
            $groupedData = [];
            foreach ($formattedData as $item) {
                $date = Carbon::parse($item['period']);
                if ($period === 'monthly') {
                    $key = $date->format('Y-m'); // Format bulanan YYYY-MM
                } else {
                    $key = $date->format('Y'); // Format tahunan YYYY
                }

                if (!isset($groupedData[$key])) {
                    $groupedData[$key] = [
                        'period' => $key,
                        'total_revenue' => 0,
                        'foundation_revenue' => 0,
                        'government_revenue' => 0,
                    ];
                }

                $groupedData[$key]['total_revenue'] += $item['total_revenue'];
                $groupedData[$key]['foundation_revenue'] += $item['foundation_revenue'];
                $groupedData[$key]['government_revenue'] += $item['government_revenue'];
            }
            return array_values($groupedData); // Kembalikan data yang terformat
        }

        return array_values($formattedData); // Kembalikan data harian
    }

    public function exportRevenueData(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $period = $request->input('period', 'daily'); // Menggunakan input() untuk mendapatkan parameter
    
        // Ambil semua data pengunjung
        $revenueData = $this->getRevenueData($adminID, $period);
    
        return Excel::download(new RevenueDataExport($revenueData), 'revenue_data.xlsx');
    }

    public function getTicketStats($adminID, $period)
    {
        $today = Carbon::today();

        // Tentukan rentang waktu berdasarkan periode
        switch ($period) {
            case 'daily':
                $startDate = $today->copy()->subDays(6);
                $groupFormat = 'DATE(visit_date)';
                $dateFormat = 'Y-m-d';
                break;
            case 'monthly':
                $startDate = $today->copy()->subMonths(5);
                $groupFormat = 'DATE_FORMAT(visit_date, "%Y-%m")';
                $dateFormat = 'Y-m';
                break;
            case 'yearly':
                $startDate = $today->copy()->subYears(5);
                $groupFormat = 'YEAR(visit_date)';
                $dateFormat = 'Y';
                break;
            default:
                throw new \InvalidArgumentException('Invalid period');
        }

        $ticketData = DB::table('ticket_orders')
            ->select(
                DB::raw("{$groupFormat} as period"),
                DB::raw('SUM(total_price) as total_prices')
            )
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->whereBetween('visit_date', [$startDate, $today])
            ->groupBy('period')
            ->orderBy('period', 'asc')
            ->get()
            ->keyBy('period');

        $formattedStats = [
            'dates' => [],
            'counts' => []
        ];

        $currentDate = $startDate->copy();
        while ($currentDate->lte($today)) {
            $formattedPeriod = $currentDate->format($dateFormat);
            $formattedStats['dates'][] = $formattedPeriod;
            $formattedStats['counts'][] = $ticketData->get($formattedPeriod)->total_prices ?? 0;

            // Increment berdasarkan periode
            if ($period === 'daily') {
                $currentDate->addDay();
            } elseif ($period === 'monthly') {
                $currentDate->addMonth();
            } else {
                $currentDate->addYear();
            }
        }

        return $formattedStats; 
    }  

    
}
