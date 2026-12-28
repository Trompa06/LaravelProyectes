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

//6
Route::get('/articulos/{categoria}/{slug}', function($categoria, $slug) {
    return "Categoria $categoria y slug $slug";
});

//7
Route::get('/saludar/{nombre?}', function($nombre = 'Invitado') {
    return "Hola a $nombre" ;
});

//8
Route::get('/usuarios/{id}', function($id){
    return "Perfil $id";
})->where('id', '[0-9]+');

//9
Route::get('/usuarios/{id}/{slug}', function($id){
    return 'hola';
})->where('id', '[0-9]+')->where('slug', '[a-z0-9-]+');

//10
Route::match(['get', 'post'], '/contacto', function(Request $request) {
    if ($request->isMethod('post')) {
        return 'Formulario procesado con éxito.';
    }

    return 'Aquí se mostraría el formulario de contacto.';
});

//11
Route::any('/proxy', function (Request $request) {
    return 'Método recibido: ' . $request->method();
});

//12
Route::post('/api/eco', function (Request $request) {
    $nombre = $request->input('nombre');

    return "Recibido: $nombre";
});

//13
Route::get('/api/handshake', function(){
    return response("Conexión establecida", 200)
    ->header('Content-Type', 'text/plain')
    ->header('X-App-Version', '1.0.5');
});

//14
Route::get('/perfil/privado', function() {
    return response("Acceso denegado: credenciales insuficientes", 403)
    ->header('X-Reason:', 'Invalid-Token');
});