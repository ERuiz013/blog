<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $guarded = ['id','created_id','updated_at'];
    use HasFactory;

    //RELACION DE UNO A MUCHOS INVERSA (comment-user)
    public function user(){
        return $this->belongsTo(User::class);
    }

    //RELACION DE UNO A MUCHOS INVERSA (comment-article)
    public function article(){
        return $this->belongsTo(Article::class);
    }
}
