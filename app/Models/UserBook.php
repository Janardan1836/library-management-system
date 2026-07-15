<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Book;
use App\Models\User;

class UserBook extends Model
{
    protected $table = 'user_book';


    protected $fillable = [
        'user_id',
        'book_id',
        'issue_date',
        'due_date',
        'status',
    ];



    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}