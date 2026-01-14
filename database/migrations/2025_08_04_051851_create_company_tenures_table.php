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
        Schema::create('company_tenures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finance_id')->constrained('finance_companies')->onDelete('cascade');
            $table->integer('tenure_period')->nullable();
            $table->decimal('tenure_fee', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_tenures');
    }
};
