<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table): void {
            $table->string('city_slug')->nullable()->index()->after('city');
        });

        Schema::table('companies', function (Blueprint $table): void {
            $table->string('village')->nullable()->after('district_id');
        });

        Schema::table('jobs', function (Blueprint $table): void {
            $table->string('village')->nullable()->after('district_id');
            $table->string('map_url')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('districts', function (Blueprint $table): void {
            $table->dropIndex(['city_slug']);
            $table->dropColumn('city_slug');
        });

        Schema::table('companies', function (Blueprint $table): void {
            $table->dropColumn('village');
        });

        Schema::table('jobs', function (Blueprint $table): void {
            $table->dropColumn(['village', 'map_url']);
        });
    }
};
