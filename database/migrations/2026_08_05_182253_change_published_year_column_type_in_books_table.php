<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ChangePublishedYearColumnTypeInBooksTable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE books MODIFY published_year SMALLINT UNSIGNED NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE books MODIFY published_year YEAR NULL');
    }
}
