<?php
// app/Http/Controllers/Admin/TestimonialController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::with(['event', 'order']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('content', 'like', '%' . $request->q . '%');
            });
        }

        $testimonials = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $counts = [
            'pending'  => Testimonial::where('status', 'pending')->count(),
            'approved' => Testimonial::where('status', 'approved')->count(),
            'rejected' => Testimonial::where('status', 'rejected')->count(),
        ];

        return view('admin.testimonials.index', compact('testimonials', 'counts'));
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update(['status' => 'approved', 'is_active' => true, 'approved_at' => now()]);
        return back()->with('success', 'Testimoni dari ' . $testimonial->name . ' disetujui & tampil di homepage!');
    }

    public function reject(Testimonial $testimonial)
    {
        $testimonial->update(['status' => 'rejected', 'is_active' => false, 'approved_at' => null]);
        return back()->with('success', 'Testimoni ditolak.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return back()->with('success', 'Testimoni dihapus.');
    }
}
