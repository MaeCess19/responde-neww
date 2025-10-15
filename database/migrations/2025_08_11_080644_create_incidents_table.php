<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('incidents')) {
            // Create the table if it doesn't exist
            Schema::create('incidents', function (Blueprint $table) {
                $table->id();
                $table->string('reference_code')->unique();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('incident_type');
                $table->string('location');
                $table->string('status')->default('Pending');
                $table->timestamps();
            });
        } else {
            // If the table exists but missing column, add it
            Schema::table('incidents', function (Blueprint $table) {
                if (!Schema::hasColumn('incidents', 'reference_code')) {
                    $table->string('reference_code')->unique()->after('id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('incidents')) {
            Schema::dropIfExists('incidents');
        }
    }
};
