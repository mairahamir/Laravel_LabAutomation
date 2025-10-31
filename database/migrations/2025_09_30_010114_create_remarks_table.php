<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemarksTable extends Migration
{
    //remarks table
    public function up()
    {
        Schema::create('remarks', function (Blueprint $table) {
            $table->id();
            $table->string('testing_id', 12); // foreign key to testing_records
            $table->string('criteria');
            $table->string('expected_output');
            $table->string('actual_output');
            $table->enum('result', ['Pass', 'Fail']);
            $table->text('comments')->nullable();
            $table->timestamps();

            $table->foreign('testing_id')
                  ->references('testing_id')
                  ->on('testing')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('remarks');
    }
}
