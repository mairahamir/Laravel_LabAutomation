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
   //status column.
{
    Schema::table('testings', function (Blueprint $table) {
        $table->enum('status', ['pending', 'passed', 'failed'])
              ->default('pending')
              ->change();
    });
}


    /**
     * Reverse the migrations.
     */
  public function down()
{
    Schema::table('testings', function (Blueprint $table) {
        $table->string('status')->change();
    });
}

};
