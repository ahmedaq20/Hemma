<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('name');
            }
        });

        $usedUsernames = [];

        DB::table('users')
            ->select(['id', 'email', 'name', 'username'])
            ->orderBy('id')
            ->get()
            ->each(function ($user) use (&$usedUsernames): void {
                if (filled($user->username)) {
                    $usedUsernames[$user->username] = true;

                    return;
                }

                $emailPrefix = Str::before((string) $user->email, '@');
                $base = Str::slug($emailPrefix) ?: Str::slug((string) $user->name) ?: 'user';
                $base = str_replace('-', '_', $base);
                $candidate = $base;
                $counter = 1;

                while (isset($usedUsernames[$candidate]) || DB::table('users')->where('username', $candidate)->exists()) {
                    $candidate = $base.'_'.$counter++;
                }

                $usedUsernames[$candidate] = true;

                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['username' => $candidate]);
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            }
        });
    }
};
