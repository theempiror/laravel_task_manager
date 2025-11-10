<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestPostgres extends Model
{
    protected $table = 'test_postgres';

    protected $fillable = [
        'data',
    ];

}
