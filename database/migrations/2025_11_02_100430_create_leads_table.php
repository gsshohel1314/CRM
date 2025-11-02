<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('phone')->unique();
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->text('lead_details')->nullable();
            $table->date('followup_date');
            $table->enum('priority', ['High', 'Medium', 'Low'])->default('Medium');
            $table->enum('status', [
                'New Lead', 'In Followup', 'Potential', 'High Potential',
                'Converted', 'Unqualified', 'Lost'
            ])->default('New Lead');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
