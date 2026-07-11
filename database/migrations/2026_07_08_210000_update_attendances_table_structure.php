<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
            $table->dropColumn('trainer_id');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['batch_id']);
        });

        DB::statement('ALTER TABLE attendances CHANGE `date` `attendance_date` DATE NOT NULL');
        DB::statement("ALTER TABLE attendances MODIFY `status` VARCHAR(20) NOT NULL DEFAULT 'Present'");
        DB::statement('ALTER TABLE attendances MODIFY `batch_id` BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE attendances ADD `remarks` TEXT NULL AFTER `status`');

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('batch_id')
                ->references('id')
                ->on('student_batches')
                ->cascadeOnDelete();

            $table->unique(
                ['student_id', 'batch_id', 'attendance_date'],
                'attendances_student_batch_date_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_student_batch_date_unique');
            $table->dropForeign(['batch_id']);
        });

        DB::statement('ALTER TABLE attendances DROP COLUMN `remarks`');
        DB::statement("ALTER TABLE attendances MODIFY `status` TINYINT(1) NOT NULL DEFAULT 1");
        DB::statement('ALTER TABLE attendances CHANGE `attendance_date` `date` DATE NOT NULL');
        DB::statement('ALTER TABLE attendances MODIFY `batch_id` BIGINT UNSIGNED NULL');

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('batch_id')
                ->references('id')
                ->on('student_batches')
                ->nullOnDelete();

            $table->foreignId('trainer_id')
                ->after('student_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }
};
