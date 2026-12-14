<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\House;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class BookingService
{   
    public function create(User $user, House $house, array $data): Booking
    {
        return DB::transaction(function () use ($user, $house, $data) {
            $lockedHouse = House::query()->lockForUpdate()->findOrFail($house->id);

            if (!$lockedHouse->is_active) {
                throw ValidationException::withMessages(['check_in' => 'Этот домик сейчас недоступен.']);
            }

            $checkIn = Carbon::parse($data['check_in'])->startOfDay();
            $checkOut = Carbon::parse($data['check_out'])->startOfDay();

            if ($checkIn->isPast() && !$checkIn->isToday()) {
                throw ValidationException::withMessages(['check_in' => 'Дата заезда не может быть в прошлом.']);
            }

            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                throw ValidationException::withMessages(['check_out' => 'Дата выезда должна быть позже даты заезда.']);
            }

            $nights = $checkIn->diffInDays($checkOut);
            if ($nights < 1) {
                throw ValidationException::withMessages(['check_out' => 'Минимальный срок проживания — одна ночь.']);
            }

            $conflict = Booking::query()
                ->where('house_id', $lockedHouse->id)
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
                ->whereDate('check_in', '<', $checkOut->toDateString())
                ->whereDate('check_out', '>', $checkIn->toDateString())
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'check_in' => 'Домик уже забронирован на часть выбранных дат. Выберите другие даты.',
                ]);
            }

            $guests = (int) $data['guests'];
            if ($guests > $lockedHouse->capacity) {
                throw ValidationException::withMessages(['guests' => 'Количество гостей превышает вместимость домика.']);
            }

            return Booking::create([
                'user_id' => $user->id,
                'house_id' => $lockedHouse->id,
                'check_in' => $checkIn->toDateString(),
                'check_in_time' => $data['check_in_time'],
                'check_out' => $checkOut->toDateString(),
                'check_out_time' => $data['check_out_time'],
                'guests' => $guests,
                'total_price' => $nights * (float) $lockedHouse->price_per_night,
                'status' => Booking::STATUS_PENDING,
                'customer_comment' => $data['customer_comment'] ?? null,
            ]);
        }, 3);
    }

    public function cancel(Booking $booking, User $user): Booking
    {
        if ($booking->user_id !== $user->id && !$user->isAdmin()) {
            throw new \Illuminate\Auth\Access\AuthorizationException();
        }

        if ($booking->status === Booking::STATUS_CANCELLED) {
            return $booking;
        }

        if (!$booking->check_in->isFuture()) {
            throw ValidationException::withMessages([
                'booking' => 'Нельзя отменить бронирование в день заезда или после него.',
            ]);
        }

        $booking->update(['status' => Booking::STATUS_CANCELLED]);

        return $booking->refresh();
    }

    public function getUserBookingsGrouped(User $user): array
    {
        $allBookings = Booking::with('house')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $active = $allBookings->filter(fn($b) => $b->check_out->isFuture() || $b->check_out->isToday());
        $completed = $allBookings->filter(fn($b) => $b->check_out->isPast() && !$b->check_out->isToday());

        return ['active' => $active, 'completed' => $completed];
    }

    public function updateStatus(Booking $booking, string $status): void
    {
        if ($status === Booking::STATUS_CONFIRMED) {
            $conflict = Booking::query()
                ->where('house_id', $booking->house_id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
                ->whereDate('check_in', '<', $booking->check_out)
                ->whereDate('check_out', '>', $booking->check_in)
                ->exists();

            if ($conflict) {
                throw new \Exception('Нельзя подтвердить бронирование: даты пересекаются с другой заявкой.');
            }
        }

        $booking->update(['status' => $status]);
    }
}
