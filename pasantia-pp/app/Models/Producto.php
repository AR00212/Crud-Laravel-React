<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Producto extends Model
{
    use HasFactory;
   // protected $table = 'users';
     protected $table = 'productos';
     
    public function categorias(){
        return $this->belongsTo('App\Models\Categoria');
    }
    
}
