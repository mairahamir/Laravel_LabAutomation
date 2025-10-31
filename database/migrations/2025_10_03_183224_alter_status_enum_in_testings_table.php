<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

     //here i am modifying status column
  public function up()
{
    DB::statement("ALTER TABLE testings MODIFY status ENUM('pending','passed','failed','sent_to_cpri','approved') DEFAULT 'pending'");
}

public function down()
{
    DB::statement("ALTER TABLE testings MODIFY status ENUM('pending','passed','failed') DEFAULT 'pending'");
}
};
