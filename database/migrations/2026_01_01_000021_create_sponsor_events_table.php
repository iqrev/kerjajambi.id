<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sponsors', function (Blueprint $table): void {
            $table->unsignedBigInteger('impressions_count')->default(0)->after('price');
            $table->unsignedBigInteger('clicks_count')->default(0)->after('impressions_count');
        });

        Schema::create('sponsor_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sponsor_id')->constrained('sponsors')->cascadeOnDelete();
            $table->string('placement', 64);
            $table->string('event_type', 32);
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['sponsor_id', 'event_type', 'created_at']);
            $table->index(['placement', 'event_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsor_events');

        Schema::table('sponsors', function (Blueprint $table): void {
            $table->dropColumn(['impressions_count', 'clicks_count']);
        });
    }
};
