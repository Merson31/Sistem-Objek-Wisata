<?php

namespace App\Http\Controllers\Department;

use Illuminate\Support\Facades\DB;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\TouristAttraction;
use App\Http\Controllers\Controller;

class DashboardDepartmentController extends Controller
{
    public function index(Request $request)
    {
        $attractions = TouristAttraction::where('status', 'active')
        ->selectRaw('COUNT(tourist_attraction_name) AS tourist_count')
        ->first();

        // Hitung data untuk bulan ini
        $currentMonth = Carbon::now()->startOfMonth(); // Awal bulan
        $nextMonth = Carbon::now()->startOfMonth()->addMonth(); // Awal bulan berikutnya

        // Total pengunjung bulan ini
        $totalVisitors = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->sum('visitor_count');

        // Total pendapatan bulan ini
        $totalIncome = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses') // Hanya pembayaran sukses
            ->sum('government_revenue');

        // Jumlah tiket terjual bulan ini
        $totalTicketsInternational = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->sum('international_ticket_quantity');
        $totalTicketsAdult = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->sum('adult_ticket_quantity');
        $totalTicketsResearcher = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->sum('researcher_ticket_quantity');
        $totalTicketsChild = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->sum('child_ticket_quantity');

        $popularAttractions = TicketOrder::select('admin_id', DB::raw('sum(visitor_count) as total_visitors'))
            ->whereBetween('visit_date', [$currentMonth, $nextMonth])
            ->where('payment_status', 'sukses')
            ->groupBy('admin_id')
            ->orderBy('total_visitors', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($order) {
                $attraction = TouristAttraction::where('admin_id', $order->admin_id)->first();
                $attraction->total_visitors = $order->total_visitors;
                return $attraction;
            });

        $visitorPeriod = $request->input('visitor_period', 'daily');
        $categoryPeriod = $request->input('category_period', 'daily');
        $revenuePeriod = $request->input('revenue_period', 'daily');
    
        $visitorDates = $this->getDateRange($visitorPeriod);
        $categoryDates = $this->getDateRange($categoryPeriod);
        $revenueDates = $this->getDateRange($revenuePeriod);
    
        $ticketOrders = TicketOrder::whereBetween('visit_date', [$visitorDates['start'], $visitorDates['end']])
            ->where('payment_status', 'sukses')
            ->get();
    
        $dataCategories = [
            'international' => [],
            'adult' => [],
            'researcher' => [],
            'child' => [],
        ];
    
        $visitorCount = $ticketOrders->sum('visitor_count');
        $totalRevenue = $ticketOrders->sum('government_revenue');
    
        $visitorLabels = [];
        $categoryLabels = [];
        $revenueLabels = [];
        $dataVisitor = [];
        $dataRevenue = [];
    
        $this->generateVisitorData($ticketOrders, $visitorPeriod, $visitorLabels, $dataVisitor);
        $this->generateCategoryData($ticketOrders, $categoryPeriod, $categoryLabels, $dataCategories);
        $this->generateRevenueData($ticketOrders, $revenuePeriod, $revenueLabels, $dataRevenue);    

        return view('department.dashboard', compact('attractions', 'totalVisitors', 'totalIncome', 'totalTicketsInternational', 'totalTicketsAdult', 'totalTicketsResearcher', 'totalTicketsChild', 'popularAttractions', 'visitorCount', 'totalRevenue', 'visitorLabels', 'categoryLabels', 'revenueLabels', 'dataVisitor', 'dataCategories', 'dataRevenue', 'visitorPeriod', 'categoryPeriod', 'revenuePeriod'));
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

    private function generateVisitorData($ticketOrders, $period, &$labels, &$data)
    {
        if ($period === 'daily') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format ('Y-m-d');
                $labels[] = $date;
                $data[] = $ticketOrders->where('visit_date', $date)->sum('visitor_count') ?: 0;
            }
        } elseif ($period === 'monthly') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i)->format('F Y');
                $labels[] = $date;
                $data[] = $ticketOrders->where('visit_date', '>=', Carbon::now()->subMonths($i)->startOfMonth())
                    ->where('visit_date', '<=', Carbon::now()->subMonths($i)->endOfMonth())->sum('visitor_count') ?: 0;
            }
        } elseif ($period === 'yearly') {
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::now()->subYears($i)->format('Y');
                $labels[] = $date;
                $data[] = $ticketOrders->where('visit_date', '>=', Carbon::now()->subYears($i)->startOfYear())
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

    private function generateRevenueData($ticketOrders, $period, &$labels, &$data)
    {
        if ($period === 'daily') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $labels[] = $date;
                $ordersForDate = $ticketOrders->where('visit_date', $date);
                $data[] = $ordersForDate->isNotEmpty() ? $ordersForDate->sum('government_revenue') : 0;
            }
        } elseif ($period === 'monthly') {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i)->format('F Y');
                $labels[] = $date;
                $ordersForMonth = $ticketOrders-> where('visit_date', '>=', Carbon::now()->subMonths($i)->startOfMonth())
                    ->where('visit_date', '<=', Carbon::now()->subMonths($i)->endOfMonth());
                $data[] = $ordersForMonth->isNotEmpty() ? $ordersForMonth->sum('government_revenue') : 0;
            }
        } elseif ($period === 'yearly') {
            for ($i = 4; $i >= 0; $i--) {
                $date = Carbon::now()->subYears($i)->format('Y');
                $labels[] = $date;
                $ordersForYear = $ticketOrders->where('visit_date', '>=', Carbon::now()->subYears($i)->startOfYear())
                    ->where('visit_date', '<=', Carbon::now()->subYears($i)->endOfYear());
                $data[] = $ordersForYear->isNotEmpty() ? $ordersForYear->sum('government_revenue') : 0;
            }
        }
    }
}
