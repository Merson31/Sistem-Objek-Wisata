<?php

namespace App\Http\Controllers;

use App\Models\TicketOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    public function index($id)
    {
        try {
            $ticket_order = TicketOrder::with(['user', 'electronicTicket.touristAttraction'])
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $totalPrice = $ticket_order->total_price;
            $userName = $ticket_order->user->name;
            $paymentStatus = $ticket_order->payment_status;
            $visitDate = $ticket_order->visit_date;
            $expiryDate = date('Y-m-d', strtotime($visitDate . ' +1 day'));
        
            $qrCodeData = "ID Tiket: {$ticket_order->id}\n" .
                          "Nama Pemesan: {$userName}\n" .
                          "Jumlah Pembayaran: Rp" . number_format($totalPrice, 0, ',', '.') . "\n" .
                          "Status Pembayaran: {$paymentStatus}\n" .
                          "Tanggal Kunjungan: {$visitDate}\n" .
                          "Tanggal Kadaluarsa: {$expiryDate}";
        
            $qrCode = QrCode::size(150)->generate($qrCodeData);
    
            return view('ticket', [
                'ticket_order' => $ticket_order,
                'qrCode' => $qrCode,
            ]);
        } catch (\Exception $e) {
            
            return redirect()->route('ticket.my_ticket')->with('error', 'Tiket tidak ditemukan.');
        }
    }

    public function allTicket()
    {
        $userTickets = TicketOrder::with('electronicTicket', 'electronicTicket.touristAttraction')
            ->where('user_id', Auth::id())
            ->orderBy('visit_date', 'desc')
            ->get();

        return view('all_ticket', compact('userTickets'));
    }

    public function destroy($id)
    {
        $ticketOrder = TicketOrder::findOrFail($id);

        $ticketOrder->delete();

        return redirect()->route('ticket.my_ticket')->with('success ', 'Tiket berhasil dihapus.');
    }

    public function downloadTicket($id)
    {
        try {
            $ticket_order = TicketOrder::with(['user', 'electronicTicket.touristAttraction'])
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $totalPrice = $ticket_order->total_price;
            $userName = $ticket_order->user->name;
            $paymentStatus = $ticket_order->payment_status;
            $visitDate = $ticket_order->visit_date;
            $expiryDate = date('Y-m-d', strtotime($visitDate . ' +1 day'));
        
            $qrCodeData = "ID Tiket: {$ticket_order->id}\n" .
                          "Nama Pemesan: {$userName}\n" .
                          "Jumlah Pembayaran: Rp" . number_format($totalPrice, 0, ',', '.') . "\n" .
                          "Status Pembayaran: {$paymentStatus}\n" .
                          "Tanggal Kunjungan: {$visitDate}\n" .
                          "Tanggal Kadaluarsa: {$expiryDate}";
        
            // Generate QR Code Base64
            $qrCodeBase64 = base64_encode(QrCode::size(150)->generate($qrCodeData));

            // Konversi SVG ke Base64
            $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>';

            $svgBase64 = 'data:image/svg+xml;base64,' . base64_encode($svgContent);
            
            // Generate PDF menggunakan Barryvdh\DomPDF
            $pdf = Pdf::loadView('pdf_ticket', [
                'ticketOrder' => $ticket_order,
                'warningIconBase64' => $svgBase64,
                'qrCodeBase64' => $qrCodeBase64
            ]);
            
            return $pdf->download('ticket_' . $ticket_order->id . '.pdf');
        } catch (\Exception $e) {
            Log::error('Download Ticket Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ticket_id' => $id
            ]);

            return redirect()->route('ticket.my_ticket')->with('error', 'Tiket tidak ditemukan: ' . $e->getMessage());
        }
    }
}
