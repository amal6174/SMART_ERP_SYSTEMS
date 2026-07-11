<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fees', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status'); // cash, bank, upi, cheque
            $table->date('payment_date')->nullable()->after('payment_method');
            $table->text('remarks')->nullable()->after('payment_date');
        });
    }

    public function down(): void
    {
        Schema::table('fees', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_date', 'remarks']);
        });
    }
};
