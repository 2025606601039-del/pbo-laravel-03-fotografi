<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function __invoke(): View
    {
        $bookings = Booking::query()
            ->with(['mediaPackage', 'photographer', 'previewGalleries'])
            ->where('user_id', auth()->id())
            ->orderByDesc('session_date')
            ->paginate(10);

        return view('member.dashboard', compact('bookings'));
    }
}
