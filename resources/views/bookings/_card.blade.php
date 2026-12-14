<div class="panel">
    <h3>{{ $booking->house->name }}</h3>
    <p class="muted">{{ $booking->house->location }}</p>
    <p>Заезд: <strong>{{ $booking->check_in->format('d.m.Y') }}</strong><br>Выезд: <strong>{{ $booking->check_out->format('d.m.Y') }}</strong></p>
    <p>Гостей: {{ $booking->guests }}</p>
    <p>Стоимость: <strong>{{ number_format((float)$booking->total_price, 2, ',', ' ') }} ₽</strong></p>
    <p>Статус:
    @if($booking->status === 'pending')<span class="badge">Ожидает подтверждения</span>
    @elseif($booking->status === 'confirmed')<span class="badge" style="background:#d4edda; color:#155724;">Подтверждено</span>
    @else<span class="badge" style="background:#f8d7da; color:#721c24;">Отменено</span>@endif</p>
    @if($booking->customer_comment)<p class="muted">{{ $booking->customer_comment }}</p>@endif
    
    @if($booking->isCancellable())
    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Отменить бронирование?')">@csrf @method('PATCH')<button class="btn danger" type="submit">Отменить</button></form>
    @endif

    @if($booking->check_out->isPast())
        @php
            $userReview = $booking->reviews()->where('user_id', auth()->id())->first();
        @endphp
        
        @if($userReview)
            <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
            <div style="background: #f9f9f9; padding: 10px; border-radius: 8px;">
                <p style="margin: 0 0 5px 0;"><strong>Ваш отзыв:</strong> 
                    <span style="color: #f5a623;">{{ str_repeat('★', $userReview->rating) }}{{ str_repeat('☆', 5 - $userReview->rating) }}</span>
                </p>
                @if($userReview->comment)
                    <p style="margin: 0; font-size: 0.9em;" class="muted">{{ $userReview->comment }}</p>
                @endif
                @if(!$userReview->is_approved)
                    <p style="margin: 5px 0 0 0; font-size: 0.8em; color: #d9534f;">На модерации</p>
                @endif
            </div>
        @else
            <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
            <h4 style="margin-top: 0;">Оставить отзыв</h4>
            <form method="POST" action="{{ route('reviews.store', $booking) }}">
                @csrf
                <div class="field">
                    <label for="rating">Оценка</label>
                    <select id="rating" name="rating" required>
                        <option value="5">5 — Отлично</option>
                        <option value="4">4 — Хорошо</option>
                        <option value="3">3 — Нормально</option>
                        <option value="2">2 — Плохо</option>
                        <option value="1">1 — Ужасно</option>
                    </select>
                </div>
                <div class="field">
                    <label for="comment">Комментарий</label>
                    <textarea id="comment" name="comment" rows="3"></textarea>
                </div>
                <button class="btn secondary" type="submit">Оставить отзыв</button>
            </form>
        @endif
    @endif
</div>