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
use App\Http\Controllers\publicPageController;
use App\Http\Controllers\ContactController; 
use App\Http\Controllers\admin\CodigoPromocionalController;
use App\Http\Controllers\CuentaReceptoraController;
use App\Models\CuentaReceptora;
use App\Http\Controllers\admin\HistorialController;

// Route::get('/', function () {
//     return view('welcome');
// });


// Auth::routes();

// Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::resource('cuentas', CuentaReceptoraController::class);
Route::get('/pedido/{id}/ticket', [PedidoController::class, 'ticketPdf'])->name('pedido.ticket');
Route::get('/', [PublicPageController::class, 'index'])->name('home');
Route::get('admin/footer/show', [App\Http\Controllers\admin\FooterController::class, 'show'])->name('admin.footer.show');
Route::post('/contact/send', [ContactController::class, 'send']);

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

Route::resource('cuentas', CuentaReceptoraController::class)->middleware(['auth','is_admin']);

Route::get('/admin/login', function(){
    return view('admin/login');
});
Route::post('/admin/login', [App\Http\Controllers\admin\LoginController::class, 'login'])->name('admin.login');

Route::group(['middleware'=> ['is_admin']], function(){
        Route::get('/admin/historial', [HistorialController::class, 'index'])->name('admin.historial');

    Route::get('/admin/home', [App\Http\Controllers\admin\PedidoController::class, 'index'])->name('pedido.index');
    Route::get('admin/item/{id}', [App\Http\Controllers\admin\PedidoController::class, 'mostrar'])->name('pedido_item');
    Route::post('/admin/pedido/seguimiento', [App\Http\Controllers\admin\PedidoController::class, 'seguimiento'])->name('pedido.seguimiento');
    Route::post('/admin/pedido/filtrar', [App\Http\Controllers\admin\PedidoController::class, 'filtrar'])->name('pedido.filtrar');
    Route::get('/admin/producto/index', [App\Http\Controllers\admin\ProductoController::class, 'index'])->name('producto.index');
    Route::get('/admin/cliente/index', [App\Http\Controllers\admin\ClienteController::class, 'index'])->name('cliente.index');
    Route::post('/admin/cliente/filtrar', [App\Http\Controllers\admin\ClienteController::class, 'filtrar'])->name('cliente.filtrar');
    Route::get('/admin/cliente/agregar', [App\Http\Controllers\admin\ClienteController::class, 'crear'])
    ->name('cliente.agregar');
    Route::post('/admin/cliente/registrar', [App\Http\Controllers\admin\ClienteController::class, 'registrar'])->name('cliente.registrar');
    Route::post('/admin/cliente/eliminar', [App\Http\Controllers\admin\ClienteController::class, 'eliminar'])->name('cliente.eliminar');
    Route::get('/admin/cliente/editar/{id}', [App\Http\Controllers\admin\ClienteController::class, 'editar'])->name('cliente.editar');

    Route::post('/admin/producto/filtrar', [App\Http\Controllers\admin\ProductoController::class, 'filtrar'])->name('producto.filtrar');
    Route::get('/admin/producto/agregar', function () {
        $categorias = Categoria::orderBy('nombre')->get(['id','nombre']);
        $producto = new Producto(); 
        $cuentasReceptoras = CuentaReceptora::all();
        return view('admin.formularioProducto', compact('categorias','producto','cuentasReceptoras'));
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
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function(){
    Route::get('footer/edit', [App\Http\Controllers\admin\FooterController::class,'edit'])->name('footer.edit');
    Route::post('footer/update', [App\Http\Controllers\admin\FooterController::class,'update'])->name('footer.update');
});
Route::prefix('admin')->group(function () {
    Route::get('/promocionales', [CodigoPromocionalController::class, 'index'])->name('promocional.index');
    Route::get('/promocionales/crear', [CodigoPromocionalController::class, 'crear'])->name('promocional.crear');
    Route::post('/promocionales/guardar', [CodigoPromocionalController::class, 'guardar'])->name('promocional.guardar');
    Route::get('/promocionales/editar/{id}', [CodigoPromocionalController::class, 'editar'])->name('promocional.editar');
    Route::post('/promocionales/actualizar/{id}', [CodigoPromocionalController::class, 'actualizar'])->name('promocional.actualizar');
    Route::delete('/promocionales/eliminar/{id}', [CodigoPromocionalController::class, 'eliminar'])->name('promocional.eliminar');
});
Route::get('/productos/{id}/promocion', [\App\Http\Controllers\admin\ProductoController::class, 'promocion'])->name('producto.promocion');
Route::post('/productos/{id}/promocion/aplicar', [\App\Http\Controllers\admin\ProductoController::class, 'aplicarPromocion'])->name('producto.aplicarPromocion');

});
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/productos/{id}', [App\Http\Controllers\HomeController::class, 'showProducto'])->name('productos.show');




