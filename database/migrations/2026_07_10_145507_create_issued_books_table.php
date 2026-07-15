<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIssuedBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('issued_books', function (Blueprint $table) {

            $table->id();

            // Book Foreign Key
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->onDelete('cascade');

            // User Foreign Key
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Dates
            $table->date('issue_date');

            $table->date('due_date');

            $table->date('return_date')->nullable();

            // Status
            $table->string('status')->default('Issued');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('issued_books');
    }
}