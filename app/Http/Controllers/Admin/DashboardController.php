<?php
// app/Http/Controllers/Admin/DashboardController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events'    => Event::count(),
            'total_orders'    => Order::count(),
            'total_revenue'   => Order::where('status', 'completed')->sum('total'),
            'total_attendees' => Attendee::where('is_attended', true)->count(),
            'pending_orders'  => Order::whereIn('status', ['waiting_payment', 'processing'])->count(),
            'total_users'     => User::where('role', 'user')->count(),
        ];

        $recentOrders = Order::with(['event', 'items'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Revenue per month (last 6 months)
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueChart[] = [
                'label'   => $month->format('M Y'),
                'revenue' => Order::where('status', 'completed')
                    ->whereYear('paid_at', $month->year)
                    ->whereMonth('paid_at', $month->month)
                    ->sum('total'),
                'orders'  => Order::where('status', 'completed')
                    ->whereYear('paid_at', $month->year)
                    ->whereMonth('paid_at', $month->month)
                    ->count(),
            ];
        }

        $topEvents = Event::withCount(['orders' => fn($q) => $q->where('status', 'completed')])
            ->orderByDesc('orders_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'revenueChart', 'topEvents'));
    }
}
