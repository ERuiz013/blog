<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id','created_id','updated_at'];
    use HasFactory;

    //RELACION DE UNO A MUCHOS (article-category)
    public function articles(){
        return $this->hasMany(Article::class);
    }
}
