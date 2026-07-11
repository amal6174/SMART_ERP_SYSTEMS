<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->string('position')->nullable()->after('company_name');      // Job title/role
            $table->string('location')->nullable()->after('position');          // City/remote
            $table->date('placement_date')->nullable()->after('location');      // Date of joining
            $table->text('remarks')->nullable()->after('placement_date');       // Additional notes
        });
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropColumn(['position', 'location', 'placement_date', 'remarks']);
        });
    }
};
