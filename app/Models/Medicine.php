<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $table = 'posts';
    protected $fillable = [
        'name',
        'quantity',
        'price',
    ];
}
