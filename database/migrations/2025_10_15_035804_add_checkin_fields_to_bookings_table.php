<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Kode booking (kalau belum ada)
            if (!Schema::hasColumn('bookings', 'booking_code')) {
                $table->string('booking_code')->nullable()->after('id');
            }

            // Status check-in (kalau belum ada)
            if (!Schema::hasColumn('bookings', 'checkin_status')) {
                $table->string('checkin_status')->default('pending')->after('payment_status');
            }

            // Waktu check-in (kalau belum ada)
            if (!Schema::hasColumn('bookings', 'checkin_at')) {
                $table->timestamp('checkin_at')->nullable()->after('checkin_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'checkin_at')) {
                $table->dropColumn('checkin_at');
            }
            if (Schema::hasColumn('bookings', 'checkin_status')) {
                $table->dropColumn('checkin_status');
            }
            // biasanya booking_code dibiarkan (dipakai front/back), jadi tidak di-drop
        });
    }
};
