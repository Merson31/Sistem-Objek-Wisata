<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Exports\VisitorDataExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

        $formattedStats = [
            'daily' => $this->getVisitorStats($adminID, 'daily'),
            'monthly' => $this->getVisitorStats($adminID, 'monthly'),
            'yearly' => $this->getVisitorStats($adminID, 'yearly')
        ];

        $visitorCategories = $this->getVisitorCategories($adminID);
        $visitorData = $this->getVisitorData($adminID, 'daily');
        $visitorStatsByCountry = $this->getVisitorStatsByCountry($adminID, 'daily'); // Ganti 'daily' sesuai kebutuhan

        return view('admin.manage_visitor', compact('admin', 'formattedStats', 'visitorCategories', 'visitorData', 'visitorStatsByCountry'));
    }

    private function getVisitorData($adminID, $period, $perPage = 10)
    {
        $today = Carbon::today();

        // Ambil tanggal paling awal dari data pengunjung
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

        // Set the group format and date format based on the selected period
        switch ($period) {
            case 'daily':
                $groupFormat = 'DATE(visit_date)';
                $dateFormat = 'Y-m-d';
                break;
            case 'monthly':
                $groupFormat = 'DATE_FORMAT(visit_date, "%Y-%m")';
                $dateFormat = 'Y-m';
                break;
            case 'yearly':
                $groupFormat = 'YEAR(visit_date)';
                $dateFormat = 'Y';
                break;
            default:
                throw new \InvalidArgumentException('Invalid period');
        }

        $visitorData = DB::table('ticket_orders')
            ->select(
                DB::raw("{$groupFormat} as period"),
                DB::raw('SUM(visitor_count) as total_visitors'),
                DB::raw('SUM(international_ticket_quantity) as international_visitors'),
                DB::raw('SUM(adult_ticket_quantity) as adult_visitors'),
                DB::raw('SUM(researcher_ticket_quantity) as researcher_visitors'),
                DB::raw('SUM(child_ticket_quantity) as child_visitors'),
                DB::raw('SUM(male_international_ticket_quantity) as male_international_visitors'),
                DB::raw('SUM(female_international_ticket_quantity) as female_international_visitors'),
                DB::raw('SUM(male_adult_ticket_quantity) as male_adult_visitors'),
                DB::raw('SUM(female_adult_ticket_quantity) as female_adult_visitors'),
                DB::raw('SUM(male_researcher_ticket_quantity) as male_researcher_visitors'),
                DB::raw('SUM(female_researcher_ticket_quantity) as female_researcher_visitors'),
                DB::raw('SUM(male_child_ticket_quantity) as male_child_visitors'),
                DB::raw('SUM(female_child_ticket_quantity) as female_child_visitors')
            )
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->whereBetween('visit_date', [$startDate, $today])
            ->groupBy('period')
            ->orderBy('period', 'asc')
            ->paginate($perPage); // Menggunakan paginate

        // Format data untuk ditampilkan di view
        $formattedData = [];
        foreach ($visitorData as $data) {
            $formattedData[] = [
                'period' => $data->period,
                'total_visitors' => $data->total_visitors,
                'international_visitors' => $data->international_visitors,
                'adult_visitors' => $data->adult_visitors,
                'researcher_visitors' => $data->researcher_visitors,
                'child_visitors' => $data->child_visitors,
                'male_international_visitors' => $data->male_international_visitors,
                'female_international_visitors' => $data->female_international_visitors,
                'male_adult_visitors' => $data->male_adult_visitors,
                'female_adult_visitors' => $data->female_adult_visitors,
                'male_researcher_visitors' => $data->male_researcher_visitors,
                'female_researcher_visitors' => $data->female_researcher_visitors,
                'male_child_visitors' => $data->male_child_visitors,
                'female_child_visitors' => $data->female_child_visitors,
            ];
        }

        return $formattedData;
    }

    public function getVisitorDataAjax(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $period = $request->query('period', 'daily'); // Default ke harian jika tidak ada parameter
        $perPage = $request->query('perPage', 10); // Ambil jumlah data per halaman dari query

        $visitorData = $this->getVisitorData($adminID, $period, $perPage);

        return response()->json($visitorData);
    }

    public function exportVisitorData(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $period = $request->input('period', 'daily'); // Menggunakan input() untuk mendapatkan parameter
    
        // Ambil semua data pengunjung
        $visitorData = $this->getVisitorData($adminID, $period);
    
        return Excel::download(new VisitorDataExport($visitorData), 'visitor_data.xlsx');
    }


    private function getVisitorStats($adminID, $period)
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

        $visitorData = DB::table('ticket_orders')
            ->select(
                DB::raw("{$groupFormat} as period"),
                DB::raw('SUM(visitor_count) as total_visitors')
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
            $formattedStats['counts'][] = $visitorData->get($formattedPeriod)->total_visitors ?? 0;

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

    private function getVisitorCategories($adminID)
    {
        $today = Carbon::today();
        $startDate = $today->copy()->subYear(); // Ambil data 1 tahun terakhir

        $categoriesData = [
            'daily' => $this->getVisitorCategoriesByPeriod($adminID, 'daily', $startDate, $today),
            'monthly' => $this->getVisitorCategoriesByPeriod($adminID, 'monthly', $startDate, $today),
            'yearly' => $this->getVisitorCategoriesByPeriod($adminID, 'yearly', $startDate, $today)
        ];

        return $categoriesData;
    }

    private function getVisitorCategoriesByPeriod($adminID, $period, $startDate, $today)
    {
        switch ($period) {
            case 'daily':
                $groupFormat = 'DATE(visit_date)';
                $dateFormat = 'Y-m-d';
                break;
            case 'monthly':
                $groupFormat = 'DATE_FORMAT(visit_date, "%Y-%m")';
                $dateFormat = 'Y-m';
                break;
            case 'yearly':
                $groupFormat = 'YEAR(visit_date)';
                $dateFormat = 'Y';
                break;
            default:
                throw new \InvalidArgumentException('Invalid period');
        }

        $categoriesData = DB::table('ticket_orders')
            ->select(
                DB::raw("{$groupFormat} as period"),
                DB::raw('SUM(international_ticket_quantity) as international_visitors'),
                DB::raw('SUM(adult_ticket_quantity) as adult_visitors'),
                DB::raw('SUM(researcher_ticket_quantity) as researcher_visitors'),
                DB::raw('SUM(child_ticket_quantity) as child_visitors'),
                DB::raw('SUM(male_international_ticket_quantity) as male_international_visitors'),
                DB::raw('SUM(female_international_ticket_quantity) as female_international_visitors'),
                DB::raw('SUM(male_adult_ticket_quantity) as male_adult_visitors'),
                DB::raw('SUM(female_adult_ticket_quantity) as female_adult_visitors'),
                DB::raw('SUM(male_researcher_ticket_quantity) as male_researcher_visitors'),
                DB::raw('SUM(female_researcher_ticket_quantity) as female_researcher_visitors'),
                DB::raw('SUM(male_child_ticket_quantity) as male_child_visitors'),
                DB::raw('SUM(female_child_ticket_quantity) as female_child_visitors')
            )
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->whereBetween('visit_date', [$startDate, $today])
            ->groupBy('period')
            ->orderBy('period', 'asc')
            ->get()
            ->keyBy('period');

        $formattedCategories = [
            'dates' => [],
            'international_visitors' => [],
            'adult_visitors' => [],
            'researcher_visitors' => [],
            'child_visitors' => [],
            'male_international_visitors' => [],
            'female_international_visitors' => [],
            'male_adult_visitors' => [],
            'female_adult_visitors' => [],
            'male_researcher_visitors' => [],
            'female_researcher_visitors' => [],
            'male_child_visitors' => [],
            'female_child_visitors' => [],
        ];

        $currentDate = $startDate->copy();
        while ($currentDate->lte($today)) {
            $formattedPeriod = $currentDate->format($dateFormat);
            $formattedCategories['dates'][] = $formattedPeriod;

            $periodData = $categoriesData->get($formattedPeriod);
            $formattedCategories['international_visitors'][] = $periodData ? $periodData->international_visitors : 0;
            $formattedCategories['adult_visitors'][] = $periodData ? $periodData->adult_visitors : 0;
            $formattedCategories['researcher_visitors'][] = $periodData ? $periodData->researcher_visitors : 0;
            $formattedCategories['child_visitors'][] = $periodData ? $periodData->child_visitors : 0;
            $formattedCategories['male_international_visitors'][] = $periodData ? $periodData->male_international_visitors : 0;
            $formattedCategories['female_international_visitors'][] = $periodData ? $periodData->female_international_visitors : 0;
            $formattedCategories['male_adult_visitors'][] = $periodData ? $periodData->male_adult_visitors : 0;
            $formattedCategories['female_adult_visitors'][] = $periodData ? $periodData->female_adult_visitors : 0;
            $formattedCategories['male_researcher_visitors'][] = $periodData ? $periodData->male_researcher_visitors : 0;
            $formattedCategories['female_researcher_visitors'][] = $periodData ? $periodData->female_researcher_visitors : 0;
            $formattedCategories['male_child_visitors'][] = $periodData ? $periodData->male_child_visitors : 0;
            $formattedCategories['female_child_visitors'][] = $periodData ? $periodData->female_child_visitors : 0;

            // Increment berdasarkan periode
            if ($period === 'daily') {
                $currentDate->addDay();
            } elseif ($period === 'monthly') {
                $currentDate->addMonth();
            } else {
                $currentDate->addYear();
            }
        }

        return $formattedCategories;
    }

    private function getVisitorStatsByCountry($adminID, $period)
    {
        $today = Carbon::today();
        $startDate = $this->getStartDateByPeriod($period);

        return DB::table('ticket_orders')
            ->select('international_visitor_country', DB::raw('SUM(international_ticket_quantity) as total_visitors'))
            ->where('admin_id', $adminID)
            ->where('payment_status', 'sukses')
            ->whereBetween('visit_date', [$startDate, $today])
            ->groupBy('international_visitor_country')
            ->orderBy('total_visitors', 'desc')
            ->get();
    }

    private function getStartDateByPeriod($period)
    {
        $today = Carbon::today();
        switch ($period) {
            case 'daily':
                return $today->copy()->startOfDay(); // Ambil hari ini
            case 'monthly':
                return $today->copy()->startOfMonth(); // Ambil awal bulan ini
            case 'yearly':
                return $today->copy()->startOfYear(); // Ambil awal tahun ini
            default:
                throw new \InvalidArgumentException('Invalid period');
        }
    }

    public function getVisitorStatsByCountryAjax(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $period = $request->query('period', 'daily'); // Default ke harian jika tidak ada parameter

        $visitorStatsByCountry = $this->getVisitorStatsByCountry($adminID, $period);

        return response()->json($visitorStatsByCountry);
    }
}
