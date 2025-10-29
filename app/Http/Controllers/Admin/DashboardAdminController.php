<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        // Ambil admin ID yang sedang login
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

        $query = TicketOrder::where('admin_id', $adminID)
            ->whereIn('payment_status', ['belum_bayar', 'menunggu', 'bayar_ditempat'])
            ->orderBy('purchase_date', 'desc');

        $tickets = $query->paginate(5);

        $tickets->setPath($request->url());
        $tickets->appends($request->query());

        // Dashboard Asli
        $currentMonth = Carbon::now()->startOfMonth(); // Awal bulan
        $nextMonth = Carbon::now()->startOfMonth()->addMonth();

        $ticketStats = TicketOrder::whereBetween('visit_date', [$currentMonth, $nextMonth])
        ->where('admin_id', $adminID)
        ->where('payment_status', 'sukses')
        ->selectRaw('
            SUM(international_ticket_quantity) AS international_tickets,
            SUM(adult_ticket_quantity) AS adult_tickets,
            SUM(researcher_ticket_quantity) AS researcher_tickets,
            SUM(child_ticket_quantity) AS child_tickets,
            SUM(total_price) AS total_income,
            SUM(visitor_count) AS total_visitors,
            SUM(foundation_revenue) AS foundationRevenue,
            SUM(government_revenue) AS governmentRevenue
        ')
        ->first();

        return view('admin.dashboard', compact(
            'tickets',
            'admin', 
            'ticketStats',
        ));
    }

    public function confirm($id)
    {
        $tickets = TicketOrder::findOrFail($id);
        $tickets->update(['payment_status' => 'sukses']);
        return redirect()->route('admin.dashboard')->with('success', 'Tiket berhasil dikonfirmasi.');
    }

    public function unValid($id)
    {
        $tickets = TicketOrder::findOrFail($id);
        $tickets->update(['payment_status' => 'tidak_valid']);
        return redirect()->route('admin.dashboard')->with('success', 'Pembayaran tidak valid.');
    }
}
