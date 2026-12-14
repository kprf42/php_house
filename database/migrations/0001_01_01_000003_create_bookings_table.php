
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('house_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('check_in');
            $table->date('check_out');

            $table->unsignedSmallInteger('guests');

            $table->decimal('total_price', 10, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
            ])->default('pending');

            $table->text('customer_comment')->nullable();

            $table->timestamps();

            $table->index([
                'house_id',
                'status',
                'check_in',
                'check_out',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
