<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained()->cascadeOnDelete();
            $table->string('external_id');
            $table->unsignedTinyInteger('status');
            $table->unsignedTinyInteger('shift');
            $table->unsignedInteger('gross_cents');
            $table->date('shift_date');
            $table->timestamp('sold_at');
            $table->timestamps();

            $table->unique(['creator_id', 'external_id']);
            $table->index(['creator_id', 'shift_date']);
            $table->index(['shift_date', 'sold_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
