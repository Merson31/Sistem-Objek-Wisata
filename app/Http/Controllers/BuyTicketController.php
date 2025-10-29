<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use Illuminate\Http\Request;
use App\Models\ElectronicTicket;    
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BuyTicketController extends Controller
{
    public function index($id)
    {
        $attraction = TouristAttraction::findOrFail($id);
        $ticket = ElectronicTicket::where('tourist_attraction_id', $id)->first();

        return view('buy_tickets', [
            'attraction' => $attraction,
            'header' => $attraction->tourist_attraction_name,
            'hero_image' => $attraction->hero_image,
            'ticket' => $ticket,
            'message' => $ticket ? null : 'Tiket untuk objek wisata ini tidak tersedia.',
        ]);
    }

    public function store(Request $request, $attractionId)
    {
        $userID = Auth::guard('web')->id();

        // Validasi input dari request
        $validatedData = $request->validate([
            'visit_date' => 'required|date|after_or_equal:today|before_or_equal:' . now()->addDays(3)->format('Y-m-d'),
            'male_international_ticket_quantity' => 'nullable|integer|min:0',
            'female_international_ticket_quantity' => 'nullable|integer|min:0',
            'international_visitor_country' => 'nullable|string|max:255',
            'male_adult_ticket_quantity' => 'nullable|integer|min:0',
            'female_adult_ticket_quantity' => 'nullable|integer|min:0',
            'male_researcher_ticket_quantity' => 'nullable|integer|min:0',
            'female_researcher_ticket_quantity' => 'nullable|integer|min:0',
            'male_child_ticket_quantity' => 'nullable|integer|min:0',
            'female_child_ticket_quantity' => 'nullable|integer|min:0',
            'payment_option' => 'required|string|in:bayar_sekarang,bayar_nanti',
        ]);
        
        $electronicTicket = ElectronicTicket::where('tourist_attraction_id', $attractionId)->first();

        if (!$electronicTicket) {
            return redirect()->back()->withErrors(['electronic_ticket' => 'Detail tiket elektronik tidak ditemukan.']);
        }

        // Hitung jumlah untuk setiap klasifikasi tiket
        $internationalTicketQuantity = ($validatedData['male_international_ticket_quantity'] ?? 0) + ($validatedData['female_international_ticket_quantity'] ?? 0);
        $adultTicketQuantity = ($validatedData['male_adult_ticket_quantity'] ?? 0) + ($validatedData['female_adult_ticket_quantity'] ?? 0);
        $researcherTicketQuantity = ($validatedData['male_researcher_ticket_quantity'] ?? 0) + ($validatedData['female_researcher_ticket_quantity'] ?? 0);
        $childTicketQuantity = ($validatedData['male_child_ticket_quantity'] ?? 0) + ($validatedData['female_child_ticket_quantity'] ?? 0);

        // Cek apakah setidaknya satu kolom terisi
        if ($internationalTicketQuantity === 0 && $adultTicketQuantity === 0 && $researcherTicketQuantity === 0 && $childTicketQuantity === 0) {
            return redirect()->back()->withErrors(['ticket_quantity' => 'Minimal satu kolom jumlah pengunjung harus terisi.']);
        }

        // Hitung total pengunjung
        $visitorCount = $internationalTicketQuantity + $adultTicketQuantity + $researcherTicketQuantity + $childTicketQuantity;

        // Hitung total harga
        $totalPrice = ($internationalTicketQuantity * $electronicTicket->ticket_price_international)
            + ($adultTicketQuantity * $electronicTicket->ticket_price_adult)
            + ($researcherTicketQuantity * $electronicTicket->ticket_price_researcher)
            + ($childTicketQuantity * $electronicTicket->ticket_price_child);

        $foundationRevenue = $totalPrice * ($electronicTicket->foundation_retribution / 100);
        $governmentRevenue = $totalPrice * ($electronicTicket->government_retribution / 100);

        $purchaseDate = now();
        $visitDate = \Carbon\Carbon::parse($validatedData['visit_date']);

        // Tentukan status pembayaran
        if ($validatedData['payment_option'] === 'bayar_sekarang') {
            // Hitung waktu validitas pembayaran
            $validUntil = $purchaseDate->copy()->addHours(6); // 6 jam setelah pembelian
            $paymentStatus = 'belum_bayar'; // Simpan status sebagai belum bayar
        } else {
            $paymentStatus = 'bayar_ditempat';
            $validUntil = null; // Tidak perlu validitas untuk bayar di tempat
        }

        // Simpan data ke tabel ticket_orders
        $ticketOrder = TicketOrder::create([
            'electronic_ticket_id' => $electronicTicket->id,
            'admin_id' => $electronicTicket->admin_id,
            'user_id' => $userID,
            'purchase_date' => now(),
            'visitor_count' => $visitorCount,
            'visit_date' => $validatedData['visit_date'],
            'international_ticket_quantity' => $internationalTicketQuantity,
            'male_international_ticket_quantity' => $validatedData['male_international_ticket_quantity'] ?? 0,
            'female_international_ticket_quantity' => $validatedData['female_international_ticket_quantity'] ?? 0,
            'international_visitor_country' => $validatedData['international_visitor_country'],
            'adult_ticket_quantity' => $adultTicketQuantity,
            'male_adult_ticket_quantity' => $validatedData['male_adult_ticket_quantity'] ?? 0,
            'female_adult_ticket_quantity' => $validatedData['female_adult_ticket_quantity'] ?? 0,
            'researcher_ticket_quantity' => $researcherTicketQuantity,
            'male_researcher_ticket_quantity' => $validatedData['male_researcher_ticket_quantity'] ?? 0,
            'female_researcher_ticket_quantity' => $validatedData['female_researcher_ticket_quantity'] ?? 0,
            'child_ticket_quantity' => $childTicketQuantity,
            'male_child_ticket_quantity' => $validatedData['male_child_ticket_quantity'] ?? 0,
            'female_child_ticket_quantity' => $validatedData['female_child_ticket_quantity'] ?? 0,
            'total_price' => $totalPrice,
            'foundation_revenue' => $foundationRevenue,
            'government_revenue' => $governmentRevenue,
            'payment_option' => $validatedData['payment_option'],
            'payment_status' => $paymentStatus,
            'payment_receipt' => null,
            'valid_until' => $validUntil,
        ]);

        // Redirect ke halaman detail order menggunakan ID dari ticket order
        return redirect()->route('ticket_order.index', ['id' => $ticketOrder->id])
            ->with('success', 'Tiket berhasil dipesan.');
    }
}