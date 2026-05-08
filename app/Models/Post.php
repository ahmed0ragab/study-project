<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    public $fillable = [
        'title',
        'content'
    ];

    protected  function casts(){
        return [
            'created_at'=>'datetime:Y-m-d',
        ];
    }
}
