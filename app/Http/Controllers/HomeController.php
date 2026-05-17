<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $featuredEvents = Event::with(['category', 'tickets'])
            ->where('status', 'published')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('event_start')
            ->take(6)
            ->get();

        $latestEvents = Event::with(['category', 'tickets'])
            ->where('status', 'published')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['events' => fn($q) => $q->where('status', 'published')])
            ->orderBy('sort_order')
            ->get();

        $eventsByCity = Event::where('status', 'published')
            ->where('is_active', true)
            ->select('city')
            ->groupBy('city')
            ->selectRaw('city, COUNT(*) as total')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $stats = [
            'total_events'   => Event::where('status', 'published')->count(),
            'total_buyers'   => Order::where('status', 'completed')->distinct('buyer_email')->count(),
            'total_tickets'  => Order::where('status', 'completed')->join('order_items', 'orders.id', '=', 'order_items.order_id')->sum('order_items.quantity'),
            'total_cities'   => Event::where('status', 'published')->distinct('city')->count('city'),
        ];

        $testimonials = Testimonial::approved()
            ->inRandomOrder()
            ->take(9)
            ->get();

        return view('home', compact(
            'featuredEvents', 'latestEvents', 'categories', 'eventsByCity', 'stats', 'testimonials'
        ));
    }
}
