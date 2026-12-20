<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->string('destination_url');
            $table->string('placement');
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->unsignedBigInteger('price')->default(0);
            $table->string('status')->default('active');
            $table->timestamps();

            $table->index(['placement', 'status', 'start_at', 'end_at'], 'sponsors_active_placement_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsors');
    }
};
