<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        $now = now();

        DB::table('states')->insert([
            ['name' => 'Tamil Nadu', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Karnataka', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kerala', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};
