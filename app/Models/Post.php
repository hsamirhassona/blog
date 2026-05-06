<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = ["title","body","user_id"];
    function user(){
        return $this->belongsTo(User::class); 

    }
}

