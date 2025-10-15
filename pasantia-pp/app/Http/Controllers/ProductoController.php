<?php

namespace App\Http\Controllers;


use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller

{
     public function index()
    {
        return view ("productos.index");
    }
    public function create()
    {
        return view ("productos.create"); 
    }
    public function show($producto)
    {
        return view ("productos.show", ['producto' => $producto]); 
    }
    public function mostrar($pro){
        objeto:
        $pro=Producto::find($pro);
        $cat_id=$pro->categoria_id;
        $categoria = Categoria::find($cat_id);
        return view('mostrar', compact('pro','categoria'));
}
}
