<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewModerationController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['user', 'house'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review, ReviewService $reviewService): RedirectResponse
    {
        $reviewService->approve($review);
        return back()->with('success', 'Отзыв одобрен.');
    }

    public function reject(Review $review, ReviewService $reviewService): RedirectResponse
    {
        $reviewService->delete($review);
        return back()->with('success', 'Отзыв удалён.');
    }
}