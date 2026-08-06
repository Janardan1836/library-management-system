<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyBooksTableAddRelations extends Migration
{
    public function up()
    {
        Schema::table('books', function (Blueprint $table) {
            // Drop old plain-text columns
            $table->dropColumn(['author', 'category']);

            // Foreign keys to new dedicated tables
            $table->foreignId('author_id')
                  ->nullable()
                  ->after('title')
                  ->constrained('authors')
                  ->nullOnDelete();

            $table->foreignId('category_id')
                  ->nullable()
                  ->after('author_id')
                  ->constrained('categories')
                  ->nullOnDelete();

            // New nullable book detail columns
            $table->string('isbn')->nullable()->after('category_id');
            $table->string('publisher')->nullable()->after('isbn');
            $table->year('published_year')->nullable()->after('publisher');
            $table->text('description')->nullable()->after('published_year');
            $table->string('cover_image')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['author_id']);
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'author_id',
                'category_id',
                'isbn',
                'publisher',
                'published_year',
                'description',
                'cover_image',
            ]);

            $table->string('author')->after('title');
            $table->string('category')->after('author');
        });
    }
}
