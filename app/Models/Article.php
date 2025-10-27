<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = ['id','created_id','updated_at'];
    use HasFactory;

    //REALCION DE UNO A MUCHOS INVERSA (Article-user)
    public function user(){
        return $this->belongsTo(User::class);
    }

    //RELACION DE UNO A MUCHOS (ARTICLE-COMMENT)
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    //RELACION DE UNO A MUCHOS INVERSA (CATEGORY-ARTICLE)
    public function category(){
        return $this->belongsTo(Category::class);
    }
}
