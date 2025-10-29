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
        Schema::create('ticket_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('electronic_ticket_id')->constrained('electronic_tickets')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('purchase_date');
            $table->timestamp('valid_until')->nullable();
            $table->unsignedInteger('visitor_count');
            $table->date('visit_date'); 
            $table->unsignedInteger('international_ticket_quantity'); 
            $table->unsignedInteger('male_international_ticket_quantity')->default(0);
            $table->unsignedInteger('female_international_ticket_quantity')->default(0);
            $table->string('international_visitor_country')->nullable();
            $table->unsignedInteger('adult_ticket_quantity');
            $table->unsignedInteger('male_adult_ticket_quantity')->default(0);
            $table->unsignedInteger('female_adult_ticket_quantity')->default(0);
            $table->unsignedInteger('researcher_ticket_quantity');
            $table->unsignedInteger('male_researcher_ticket_quantity')->default(0);
            $table->unsignedInteger('female_researcher_ticket_quantity')->default(0);
            $table->unsignedInteger('child_ticket_quantity'); 
            $table->unsignedInteger('male_child_ticket_quantity')->default(0);
            $table->unsignedInteger('female_child_ticket_quantity')->default(0);
            $table->decimal('total_price', 10, 2);
            $table->decimal('foundation_revenue', 10, 2)->default(0); 
            $table->decimal('government_revenue', 10, 2)->default(0); 
            $table->enum('payment_option', ['bayar_sekarang', 'bayar_nanti']); 
            $table->enum('payment_status', ['belum_bayar', 'menunggu', 'sukses', 'bayar_ditempat', 'tidak_valid']); 
            $table->string('payment_receipt', 100)->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_orders');
    }
};
