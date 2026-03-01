<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // Backup data users
        $users = DB::table('users')->get();

        // Disable foreign key checks
        DB::statement('PRAGMA foreign_keys = OFF');

        // Drop tabel lama
        Schema::dropIfExists('users');

        // Buat ulang dengan constraint baru (pakai string biasa, bukan enum)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('kasir'); // string biasa, tidak pakai enum
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // Restore data
        foreach ($users as $user) {
            DB::table('users')->insert([
                'id'                => $user->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password'          => $user->password,
                'role'              => $user->role,
                'is_active'         => $user->is_active,
                'remember_token'    => $user->remember_token,
                'created_at'        => $user->created_at,
                'updated_at'        => $user->updated_at,
            ]);
        }

        // Re-enable foreign key checks
        DB::statement('PRAGMA foreign_keys = ON');
    }

    public function down(): void
    {
        //
    }
};