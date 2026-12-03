<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value')->unique();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['key'=>'tax_precent','value'=>'10','created_at'=> now(),'updated_at'=> now()],
            ['key'=>'shipping_cost','value'=>'50000','created_at'=> now(),'updated_at'=> now()],
            ['key'=>'free_shipping','value'=>'5000000','created_at'=> now(),'updated_at'=> now()]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
