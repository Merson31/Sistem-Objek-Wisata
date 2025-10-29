<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('electronic_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->foreignId('tourist_attraction_id')->constrained('tourist_attractions')->onDelete('cascade');
            $table->decimal('ticket_price_international', 10, 2);
            $table->decimal('ticket_price_adult', 10, 2);
            $table->decimal('ticket_price_researcher', 10, 2);
            $table->decimal('ticket_price_child', 10, 2);
            $table->string('payment_method', 50);
            $table->string('account_holder_name', 100);
            $table->string('account_number', 20);
            $table->decimal('foundation_retribution', 5, 2)->default(0);
            $table->decimal('government_retribution', 5, 2)->default(0);
            $table->timestamps();

            $table->index(['admin_id', 'tourist_attraction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electronic_tickets');
    }
};
