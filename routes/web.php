<?php
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\InventarioController;
use App\Models\Producto;
use App\Models\Categoria;
use App\Http\Controllers\admin\PedidoController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\admin\ContentBlockController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/carrito/agregar', [App\Http\Controllers\CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito/mostrar', [App\Http\Controllers\CarritoController::class, 'mostrar'])->name('carrito.mostrar');
Route::post('/carrito/modificar', [App\Http\Controllers\CarritoController::class, 'modificar'])->name('carrito.modificar');
Route::post('/carrito/eliminar', [App\Http\Controllers\CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::post('/pago/index', [App\Http\Controllers\PagoController::class, 'index'])->name('pago.index');
Route::get('/perfil/editar', [App\Http\Controllers\PerfilController::class, 'editar'])->name('perfil.editar');
Route::post('/perfil/registrar', [App\Http\Controllers\PerfilController::class, 'registrar'])->name('perfil.registrar');
Route::get('/perfil/modificar', [App\Http\Controllers\PerfilController::class, 'modificar'])->name('perfil.modificar');
Route::post('/pago/aplicardescuento', [App\Http\Controllers\PagoController::class, 'aplicarDescuento'])->name('pago.aplicardescuento');
Route::post('/paymets/pay', [App\Http\Controllers\PaymentController::class, 'pay'])->name('pay');
Route::get('paymets/approval', [App\Http\Controllers\PaymentController::class, 'approval'])->name('approval');
Route::get('paymets/cancelled', [App\Http\Controllers\PaymentController::class, 'cancelled'])->name('cancelled');


Route::get('/admin/login', function(){
    return view('admin/login');
});
Route::post('/admin/login', [App\Http\Controllers\admin\LoginController::class, 'login'])->name('admin.login');

Route::group(['middleware'=> ['is_admin']], function(){
    Route::get('/admin/home', [App\Http\Controllers\admin\PedidoController::class, 'index'])->name('pedido.index');
    Route::get('admin/item/{id}', [App\Http\Controllers\admin\PedidoController::class, 'mostrar'])->name('pedido_item');
    Route::post('/admin/pedido/seguimiento', [App\Http\Controllers\admin\PedidoController::class, 'seguimiento'])->name('pedido.seguimiento');
    Route::post('/admin/pedido/filtrar', [App\Http\Controllers\admin\PedidoController::class, 'filtrar'])->name('pedido.filtrar');
    Route::get('/admin/producto/index', [App\Http\Controllers\admin\ProductoController::class, 'index'])->name('producto.index');
    Route::get('/admin/cliente/index', [App\Http\Controllers\admin\ClienteController::class, 'index'])->name('cliente.index');
    Route::post('/admin/cliente/filtrar', [App\Http\Controllers\admin\ClienteController::class, 'filtrar'])->name('cliente.filtrar');
    Route::get('/admin/cliente/agregar', [App\Http\Controllers\Admin\ClienteController::class, 'crear'])
    ->name('cliente.agregar');
    Route::post('/admin/cliente/registrar', [App\Http\Controllers\admin\ClienteController::class, 'registrar'])->name('cliente.registrar');
    Route::post('/admin/cliente/eliminar', [App\Http\Controllers\admin\ClienteController::class, 'eliminar'])->name('cliente.eliminar');
    Route::get('/admin/cliente/editar/{id}', [App\Http\Controllers\admin\ClienteController::class, 'editar'])->name('cliente.editar');

    Route::post('/admin/producto/filtrar', [App\Http\Controllers\admin\ProductoController::class, 'filtrar'])->name('producto.filtrar');
    Route::get('/admin/producto/agregar', function () {
        $categorias = Categoria::orderBy('nombre')->get(['id','nombre']);
        $producto = new Producto(); 
        return view('admin.formularioProducto', compact('categorias','producto'));
    })->name('producto.agregar');
    Route::post('/admin/producto/registrar', [App\Http\Controllers\admin\ProductoController::class, 'registrar'])->name('producto.registrar');
    Route::post('/admin/producto/eliminar', [App\Http\Controllers\admin\ProductoController::class, 'eliminar'])->name('producto.eliminar');
    Route::get('/admin/producto/editar/{id}', [App\Http\Controllers\admin\ProductoController::class, 'editar'])->name('producto.editar');
//Categorias
Route::get('/admin/categorias', [App\Http\Controllers\admin\CategoriaController::class, 'index'])->name('categoria.index');
Route::get('/admin/categorias/create', [App\Http\Controllers\admin\CategoriaController::class, 'create'])->name('categoria.create');
Route::post('/admin/categorias', [App\Http\Controllers\admin\CategoriaController::class, 'store'])->name('categoria.store');
Route::get('/admin/categorias/{categoria}/edit', [App\Http\Controllers\admin\CategoriaController::class, 'edit'])->name('categoria.edit');
Route::put('/admin/categorias/{categoria}', [App\Http\Controllers\admin\CategoriaController::class, 'update'])->name('categoria.update');
Route::delete('/admin/categorias/{categoria}', [App\Http\Controllers\admin\CategoriaController::class, 'destroy'])->name('categoria.destroy');
Route::get('/admin/dashboard', [App\Http\Controllers\admin\PedidoController::class, 'dashboard'])->name('admin.pedido.dashboard');
Route::get('/admin/pedidos/export/pdf', [App\Http\Controllers\admin\PedidoController::class, 'exportPdf'])->name('admin.pedidos.export.pdf');

//Inventario
Route::prefix('admin')->name('inventario.')->group(function () {
    Route::get('inventario', [InventarioController::class, 'index'])->name('index');
    Route::get('inventario/{producto}/kardex', [InventarioController::class, 'kardex'])->name('kardex');
    Route::get('inventario/{producto}/movimiento', [InventarioController::class, 'crearMovimiento'])->name('movimiento.create');
    Route::post('inventario/{producto}/movimiento', [InventarioController::class, 'guardarMovimiento'])->name('movimiento.store');
});
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/pedidos/unread-count', [PedidoController::class, 'unreadCount'])->name('pedidos.unread');
    Route::post('/pedidos/mark-seen',   [PedidoController::class, 'markSeen'])->name('pedidos.seen'); // opcional
});
// Bloque de administración
Route::prefix('admin')->name('admin.')->group(function () {
    // Páginas
    Route::resource('pages', PageController::class);

    // Content blocks dentro de páginas
    Route::prefix('pages/{page}/content-blocks')->name('content_blocks.')->group(function () {
        Route::get('/', [ContentBlockController::class, 'index'])->name('index');
        Route::get('create', [ContentBlockController::class, 'create'])->name('create');
        Route::post('/', [ContentBlockController::class, 'store'])->name('store');
        Route::get('{content_block}/edit', [ContentBlockController::class, 'edit'])->name('edit');
        Route::put('{content_block}', [ContentBlockController::class, 'update'])->name('update');
        Route::delete('{content_block}', [ContentBlockController::class, 'destroy'])->name('destroy');
    });
});
});
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');









// Route::get('/admin/login', function(){
//     return view('admin/login');
// });
// Route::post('/admin/login', [App\Http\Controllers\admin\LoginController::class, 'login'])->name('admin.login');

// Route::group(['middleware'=> ['is_admin']], function(){
//     Route::get('/admin/home', 'App\Http\Controllers\admin\PedidoController@index')->name('pedido.index');
//     Route::get('admin/item/{id}', 'App\Http\Controllers\admin\ItemPedidoController@mostrar')->name('pedido_item.');
//     Route::post('/admin/pedido/seguimiento', 'App\Http\Controllers\admin\PedidoController@seguimiento')->name('pedido.seguimiento');
// });

// Route::post('/admin/login', [App\Http\Controllers\admin\LoginController::class, 'login'])->name('admin.login');


// Route::group(['middleware'=> ['is_admin']], function(){
//     Route::get('/admin/home', 'App\Http\Controllers\admin\PedidoController@index')->name('pedido.index');
// });
// Route::post('/admin/login', [App\Http\Controllers\admin\LoginController::class, 'login'])->name('admin.login');

// Route::group(['middleware'=> ['is_admin']], function(){
//     Route::get('/admin/home', 'App\Http\Controllers\admin\PedidoController@index')->name('pedido.index');
// });