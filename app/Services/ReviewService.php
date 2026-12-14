<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    public function create(User $user, Booking $booking, array $data): Review
    {
        return Review::create([
            'user_id' => $user->id,
            'house_id' => $booking->house_id,
            'booking_id' => $booking->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => false,
        ]);
    }

    public function approve(Review $review): void
    {
        $review->update(['is_approved' => true]);
    }

    public function delete(Review $review): void
    {
        $review->delete();
    }
}   