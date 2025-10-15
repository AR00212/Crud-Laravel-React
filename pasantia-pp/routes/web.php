<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homeController;
use App\Http\Controllers\ProductoController;



Route::get('producto',[ProductoController::class,'index']);
Route::get('producto/create',[ProductoController::class,'create']);
Route::get('producto/{variable}',[ProductoController::class,'show']);

/*
Route::get('/',homeController::class);
Route::controller(ProductoController::class)->group(function (){
    Route::get('producto','index');
    Route::get('producto/create','create');
    Route::get('producto/{variable}','show');
});




*/
Route::get('/', function () {
    return view('welcome');
});

//2. RUTA  RETORNANDO UN MENSAJE 
Route::get('mensaje', function () {
    return "bienvenidos";
});
//3.RUTA RECIBIENDO UNA VARIABLE {}
Route::get('producto/{variable}', function ($variable) {
    return " Nombre de producto: $variable "; 
});
//4.RUTA CON SUBDIRECTORIO
Route::get('producto/crear', function () {
    return "Aqui se creara un nuevo producto ";
});
//5. RUTA RECIBIENDO  DOS VARIABLES
Route::get('producto/{variable}/{variable2}', function ($variable1,$variable2) {
    return "Nombre del primer producto: $variable1 y Nombre del segundo producto: $variable2";
});
//6. RUTA RECIBIENDO UNA O DOS VARIABLES
Route::get('producto/{variable}/{variable2?}', function ($variable1,$variable2=null) {
    if($variable2){
        return "Nombre del primer producto: $variable1 y Nombre del segundo producto: $variable2";
    }else{
        return "Nombre del primer producto: $variable1 y Nombre del segundo producto: $variable2";
    }
    
});


