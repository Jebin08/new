<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained('states')->cascadeOnDelete();
            $table->string('name', 100);
            $table->timestamps();
            $table->unique(['state_id', 'name']);
        });

        $now = now();
        $states = DB::table('states')->pluck('id', 'name');

        DB::table('districts')->insert([
            ['state_id' => $states['Tamil Nadu'], 'name' => 'Chennai', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Tamil Nadu'], 'name' => 'Coimbatore', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Tamil Nadu'], 'name' => 'Madurai', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Karnataka'], 'name' => 'Bengaluru', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Karnataka'], 'name' => 'Mysuru', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Kerala'], 'name' => 'Kochi', 'created_at' => $now, 'updated_at' => $now],
            ['state_id' => $states['Kerala'], 'name' => 'Kozhikode', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('districts');
    }
};
