<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\ElectronicTicket;
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ElectronicTicketsExport; 

class ElectronicTicketController extends Controller
{   
    public function index(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

        $ticket = ElectronicTicket::where('admin_id', $adminID)->first();
        $isSubmitted = $ticket ? true : false;

        // Periode untuk Retribusi
        $retribusiPeriod = $request->input('retribusi_period', 'daily');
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

        // Rentang waktu untuk retribusi
        list($retribusiStartDate, $retribusiEndDate) = $getDateRange($retribusiPeriod, $today);

        // Rentang waktu untuk ticket stats
        list($ticketStatsStartDate, $ticketStatsEndDate) = $getDateRange($ticketStatsPeriod, $today);

        $retribusiQuery = TicketOrder::whereBetween('visit_date', [$retribusiStartDate, $retribusiEndDate])
        ->where('payment_status', 'sukses')
        ->where('admin_id', $adminID);

        $retribusiTicketStats = $retribusiQuery->get();


        $retribusiYayasan = $retribusiTicketStats->sum('foundation_revenue');
        $retribusiPemda = $retribusiTicketStats->sum('government_revenue');

        $retribusiPeriodInfo = [
            'start_date' => $retribusiStartDate->format('Y-m-d'),
            'end_date' => $retribusiEndDate->format('Y-m-d'),
            'period' => $retribusiPeriod
        ];
    
        // Dapatkan stats untuk ticket
        $formattedStats = [
            'daily' => $this->getTicketStats ($adminID, 'daily'),
            'monthly' => $this->getTicketStats($adminID, 'monthly'),
            'yearly' => $this->getTicketStats($adminID, 'yearly')
        ];

        return view('admin.manage_electronic_ticket', [
            'electronic_ticket' => $ticket,
            'admin' => $admin, 
            'ticket_price_international' => $ticket ? number_format($ticket->ticket_price_international ?? 0, 0, '.', '.') : '',
            'ticket_price_adult' => $ticket ? number_format($ticket->ticket_price_adult ?? 0, 0, ',', '.') : '', 
            'ticket_price_researcher' => $ticket ? number_format($ticket->ticket_price_researcher ?? 0, 0, ',', '.') : '', 
            'ticket_price_child' => $ticket ? number_format($ticket->ticket_price_child ?? 0, 0, ',', '.') : '',  
            'payment_method' => $ticket -> payment_method ?? '', 
            'account_holder_name' => $ticket -> account_holder_name ?? '', 
            'account_number' => $ticket -> account_number ?? '', 
            'isSubmitted' => $isSubmitted,
            'retribusiPemda' => $retribusiPemda,
            'retribusiYayasan' => $retribusiYayasan,
            'periodInfo' => $retribusiPeriodInfo,
            'formattedStats' => $formattedStats,
        ]);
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

    public function store(Request $request)
    {
        $adminID = Auth::guard('admin')->id();
        
        // Validasi input
        $validatedData = $request->validate([
            'ticket_price_international' => 'required|numeric',
            'ticket_price_adult' => 'required|numeric',
            'ticket_price_researcher' => 'required|numeric',
            'ticket_price_child' => 'required|numeric',
            'payment_method' => 'required|string|max:50',
            'account_holder_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:20',
        ]);
    
        // Ambil tourist_attraction_id berdasarkan admin_id
        $touristAttraction = TouristAttraction::where('admin_id', $adminID)->first();
    
        if (!$touristAttraction) {
            return redirect()->back()->withErrors(['tourist_attraction' => 'Tidak ada objek wisata yang terhubung dengan admin ini.']);
        }
    
        try {
            ElectronicTicket::create([
                'admin_id' => $adminID,
                'tourist_attraction_id' => $touristAttraction->id,
                'ticket_price_international' => $validatedData['ticket_price_international'],
                'ticket_price_adult' => $validatedData['ticket_price_adult'],
                'ticket_price_researcher' => $validatedData['ticket_price_researcher'],
                'ticket_price_child' => $validatedData['ticket_price_child'],
                'payment_method' => $validatedData['payment_method'],
                'account_holder_name' => $validatedData['account_holder_name'],
                'account_number' => $validatedData['account_number'],
            ]);

            return redirect()->route('admin.electronic_ticket.index')->with('success', 'Tiket elektronik berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat tiket elektronik. Silakan coba lagi.');
        }
    }    

    public function edit($id)
    {
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

        // Ambil data tiket dari session
        $ticket = ElectronicTicket::findOrFail($id);
        return view('admin.edit_electronic_ticket', 
        [
            'admin' => $admin, 
            'ticket' => $ticket,
            'ticket_price_international' => $ticket -> ticket_price_international, 
            'ticket_price_adult' => $ticket -> ticket_price_adult, 
            'ticket_price_researcher' => $ticket -> ticket_price_researcher, 
            'ticket_price_child' => $ticket -> ticket_price_child, 
            'payment_method' => $ticket -> payment_method, 
            'account_holder_name' => $ticket -> account_holder_name, 
            'account_number' => $ticket -> account_number,

        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            // Validasi input
            $validatedData = $request->validate([
                'ticket_price_international' => 'required|numeric',
                'ticket_price_adult' => 'required|numeric',
                'ticket_price_researcher' => 'required|numeric',
                'ticket_price_child' => 'required|numeric',
                'payment_method' => 'required|string|max:50',
                'account_holder_name' => 'required|string|max:100',
                'account_number' => 'required|string|max:20',
            ]);
    
            // Temukan tiket berdasarkan ID
            $ticket = ElectronicTicket::findOrFail($id);
    
            // Perbarui data tiket
            $ticket->update($validatedData);
    
            // Redirect dengan pesan sukses
            return redirect()->route('admin.electronic_ticket.index')->with('success', 'Data tiket berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tangkap error validasi
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Terdapat kesalahan dalam pengisian formulir.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui tiket elektronik. Silakan coba lagi.');
        }
    }


    public function orderTicket(Request $request)
    {
        // Ambil admin ID yang sedang login
        $adminID = Auth::guard('admin')->id();
        $admin = Admin::findOrFail($adminID);

         // Ambil parameter filter
        $filter = $request->input('filter', 'latest');
        $searchId = $request->input('search_id'); // Ambil input pencarian
        $dataCount = $request->input('data_count', 10);

        // Query dasar
        $query = TicketOrder::where('admin_id', $adminID);
        
        // Tambahkan pengurutan berdasarkan filter
        if ($filter === 'latest') {
            $query->orderBy('purchase_date', 'desc');
        } else {
            $query->orderBy('purchase_date', 'asc');
        }

        // Flag untuk menandakan apakah data ditemukan
        $dataNotFound = false;

        // Jika ada ID yang dicari, tambahkan kondisi pencarian
        if ($searchId) {
            $query->where('id', $searchId);
            
            // Cek apakah data ditemukan
            $dataNotFound = $query->count() === 0;
        } 

        // Logika tampilan data
        if ($dataCount === 'all') {
            // Tampilkan semua data
            $tickets = $query->get();
        } else {
            // Konversi $dataCount ke integer
            $dataCount = intval($dataCount);
            
            // Paginate dengan jumlah data sesuai pilihan
            $tickets = $query->paginate($dataCount);
            
            // Set jumlah item per halaman
            $tickets->setPath(request()->url());
            $tickets->appends(request()->query());
        }
    
        return view('admin.manage_ticket_reservation', 
        [
            'admin' => $admin,
            'tickets' => $tickets,
            'filter' => $filter,
            'search_id' => $searchId,
            'dataNotFound' => $dataNotFound, 
            'data_count' => $dataCount,
        ]);
    }

    public function confirm($id)
    {
        $tickets = TicketOrder::findOrFail($id);
        $tickets->update(['payment_status' => 'sukses']); // Sesuaikan logika ini dengan kebutuhan
        return redirect()->route('admin.electronic_ticket.order_ticket')->with('success', 'Tiket berhasil dikonfirmasi.');
    }

    public function unconfirm($id)
    {
        $ticket = TicketOrder::findOrFail($id);
        $ticket->update(['payment_status' => 'menunggu']); 
        return redirect()->route('admin.electronic_ticket.order_ticket')->with('success', 'Konfirmasi tiket dibatalkan.');
    }

    public function unValid($id)
    {
        $tickets = TicketOrder::findOrFail($id);
        $tickets->update(['payment_status' => 'tidak_valid']);
        return redirect()->route('admin.electronic_ticket.order_ticket')->with('success', 'Pembayaran tidak valid.');
    }

    public function export(Request $request)
    {
        // Ambil admin ID yang sedang login
        $adminID = Auth::guard('admin')->id();

        // Query dasar untuk mengambil semua data tiket untuk admin yang sedang login
        $tickets = TicketOrder::where('admin_id', $adminID)->get();

        // Gunakan Excel facade untuk download
        return Excel::download(new ElectronicTicketsExport($tickets), 'electronic_tickets.xlsx');
    }

   
}
