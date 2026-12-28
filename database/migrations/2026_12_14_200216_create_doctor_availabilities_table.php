<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // A previous MySQL migration attempt may have created the table before
        // failing while adding its foreign key. Repair that partial table safely.
        if (Schema::hasTable('doctor_availabilities')) {
            $database = DB::getDatabaseName();
            $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', $database)
                ->where('TABLE_NAME', 'doctor_availabilities')
                ->where('CONSTRAINT_NAME', 'doctor_availabilities_doctor_id_foreign')
                ->exists();

            if (! $foreignKeyExists) {
                Schema::table('doctor_availabilities', function (Blueprint $table) {
                    $table->foreign('doctor_id', 'doctor_availabilities_doctor_id_foreign')
                        ->references('id')->on('doctors')->cascadeOnDelete();
                });
            }

            $indexExists = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', $database)
                ->where('TABLE_NAME', 'doctor_availabilities')
                ->where('INDEX_NAME', 'doctor_availabilities_doctor_day_available_idx')
                ->exists();

            if (! $indexExists) {
                Schema::table('doctor_availabilities', function (Blueprint $table) {
                    $table->index(['doctor_id', 'day_of_week', 'available_on'], 'doctor_availabilities_doctor_day_available_idx');
                });
            }

            return;
        }

        Schema::create('doctor_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('slot_duration')->default(30);
            $table->date('available_on')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->index(['doctor_id', 'day_of_week', 'available_on'], 'doctor_availabilities_doctor_day_available_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_availabilities');
    }
};
