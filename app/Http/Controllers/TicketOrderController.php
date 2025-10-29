<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\TicketOrder;
use Illuminate\Http\Request;
use App\Models\TouristAttraction;
use Illuminate\Support\Facades\Log;
use App\Models\ElectronicTicket;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketOrderController extends Controller
{
    public function index($id)
    {
        try {
            $ticketOrder = TicketOrder::with('electronicTicket.touristAttraction')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
            $attraction = $ticketOrder->electronicTicket->touristAttraction;
            $ticket = $ticketOrder->electronicTicket;

            $bankName = optional($ticket)->payment_method ?? 'Bank tidak tersedia';
            $totalPrice = $ticketOrder->total_price ?? 0;
            $accountNumber = optional($ticket)->account_number ?? 'Nomor rekening tidak tersedia';
            $accountHolderName = optional($ticket)->account_holder_name ?? 'Nama pemilik rekening tidak tersedia';
            
            $qrCodeData = "Nomor Rekening: $accountNumber\n" .
                        "Bank: $bankName\n" .
                        "Total Transfer: Rp" . number_format($totalPrice, 0, ',', '.') . "\n" .
                        "Pesan: Pembayaran Tiket Wisata";
            
            $qrCode = QrCode::size(150)->generate($qrCodeData);

            return view('ticket_order', [
                'attraction' => $attraction,
                'header' => $attraction->tourist_attraction_name,
                'hero_image' => $attraction->hero_image,
                'ticket' => $ticket,
                'ticket_order' => $ticketOrder,
                'qrCode' => $qrCode,
                'bankName' => $bankName,
                'totalPrice' => $totalPrice,
                'accountNumber' => $accountNumber,
                'accountHolderName' => $accountHolderName,
            ]);
        } catch (\Exception $e) {
            Log::error('Ticket Order Error: ' . $e->getMessage());

            return redirect()->route('home')->with('error', 'Pesanan tiket tidak ditemukan.');
        }
    }

    public function uploadPaymentReceipt(Request $request, $id)
    {
        $request->validate([
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $ticketOrder = TicketOrder::findOrFail($id);

        if ($request->hasFile('payment_receipt')) {
            $path = $request->file('payment_receipt')->store('payment_receipts', 'public');

            $ticketOrder->update([
                'payment_receipt' => $path,
                'payment_status' => 'menunggu',
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function deletePaymentReceipt($id)
    {
        $ticketOrder = TicketOrder::findOrFail($id);

        if ($ticketOrder->payment_receipt) {

            Storage::delete('public/' . $ticketOrder->payment_receipt);

            $ticketOrder->update([
                'payment_receipt' => null,
                'payment_status' => 'belum_bayar'
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil dihapus.');
        }

        return back()->with('error', 'Bukti pembayaran tidak ditemukan.');
    }

    public function updatePaymentStatus($id)
    {
        $ticketOrder = TicketOrder::findOrFail($id);

        $ticketOrder->payment_status = 'tidak_valid';
        $ticketOrder->save();

        return response()->json(['success' => true]);
    }
}
