<?php
// app/Http/Controllers/Admin/ReviewController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['event', 'order', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('reviewer_name', 'like', '%' . $request->q . '%')
                  ->orWhere('content', 'like', '%' . $request->q . '%');
            });
        }

        $reviews = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $counts = [
            'pending'  => Review::where('status', 'pending')->count(),
            'approved' => Review::where('status', 'approved')->count(),
            'rejected' => Review::where('status', 'rejected')->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'counts'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved', 'approved_at' => now()]);
        return back()->with('success', 'Ulasan dari ' . $review->reviewer_name . ' berhasil disetujui!');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected', 'approved_at' => null]);
        return back()->with('success', 'Ulasan ditolak.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Ulasan dihapus.');
    }
}
