<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryUser extends Model
{
    protected $table = 'library_users';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
    ];
}