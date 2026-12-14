<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Booking $booking, ReviewService $reviewService): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->check_out->isPast(), 403, 'Отзыв можно оставить только после выезда.');

        $reviewService->create($request->user(), $booking, $request->validated());

        return back()->with('success', 'Спасибо за отзыв! Он появится после модерации.');
    }
}