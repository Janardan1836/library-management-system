<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropLibraryUsersTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('library_users');
    }

    public function down()
    {
        Schema::create('library_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('password');
            $table->timestamps();
        });
    }
}
