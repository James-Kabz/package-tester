<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::create('mpesa_b2c_requests', function (Blueprint $table) {
            $table->id();
            $table->string('conversation_id')->nullable();
            $table->string('originator_conversation_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('phone');
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending');
            $table->json('request_payload');
            $table->json('response_payload')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('mpesa_b2c_requests');
    }
};
