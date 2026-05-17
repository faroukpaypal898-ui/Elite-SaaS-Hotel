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
        // 1. Migrate roles logically
        // We use query builder to avoid issues with model events/scopes if they rely on the role column
        $users = \Illuminate\Support\Facades\DB::table('users')->get();
        
        foreach ($users as $user) {
            $userModel = \App\Models\User::find($user->id);
            if (!$userModel) continue;

            $legacyRole = $user->role;
            
            if ($legacyRole === 'admin') {
                if ($user->hotel_id) {
                    $userModel->assignRole('Hotel Admin');
                } else {
                    $userModel->assignRole('Super Admin');
                }
            } elseif ($legacyRole === 'user' || $legacyRole === 'customer') {
                $userModel->assignRole('Customer');
            }
        }

        // 2. Drop the column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->nullable();
        });

        // Re-populating is tricky as it's a lossy operation, 
        // but we can try reverse mapping
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            if ($user->hasRole('Super Admin') || $user->hasRole('Hotel Admin')) {
                \Illuminate\Support\Facades\DB::table('users')
                    ->where('id', $user->id)
                    ->update(['role' => 'admin']);
            } elseif ($user->hasRole('Customer')) {
                \Illuminate\Support\Facades\DB::table('users')
                    ->where('id', $user->id)
                    ->update(['role' => 'user']);
            }
        }
    }
};
