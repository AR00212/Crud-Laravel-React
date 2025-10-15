<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeController extends Controller
{
    public function __invoke()
    {
        return view('welcome'); //vista de bien venida 
    }
    
    public function index()
    {
        return "bienvenidos"; 
    }
    public function create()
    {
        return "aqui se creara un nuveo proyecto"; 
    }
    public function show($producto)
    {
        return "Nombre de producto: $producto"; 
    }

}
