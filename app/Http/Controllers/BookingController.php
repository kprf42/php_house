<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\House;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, BookingService $bookingService): View
    {
        $bookings = $bookingService->getUserBookingsGrouped($request->user());

        return view('bookings.index', [
            'activeBookings' => $bookings['active'],
            'completedBookings' => $bookings['completed'],
        ]);
    }

    public function store(StoreBookingRequest $request, House $house, BookingService $bookingService): RedirectResponse
    {
        abort_unless($house->is_active, 404);

        $bookingService->create($request->user(), $house, $request->validated());

        return redirect()->route('bookings.index')->with('success', 'Заявка на бронирование создана.');
    }

    public function cancel(Request $request, Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $bookingService->cancel($booking, $request->user());

        return back()->with('success', 'Бронирование отменено.');
    }
}