<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('mpesa_b2c_callbacks', function (Blueprint $table) {
            $table->id();
            $table->string('result_type')->nullable();
            $table->string('result_code')->nullable();
            $table->string('result_desc')->nullable();
            $table->string('originator_conversation_id')->nullable();
            $table->string('conversation_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->json('payload');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('mpesa_b2c_callbacks');
    }
};
