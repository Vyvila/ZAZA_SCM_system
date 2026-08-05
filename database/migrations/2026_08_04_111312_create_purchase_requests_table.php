<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->foreignId('requested_by')->references('user_id')->on('users');
            $table->dateTime('request_date');
            $table->enum('status', ['Pending', 'Reviewed', 'Converted', 'Cancelled']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};