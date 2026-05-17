<?php
// app/Http/Controllers/Admin/ReportController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['event', 'items']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $orders = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $events = Event::orderBy('title')->get();

        $summary = [
            'total'    => $query->count(),
            'revenue'  => Order::where('status', 'completed')->sum('total'),
            'pending'  => Order::whereIn('status', ['waiting_payment', 'processing'])->count(),
        ];

        return view('admin.reports.index', compact('orders', 'events', 'summary'));
    }

    public function exportPdf(Request $request)
    {
        $query = Order::with(['event', 'items']);

        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('event_id'))  $query->where('event_id', $request->event_id);

        $orders = $query->orderByDesc('created_at')->get();
        $totalRevenue = $orders->where('status', 'completed')->sum('total');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'totalRevenue'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-transaksi-tiketacara-' . date('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Order::with(['event', 'items']);

        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('event_id'))  $query->where('event_id', $request->event_id);

        $orders = $query->orderByDesc('created_at')->get();

        $filename = 'laporan-transaksi-tiketacara-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($file, ['No. Order', 'Pembeli', 'Email', 'Event', 'Tiket', 'Total', 'Metode Bayar', 'Status', 'Tanggal']);

            foreach ($orders as $order) {
                $ticketNames = $order->items->pluck('ticket_name')->implode(', ');
                fputcsv($file, [
                    $order->order_number,
                    $order->buyer_name,
                    $order->buyer_email,
                    $order->event?->title ?? '-',
                    $ticketNames,
                    $order->total,
                    $order->payment_method === 'midtrans' ? 'Midtrans' : 'Transfer Bank',
                    $order->status_label,
                    $order->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
