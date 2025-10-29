<?php

namespace App\Http\Controllers\Department;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VisitorDataReportExport;

class VisitReportController extends Controller
{
    public function index(Request $request)
    {
        $dataPeriod = $request->input('data_period', 'daily');
        $visitorPeriod = $request->input('visitor_period', 'daily');
        $categoryPeriod = $request->input('category_period', 'daily');
        $countryPeriod = $request->input('country_period', 'daily');

        $tableDataRange = $this->getTableDateRange($dataPeriod);
        $visitorDates = $this->getDateRange($visitorPeriod);
        $categoryDates = $this->getDateRange($categoryPeriod);

        $tableTicketOrders = TicketOrder::whereBetween('visit_date', [$tableDataRange['start'], $tableDataRange['end']])
            ->where('payment_status', 'sukses')
            ->get();

        $ticketOrders = TicketOrder::whereBetween('visit_date', [$visitorDates['start'], $visitorDates['end']])
            ->where('payment_status', 'sukses')
            ->get();

        
        $touristAttractions = TouristAttraction::all();

        $dataCategories = [
            'international' => [],
            'adult' => [],
            'researcher' => [],
            'child' => [],
            'male_international' => [],
            'female_international' => [],
            'male_adult' => [],
            'female_adult' => [],
            'male_researcher' => [],
            'female_researcher' => [],
            'male_child' => [],
            'female_child' => [],
        ];

        $visitorCount = $tableTicketOrders->sum('visitor_count');

        $visitorLabels = [];
        $categoryLabels = [];
        $dataVisitor = [];

        $this->generateVisitorData($ticketOrders, $visitorPeriod, $visitorLabels, $dataVisitor);
        $this->generateCategoryData($ticketOrders, $categoryPeriod, $categoryLabels, $dataCategories);
        
        
        $countryVisitorData = $this->getCountryVisitorData($countryPeriod);
        $countryVisitorData = $this->getCountryVisitorData($countryPeriod);
        
        
        $countryLabels = $countryVisitorData->pluck('international_visitor_country')->toArray();
        $countryData = $countryVisitorData->pluck('total_visitors')->toArray();

        
        $tableVisitorData = [];
        foreach ($touristAttractions as $attraction) {
           
            $attractionOrders = $tableTicketOrders->where('electronic_ticket_id', $attraction->id);

           
            $visitorCount = $this->calculateVisitorCount($attractionOrders);

            $tableVisitorData[] = [
                'tourist_attraction_name' => $attraction->tourist_attraction_name,
                'visitor_count' => $visitorCount['total'],
                'international_ticket_quantity' => $visitorCount['international'],
                'adult_ticket_quantity' => $visitorCount['adult'],
                'researcher_ticket_quantity' => $visitorCount['researcher'],
                'child_ticket_quantity' => $visitorCount['child'],
                'male_international_ticket_quantity' => $visitorCount['male_international'],
                'female_international_ticket_quantity' => $visitorCount['female_international'],
                'male_adult_ticket_quantity' => $visitorCount['male_adult'],
                'female_adult_ticket_quantity' => $visitorCount['female_adult'],
                'male_researcher_ticket_quantity' => $visitorCount['male_researcher'],
                'female_researcher_ticket_quantity' => $visitorCount['female_researcher'],
                'male_child_ticket_quantity' => $visitorCount['male_child'],
                'female_child_ticket_quantity' => $visitorCount['female_child'],
            ];
        }

        $totalVisitorCount = 0;
        $totalInternational = 0;
        $totalAdult = 0;
        $totalResearcher = 0;
        $totalChild = 0;
        $totalMaleInternational = 0;
        $totalFemaleInternational = 0;
        $totalMaleAdult = 0;
        $totalFemaleAdult = 0;
        $totalMaleResearcher = 0;
        $totalFemaleResearcher = 0;
        $totalMaleChild = 0;
        $totalFemaleChild = 0;

        foreach ($tableVisitorData as $data) {
            $totalVisitorCount += $data['visitor_count'];
            $totalInternational += $data['international_ticket_quantity'];
            $totalAdult += $data['adult_ticket_quantity'];
            $totalResearcher += $data['researcher_ticket_quantity'];
            $totalChild += $data['child_ticket_quantity'];
            $totalMaleInternational += $data['male_international_ticket_quantity'];
            $totalFemaleInternational += $data['female_international_ticket_quantity'];
            $totalMaleAdult += $data['male_adult_ticket_quantity'];
            $totalFemaleAdult += $data['female_adult_ticket_quantity'];
            $totalMaleResearcher += $data['male_researcher_ticket_quantity'];
            $totalFemaleResearcher += $data['female_researcher_ticket_quantity'];
            $totalMaleChild += $data['male_child_ticket_quantity'];
            $totalFemaleChild += $data['female_child_ticket_quantity'];
        }

        return view('department.visit_report', compact(
            'visitorCount', 
            'visitorLabels', 
            'categoryLabels', 
            'dataVisitor', 
            'dataCategories', 
            'dataPeriod', 
            'visitorPeriod', 
            'categoryPeriod',
            'countryPeriod', 
            'tableVisitorData', 
            'totalVisitorCount', 
            'totalInternational', 
            'totalAdult', 
            'totalResearcher', 
            'totalChild',
            'totalMaleInternational',
            'totalFemaleInternational',
            'totalMaleAdult',
            'totalFemaleAdult',
            'totalMaleResearcher',
            'totalFemaleResearcher',
            'totalMaleChild',
            'totalFemaleChild',
            'countryVisitorData',
            'countryLabels',
            'countryData',
        ));
    }  

    public function exportVisitorDataReport(Request $request)
    {
        
        $dataPeriod = $request->input('data_period', 'daily');

       
        $tableDataRange = $this->getTableDateRange($dataPeriod);

        
        $tableTicketOrders = TicketOrder::whereBetween('visit_date', [$tableDataRange['start'], $tableDataRange['end']])
            ->where('payment_status', 'sukses')
            ->get();

    
        $touristAttractions = TouristAttraction::all();

       
        $visitorData = [];
        $totalVisitorCount = 0;
        $totalInternational = 0;
        $totalAdult = 0;
        $totalResearcher = 0;
        $totalChild = 0;
        $totalMaleInternational = 0;
        $totalFemaleInternational = 0;
        $totalMaleAdult = 0;
        $totalFemaleAdult = 0;
        $totalMaleResearcher = 0;
        $totalFemaleResearcher = 0;
        $totalMaleChild = 0;
        $totalFemaleChild = 0;

        foreach ($touristAttractions as $attraction) {
            
            $attractionOrders = $tableTicketOrders->where('electronic_ticket_id', $attraction->id);

      
            $visitorCount = $this->calculateVisitorCount($attractionOrders);

           
            $totalVisitorCount += $visitorCount['total'];
            $totalInternational += $visitorCount['international'];
            $totalAdult += $visitorCount['adult'];
            $totalResearcher += $visitorCount['researcher'];
            $totalChild += $visitorCount['child'];
            $totalMaleInternational += $visitorCount['male_international'];
            $totalFemaleInternational += $visitorCount['female_international'];
            $totalMaleAdult += $visitorCount['male_adult'];
            $totalFemaleAdult += $visitorCount['female_adult'];
            $totalMaleResearcher += $visitorCount['male_researcher'];
            $totalFemaleResearcher += $visitorCount['female_researcher'];
            $totalMaleChild += $visitorCount['male_child'];
            $totalFemaleChild += $visitorCount['female_child'];

            $visitorData[] = [
                'tourist_attraction_name' => $attraction->tourist_attraction_name,
                'visitor_count' => $visitorCount['total'] ?? 0,
                'male_international_ticket_quantity' => $visitorCount['male_international'] ?? 0,
                'female_international_ticket_quantity' => $visitorCount['female_international'] ?? 0,
                'male_adult_ticket_quantity' => $visitorCount['male_adult'] ?? 0,
                'female_adult_ticket_quantity' => $visitorCount['female_adult'] ?? 0,
                'male_researcher_ticket_quantity' => $visitorCount['male_researcher'] ?? 0,
                'female_researcher_ticket_quantity' => $visitorCount['female_researcher'] ?? 0,
                'male_child_ticket_quantity' => $visitorCount['male_child'] ?? 0,
                'female_child_ticket_quantity' => $visitorCount['female_child'] ?? 0,
            ];
        }

      
        $visitorData[] = [
            'tourist_attraction_name' => 'Total',
            'visitor_count' => $totalVisitorCount,
            'male_international_ticket_quantity' => $totalMaleInternational,
            'female_international_ticket_quantity' => $totalFemaleInternational,
            'male_adult_ticket_quantity' => $totalMaleAdult,
            'female_adult_ticket_quantity' => $totalFemaleAdult,
            'male_researcher_ticket_quantity' => $totalMaleResearcher,
            'female_researcher_ticket_quantity' => $totalFemaleResearcher,
            'male_child_ticket_quantity' => $totalMaleChild,
            'female_child_ticket_quantity' => $totalFemaleChild,
        ];

        
        return Excel::download(new VisitorDataReportExport($visitorData), 'visitor_data_report.xlsx');
    }
    
    private function calculateVisitorCount($orders)
    {
        $result = [
            'total' => 0,
            'international' => 0,
            'adult' => 0,
            'researcher' => 0,
            'child' => 0,
            'male_international' => 0,
            'female_international' => 0,
            'male_adult' => 0,
            'female_adult' => 0,
            'male_researcher' => 0,
            'female_researcher' => 0,
            'male_child' => 0,
            'female_child' => 0,
        ];

        foreach ($orders as $order) {
            $result['total'] += $order->visitor_count;
            $result['international'] += $order->international_ticket_quantity;
            $result['adult'] += $order->adult_ticket_quantity;
            $result['researcher'] += $order->researcher_ticket_quantity;
            $result['child'] += $order->child_ticket_quantity;
            $result['male_international'] += $order->male_international_ticket_quantity;
            $result['female_international'] += $order->female_international_ticket_quantity;
            $result['male_adult'] += $order->male_adult_ticket_quantity;
            $result['female_adult'] += $order->female_adult_ticket_quantity;
            $result['male_researcher'] += $order->male_researcher_ticket_quantity;
            $result['female_researcher'] += $order->female_researcher_ticket_quantity;
            $result['male_child'] += $order->male_child_ticket_quantity;
            $result['female_child'] += $order->female_child_ticket_quantity;
        }

        return $result;
    }

    private function getTableDateRange($period)
    {
        $now = Carbon::now();
        
        switch ($period) {
            case 'daily':
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay(),
                ];
            case 'weekly':
                return [
                    'start' => $now->copy()->startOfWeek(),
                    'end' => $now->copy()->endOfWeek(),
                ];
            case 'monthly':
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end' => $now->copy()->endOfMonth(),
                ];
            case 'yearly':
                return [
                    'start' => $now->copy()->startOfYear(),
                    'end' => $now->copy()->endOfYear(),
                ];
            default:
                return [
                    'start' => $now->copy()->subYears(4),
                    'end' => $now,
                ];
        }
    }

    private function getDateRange($period)
    {
        switch ($period) {
            case 'daily':
                return [
                    'start' => Carbon::now()->subDays(6),
                    'end' => Carbon::now(),
                ];
            case 'monthly':
                return [
                    'start' => Carbon::now()->subMonths(11),
                    'end' => Carbon::now(),
                ];
            case 'yearly':
                return [
                    'start' => Carbon::now()->startOfYear(),
                    'end' => Carbon::now(),
                ];
            default:
                return [
                    'start' => Carbon::now()->subYears(4),
                    'end' => Carbon::now(),
                ];
        }
    }

    private function generateVisitorData($ticketOrders, $period, &$labels, &$dataVisitor)
    {
        if ($period === 'daily') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format ('Y-m-d');
                $labels[] = $date;
                $dataVisitor[] = $ticketOrders->where('visit_date', $date)->sum('visitor_count') ?: 0;
            }
        } elseif ($period === 'monthly') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i)->format('F Y');
                $labels[] = $date;
                $dataVisitor[] = $ticketOrders->where('visit_date', '>=', Carbon::now()->subMonths($i)->startOfMonth())
                    ->where('visit_date', '<=', Carbon::now()->subMonths($i)->endOfMonth())->sum('visitor_count') ?: 0;
            }
        } elseif ($period === 'yearly') {
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::now()->subYears($i)->format('Y');
                $labels[] = $date;
                $dataVisitor[] = $ticketOrders->where('visit_date', '>=', Carbon::now()->subYears($i)->startOfYear())
                    ->where('visit_date', '<=', Carbon::now()->subYears($i)->endOfYear())->sum('visitor_count') ?: 0;
            }
        }
    }

    private function generateCategoryData($ticketOrders, $period, &$labels, &$dataCategories)
    {
        if ($period === 'daily') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $labels[] = $date;
                $ordersForDate = $ticketOrders->where('visit_date', $date);
                $dataCategories['international'][] = $ordersForDate->sum('international_ticket_quantity');
                $dataCategories['adult'][] = $ordersForDate->sum('adult_ticket_quantity');
                $dataCategories['researcher'][] = $ordersForDate->sum('researcher_ticket_quantity');
                $dataCategories['child'][] = $ordersForDate->sum('child_ticket_quantity');
            }
        } elseif ($period === 'monthly') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i)->format('F Y');
                $labels[] = $date;
                $ordersForMonth = $ticketOrders->where('visit_date', '>=', Carbon::now()->subMonths($i)->startOfMonth())
                    ->where('visit_date', '<=', Carbon::now()->subMonths($i)->endOfMonth());
                $dataCategories['international'][] = $ordersForMonth->sum('international_ticket_quantity');
                $dataCategories['adult'][] = $ordersForMonth->sum('adult_ticket_quantity');
                $dataCategories['researcher'][] = $ordersForMonth->sum('researcher_ticket_quantity');
                $dataCategories['child'][] = $ordersForMonth->sum('child_ticket_quantity');
            }
        } elseif ($period === 'yearly') {
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::now()->subYears($i)->format('Y');
                $labels[] = $date;
                $ordersForYear = $ticketOrders->where('visit_date', '>=', Carbon::now()->subYears($i)->startOfYear())
                    ->where('visit_date', '<=', Carbon::now()->subYears($i)->endOfYear());
                $dataCategories['international'][] = $ordersForYear->sum('international_ticket_quantity');
                $dataCategories['adult'][] = $ordersForYear->sum('adult_ticket_quantity');
                $dataCategories['researcher'][] = $ordersForYear->sum('researcher_ticket_quantity');
                $dataCategories['child'][] = $ordersForYear->sum('child_ticket_quantity');
            }
        }
    }

    private function getCountryVisitorData($period)
    {
        $today = Carbon::today();
        $startDate = $this->getStartDateByPeriod($period);

        return TicketOrder::select('international_visitor_country', DB::raw('SUM(international_ticket_quantity) as total_visitors'))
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
                return $today->copy()->startOfDay();
            case 'monthly':
                return $today->copy()->startOfMonth();
            case 'yearly':
                return $today->copy()->startOfYear();
            default:
                throw new \InvalidArgumentException('Invalid period');
        }
    }
}
