<?php

namespace App\Http\Controllers\Department;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use App\Models\ElectronicTicket;
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RevenueDataReportExport;

class RetributionReportController extends Controller
{
    public function index(Request $request)
    {
        $dataPeriod = $request->input('data_period', 'daily');

        $tableDataRange = $this->getTableDateRange($dataPeriod);

        $touristAttractions = TouristAttraction::whereHas('electronicTickets')->get();
        $selectedAttraction = null;
        if ($request->has('tourist_attraction_id')) {
            $selectedAttraction = TouristAttraction::find($request->tourist_attraction_id);
        }

        $revenuePeriod = $request->input('revenue_period', 'daily');
        $revenueDates = $this->getDateRange($revenuePeriod);

        $retributionPeriod = $request->input('retribution_period', 'daily');
        $retributionData = $this->getRetributionData($retributionPeriod);

        $ticketOrders = TicketOrder::whereBetween('visit_date', [$revenueDates['start'], $revenueDates['end']])
            ->where('payment_status', 'sukses')
            ->get();

        
        $tableTicketOrders = TicketOrder::whereBetween('visit_date', [$tableDataRange['start'], $tableDataRange['end']])
            ->where('payment_status', 'sukses')
            ->get();

        $totalRevenue = $ticketOrders->sum('government_revenue');

        $revenueLabels = [];
        $dataRevenue = [];

        $this->generateRevenueData($ticketOrders, $revenuePeriod, $revenueLabels, $dataRevenue);

       
        $tableRevenueData = [];
        foreach ($touristAttractions as $attraction) {
            
            $attractionOrders = $tableTicketOrders->where('electronic_ticket_id', $attraction->id);

           
            $totalPrice = $attractionOrders->sum('total_price');
            $foundationRevenue = $attractionOrders->sum('foundation_revenue');
            $governmentRevenue = $attractionOrders->sum('government_revenue');

            $tableRevenueData[] = [
                'tourist_attraction_name' => $attraction->tourist_attraction_name,
                'total_price' => $totalPrice,
                'foundation_revenue' => $foundationRevenue,
                'government_revenue' => $governmentRevenue,
            ];
        }

        
        $totalAllPrice = 0;
        $totalFoundationRevenue = 0;
        $totalGovernmentRevenue = 0;

        foreach ($tableRevenueData as $data) {
            $totalAllPrice += $data['total_price'];
            $totalFoundationRevenue += $data['foundation_revenue'];
            $totalGovernmentRevenue += $data['government_revenue'];
        }

        return view('department.retribution_report', compact('touristAttractions', 'selectedAttraction', 'totalRevenue', 'revenueLabels', 'dataRevenue', 'revenuePeriod', 'retributionPeriod', 'retributionData', 'dataPeriod', 'tableRevenueData', 'totalAllPrice', 'totalFoundationRevenue', 'totalGovernmentRevenue'));
    } 

    public function exportRevenueDataReport(Request $request)
    {
        
        $dataPeriod = $request->input('data_period', 'daily');

        
        $tableDataRange = $this->getTableDateRange($dataPeriod);

        
        $ticketOrders = TicketOrder::whereBetween('visit_date', [$tableDataRange['start'], $tableDataRange['end']])
            ->where('payment_status', 'sukses')
            ->get();

        
        $touristAttractions = TouristAttraction::all();

        
        $revenueData = [];
        $totalAllPrice = 0;
        $totalFoundationRevenue = 0;
        $totalGovernmentRevenue = 0;

        foreach ($touristAttractions as $attraction) {
            
            $attractionOrders = $ticketOrders->where('electronic_ticket_id', $attraction->id);

           
            $totalPrice = $attractionOrders->sum('total_price');
            $foundationRevenue = $attractionOrders->sum('foundation_revenue');
            $governmentRevenue = $attractionOrders->sum('government_revenue');

             
            $totalAllPrice += $totalPrice;
            $totalFoundationRevenue += $foundationRevenue;
            $totalGovernmentRevenue += $governmentRevenue;

            $revenueData[] = [
                'tourist_attraction_name' => $attraction->tourist_attraction_name,
                'total_price' => $totalPrice,
                'foundation_revenue' => $foundationRevenue,
                'government_revenue' => $governmentRevenue,
            ];
        }

        
        $revenueData[] = [
            'tourist_attraction_name' => 'Total',
            'total_price' => $totalAllPrice,
            'foundation_revenue' => $totalFoundationRevenue,
            'government_revenue' => $totalGovernmentRevenue,
        ];

        
        return Excel::download(new RevenueDataReportExport($revenueData), 'revenue_data_report.xlsx');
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

    private function getRetributionData($period)
    {
        $today = Carbon::today();

        
        $query = TicketOrder::where('payment_status', 'sukses');

       
        switch ($period) {
            case 'daily':
                $query->whereDate('visit_date', $today);
                break;
            case 'monthly':
                $query->whereMonth('visit_date', $today->month)
                    ->whereYear('visit_date', $today->year);
                break;
            case 'yearly':
                $query->whereYear('visit_date', $today->year);
                break;
        }

        
        $foundationRevenue = $query->sum('foundation_revenue');
        $governmentRevenue = $query->sum('government_revenue');

        return [
            'foundation_revenue' => $foundationRevenue,
            'government_revenue' => $governmentRevenue
        ];
    }

    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'tourist_attraction_id' => 'required|exists:tourist_attractions,id',
            'foundation_retribution' => 'required|numeric|min:0',
            'government_retribution' => 'required|numeric|min:0',
        ]);

        try {
           
            DB::transaction(function () use ($validatedData) {
               
                $electronicTicket = ElectronicTicket::firstOrNew([
                    'tourist_attraction_id' => $validatedData['tourist_attraction_id']
                ]);

                
                $electronicTicket->fill([
                    'foundation_retribution' => $validatedData['foundation_retribution'],
                    'government_retribution' => $validatedData['government_retribution']
                ])->save();
            });

            
            return redirect()
                ->route('department.retribution_report.index')
                ->with('success', 'Data retribusi berhasil disimpan.');
        } catch (\Exception $e) {
            
            Log::error('Gagal menyimpan retribusi: ' . $e->getMessage());

           
            return redirect()
                ->back()
                ->with('error', 'Gagal menyimpan data retribusi.');
        }
    }
}
