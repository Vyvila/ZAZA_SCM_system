<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id('po_id');
            $table->foreignId('request_id')->references('request_id')->on('purchase_requests');
            $table->foreignId('approved_by')->references('user_id')->on('users');
            $table->decimal('budget', 15, 2);
            $table->enum('status', ['Draft', 'PendingApproval', 'Approved', 'Rejected', 'Sent', 'Confirmed', 'RejectedBySupplier', 'Completed']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};