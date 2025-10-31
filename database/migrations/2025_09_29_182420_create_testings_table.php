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
//testing table.

    Schema::create('testings', function (Blueprint $table) {
        $table->id();
        $table->string('testing_id', 12)->unique(); // Unique 12-digit auto code
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); 
        $table->string('testing_code');  
        $table->integer('roll_number');
        $table->string('testing_type'); // Sub-modular grouping
        $table->enum('status', ['pending','passed','failed'])->default('pending');
        $table->longText('remarks')->nullable();
        $table->string('tested_by')->nullable();
        $table->string('result')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testings');
    }
};
