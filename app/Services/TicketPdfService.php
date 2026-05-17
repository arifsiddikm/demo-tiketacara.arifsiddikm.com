<?php
// app/Services/TicketPdfService.php
namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketPdfService
{
    public function download(Order $order)
    {
        $pdf = Pdf::loadView('tickets.pdf', compact('order'))
            ->setPaper([0, 0, 595, 842], 'portrait');

        return $pdf->download('tiket-' . $order->order_number . '.pdf');
    }

    public function stream(Order $order)
    {
        $pdf = Pdf::loadView('tickets.pdf', compact('order'))
            ->setPaper([0, 0, 595, 842], 'portrait');

        return $pdf->stream('tiket-' . $order->order_number . '.pdf');
    }

    public function generate(Order $order): string
    {
        $path = storage_path('app/public/tickets/' . $order->order_number . '.pdf');
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0755, true);

        $pdf = Pdf::loadView('tickets.pdf', compact('order'))
            ->setPaper([0, 0, 595, 842], 'portrait');
        $pdf->save($path);

        return 'tickets/' . $order->order_number . '.pdf';
    }
}
