<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserBookTable extends Migration
{
    public function up()
    {
       Schema::create('user_book', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('user_id');
    $table->unsignedBigInteger('book_id');

    $table->date('issue_date');
    $table->date('due_date');

    $table->string('status')->default('Pending');

    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('user_book');
    }
}