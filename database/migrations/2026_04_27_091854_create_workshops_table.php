<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('address', 100);
            $table->decimal('rating', 2, 1)->default(0);
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE workshops ADD COLUMN geom geography(Point, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};