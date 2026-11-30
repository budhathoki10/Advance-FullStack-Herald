<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });

        if (DB::table('courses')->exists()) {
            $ownerId = DB::table('users')
                ->where('role', 'admin')
                ->orderBy('id')
                ->value('id')
                ?? DB::table('users')->orderBy('id')->value('id');

            if ($ownerId === null) {
                throw new LogicException('An existing user is required to own existing courses.');
            }

            DB::table('courses')
                ->whereNull('user_id')
                ->update(['user_id' => $ownerId]);
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
