<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['user', 'house'])
            ->latest()
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        if ($booking->isCompleted()) {
            return back()->with('error', 'Нельзя изменить статус завершённого бронирования.');
        }

        $booking->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with('success', 'Статус бронирования обновлён.');
    }
}