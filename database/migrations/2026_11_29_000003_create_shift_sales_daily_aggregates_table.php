<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_sales_daily_aggregates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('shift');
            $table->unsignedInteger('gross_cents');
            $table->date('shift_date');
            $table->timestamps();

            $table->unique(['creator_id', 'shift_date', 'shift'], 'shift_sales_daily_aggregates_grain_unique');
            $table->index('shift_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_sales_daily_aggregates');
    }
};
