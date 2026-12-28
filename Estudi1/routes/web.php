<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//1
Route::get('/', function(){
    return 'Bienvenido a la pagina de inicio';
    });

//2
Route::get('/acerca-de', function(){
    return 'Esta es la página de información sobre nosotros';
    });
Route::get('/contacto', function(){
    return 'Escríbenos a info@ejemplo.com';
    });

//3
Route::post('/articulos', function(){
    return 'Artículo guardado con éxito.';
    });

//4
Route::put('/articulos/{id}', function($id) {
    return "Artículo con ID $id reemplazado.";
});

Route::patch('/articulos/{id}', function ($id) {
    return "Artículo con ID $id modificado parcialmente.";
});

//5
Route::delete('/articulos/{id}', function(){
    return "Artículo con ID {id} eliminado.";
});