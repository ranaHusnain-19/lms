<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->onDelete('cascade');
            $table->foreignId('realtor_id')->constrained('users')->onDelete('cascade');
            $table->enum('report_type', ['initial_contact', 'subsequent_contact']);
            $table->enum('initial_contact_result', ['Y', 'N'])->nullable();
            $table->string('contact_date_time')->nullable();
            $table->text('report_content');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('lead_id');
            $table->index('realtor_id');
            $table->index('report_type');
        });
    }

    /**
     * Reverse the migrations.
     */
     public function down()
    {
        Schema::dropIfExists('reports');
    }
};
