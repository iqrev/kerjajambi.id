<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slug_redirects', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 32);
            $table->string('old_slug', 255);
            $table->string('new_slug', 255);
            $table->timestamps();

            $table->unique(['type', 'old_slug']);
            $table->index(['type', 'new_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slug_redirects');
    }
};
