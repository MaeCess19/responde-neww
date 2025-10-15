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
        // Check if username column already exists
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->after('name');
            });
        }
        
        // Update existing users to have usernames based on their email
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            if (empty($user->username)) {
                $username = str_replace('@', '_', $user->email);
                $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username);
                $user->username = $username;
                $user->save();
            }
        }
        
        // Now make username unique and not nullable
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};
