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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('time');
            $table->string('type');
            $table->string('payment');
            $table->integer('count');
            $table->foreignId('furniture_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /*
    date:date
    time:time
    type string
    payment string
    count: integer
    create_at timestamp
    update_at. timestamp
    furniture_id: usignedBiginteger
    user_id usignedBiginteger
    */

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
