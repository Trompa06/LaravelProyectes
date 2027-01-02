<?php

use App\Http\Controllers\NotaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ArticulosController;

Route::get('/', function () {
    return view('welcome');
});

/*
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
Route::delete('/articulos/{id}', function($id){
    return "Artículo con ID $id eliminado.";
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
Route::get('/usuarios/{id}/{slug}', function($id, $slug){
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
    ->header('X-Reason', 'Invalid-Token');
});

//15 repetitivo

//16 aun no hecho eloquente

//17
Route::get('/exportar/usuarios.csv', function() {
    $contenido = "id, nombre\n1, Ana\n2, Luis\n";

    return response($contenido)
    ->header('Content-Type', 'text/csv')
    ->header('Content-Disposition', 'attachment; filename="usuarios.csv"');
});

//18
Route::get('/admin/dashboard', function () {
    return response()
        ->view('errors.forbidden', ['user' => 'Alice'], 403)
        ->header('X-Security-Log', 'Intento-Fallido');
});

//19
Route::get('/inicio', function() {
    return redirect('/dashboard', 301);
});

//20
Route::get('/api/articulos/{id}', function($id) {
    if ((int) $id > 100) {
        return response(json_encode(['error' => 'Articulo no encontrado']), 404)
            ->header('Content-Type', 'application/json');
    }

    return response(json_encode([
        'id' => (int) $id,
        'titulo' => 'Artículo de ejemplo',
    ]), 200)
        ->withHeaders([
            'Content-Type' => 'application/json',
            'X-Fuente' => 'demo',
        ]);
})->where('id', '[0-9]+');
*/
/*
//3 blade
Route::get('/contacto', [PaginaController::class, 'mostrarContacto']);

//4 blade
Route::resource('posts', PostController::class);

//5 blade
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);

//8 blade
Route::get('/pots/{id}', [PostController::class, 'show'])->name('posts.show');

//9 blade
Route::get('/usuarios', function () {
    return view('index');
})->name('usuarios.index');

Route::get('/probar-flash/{id}', [UsuarioController::class, 'destroy']);

//10 blade
Route::get('/comentario', [PaginaController::class, 'comentario']);

//12 blade
Route::get('/estado', [UsuarioController::class, 'estado']);

//19 blade
Route::get('/productos', [ProductoController::class, 'index']);
*/

//1 Formulario
Route::get('/articulos/crear',  [ArticulosController::class, 'create'])
    ->name('articulos.create');

Route::post('/articulos', [ArticulosController::class, 'store'])
    ->name('articulos.store');

//6 Formulario
Route::get('/articulos', [ArticulosController::class, 'index'])
    ->name('articulos.index');

//7 Formulario
Route::get('/articulos/{articulo}/editar', [ArticulosController::class, 'edit'])
    ->name('articulos.edit');

Route::put('/articulos/{articulo}', [ArticulosController::class, 'update'])
    ->name('articulos.update');

//16 Formularios
Route::get('articulos/buscar', function (Request $request) {
    $q = $request->query('q');

    $articulos = \App\Models\Articulo::where('titulo', 'like', "%{$q}%")->get();

    return view('articulos.buscar', compact('articulos', 'q'));
})->name('articulos.buscar');

//18 formularios
Route::delete('articulos/{articulo}', [ArticulosController::class, 'destroy'])
    ->name('articulos.destroy');

//20 formularios
Route::resource('notas', NotaController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);