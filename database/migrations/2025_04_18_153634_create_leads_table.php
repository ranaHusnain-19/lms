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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('lead_type', ['Buyer', 'Seller', 'Buyer/Seller']);
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('zillow_estimate')->nullable();
            $table->enum('owner_occupied', ['Yes', 'No'])->nullable();
            $table->enum('tenant_present', ['Yes', 'No'])->nullable();
            $table->enum('property_ownership', ['Self', 'Co-Own'])->nullable();
            $table->enum('time_frame_to_sell', ['ASAP', 'Will decide later', 'N/A'])->nullable();
            $table->string('appoint_time')->nullable();
            $table->string('lead_generator_name')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('lead_status', ['Assigned', 'Unassigned'])->default('Unassigned');      
        
            $table->foreignId('realtor_id')->nullable()->constrained('users')->onDelete('set null');
        
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
