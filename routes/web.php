<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sliders\SlidersController;
use App\Http\Controllers\Sliders\SlidersCreate;
use App\Http\Controllers\Sliders\SlidersEdit;
use App\Http\Controllers\Contact\ContactManager;
use App\Http\Controllers\Nosotros\NosotrosAdmin;
use App\Http\Controllers\Nosotros\NosotrosHomeAdmin;
use App\Livewire\Vistas\Nosotros\NosotrosPage;
use App\Http\Controllers\Novedades\NovCategoriesIndex;
use App\Http\Controllers\Novedades\NovedadesIndex;
use App\Http\Controllers\Novedades\NovedadesCreate;
use App\Http\Controllers\Novedades\NovedadesEdit;
use App\Http\Controllers\Novedades\NovCategoriesCreate;
use App\Http\Controllers\Novedades\NovCategoriesEdit;
use App\Livewire\Vistas\Novedades\NovedadesPublic;
use App\Livewire\Vistas\Novedades\NovedadDetalle;
use App\Livewire\Vistas\Contact\ContactPage;
use App\Http\Controllers\Metadata\MetadataCrud;
use App\Livewire\Vistas\Home\Inicio;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Usuarios\UsuariosController;
use App\Http\Controllers\Products\ProductCategoriesController;
use App\Http\Controllers\Products\ProductsController;
use App\Livewire\Vistas\Productos\ProductosPublic;
use App\Livewire\Vistas\Productos\ProductoDetalle;
use App\Http\Controllers\Auth\ClienteAuthController;
use App\Http\Controllers\Clientes\ClienteController;
use App\Http\Controllers\Cliente\CarritoController;
use App\Http\Controllers\Cliente\PagoController;
use App\Http\Controllers\Admin\CarritoConfigController;
use App\Http\Controllers\Admin\PedidoController;
use App\Http\Controllers\Admin\ListaPrecioController;
use App\Http\Controllers\Admin\CuentaCorrienteController;
use App\Http\Controllers\Admin\CotizacionController;
use App\Http\Controllers\Admin\PagoController as AdminPagoController;
use App\Http\Controllers\Admin\ContactoMensajeController;
use App\Livewire\Zona\ProductosZona;
use App\Livewire\Zona\CarritoZona;
use App\Livewire\Zona\MisPedidos;
use App\Livewire\Zona\DetallePedido;
use App\Livewire\Zona\Precios;
use App\Livewire\Zona\CuentaCorriente;
use App\Livewire\Vistas\Cotizaciones\SolicitarCotizacion;
use App\Livewire\Vistas\LineasVida\LineasVidaIndex;
use App\Livewire\Vistas\LineasVida\LineaVidaDetalle;
use App\Livewire\Vistas\Paginas\CalidadPage;
use App\Livewire\Vistas\Paginas\DondeComprarPage;
use App\Livewire\Vistas\Paginas\ExperienciaUsuarioPage;
use App\Livewire\Vistas\Paginas\Res1825Page;
use App\Http\Controllers\Admin\LineaVidaController as AdminLineaVidaController;
use App\Http\Controllers\Admin\DistribuidorController as AdminDistribuidorController;
use App\Http\Controllers\Admin\DocumentoController as AdminDocumentoController;
use App\Http\Controllers\Admin\UsoController as AdminUsoController;
use App\Http\Controllers\Admin\SolicitudCertificadoController as AdminSolicitudCertificadoController;
use App\Http\Controllers\Admin\PaginaController as AdminPaginaController;
use App\Http\Controllers\Admin\VentaController as AdminVentaController;
use App\Http\Controllers\Admin\TiendaConfigController as AdminTiendaConfigController;
use App\Http\Controllers\Admin\ZonaEnvioController as AdminZonaEnvioController;
use App\Http\Controllers\Admin\CertificadoLoteController as AdminCertificadoLoteController;
use App\Http\Controllers\Admin\OrdenCompraController as AdminOrdenCompraController;
use App\Http\Controllers\Tienda\MercadoPagoWebhookController;
use App\Livewire\Vistas\Tienda\Checkout;
use App\Livewire\Vistas\Tienda\CompraEstado;
use App\Livewire\Zona\CertificadosZona;
use App\Livewire\Zona\DescargasZona;


    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Sitio público (Livewire)
    Route::get('/', Inicio::class)->name('home');
    Route::get('/nosotros', NosotrosPage::class)->name('nosotros');
    Route::get('/productos', ProductosPublic::class)->name('productos.public');
    Route::get('/productos/{id}', ProductoDetalle::class)->name('producto.detalle');
    Route::get('/lineas-de-vida', LineasVidaIndex::class)->name('lineas-vida.index');
    Route::get('/lineas-de-vida/{id}', LineaVidaDetalle::class)->name('lineas-vida.show');
    Route::get('/blog', NovedadesPublic::class)->name('novedades.public');
    Route::get('/blog/{id}', NovedadDetalle::class)->name('novedad.detalle');
    Route::redirect('/novedades', '/blog', 301);
    Route::get('/novedades/{id}', fn ($id) => redirect()->route('novedad.detalle', $id, 301));
    Route::get('/donde-comprar', DondeComprarPage::class)->name('donde-comprar');
    Route::get('/res-18-25', Res1825Page::class)->name('res-18-25');
    Route::get('/calidad', CalidadPage::class)->name('calidad');
    Route::get('/experiencia-de-usuario', ExperienciaUsuarioPage::class)->name('experiencia');
    Route::get('/contacto', ContactPage::class)->name('contacto');
    Route::get('/solicitar-cotizacion', SolicitarCotizacion::class)->name('cotizaciones.create');

// Tienda pública (consumidor final)
    Route::get('/carrito', Checkout::class)->name('tienda.checkout');
    Route::get('/compra/{token}', CompraEstado::class)->name('tienda.compra');
    // Cuenta del comprador (el ingreso y el registro son el modal IngresoComprador)
    Route::get('/mi-cuenta', \App\Livewire\Vistas\Tienda\MisDatos::class)->name('comprador.datos');
    Route::post('/mi-cuenta/salir', [\App\Http\Controllers\Auth\CompradorAuthController::class, 'logout'])->name('comprador.logout');
    Route::get('/restablecer-contrasena/{token}', \App\Livewire\Vistas\Tienda\RestablecerContrasena::class)->middleware('throttle:20,1')->name('comprador.password.reset');
    Route::post('/webhooks/mercadopago', MercadoPagoWebhookController::class)->name('webhooks.mercadopago');

// Admin — requiere usuario logueado con rol admin/user
Route::middleware('admin')->group(function () {
    Route::get('/admin', fn() => redirect()->route('sliders.index'))->name('admin');

    // Secciones propias de X-Urban
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('lineas-vida', AdminLineaVidaController::class)->except('show')->parameters(['lineas-vida' => 'linea']);
        Route::post('lineas-vida/{linea}/destacado', [AdminLineaVidaController::class, 'toggleDestacado'])->name('lineas-vida.toggle-destacado');
        Route::post('distribuidores/geocodificar', [AdminDistribuidorController::class, 'geocodificar'])->middleware('throttle:30,1')->name('distribuidores.geocodificar');
        Route::resource('distribuidores', AdminDistribuidorController::class)->except('show')->parameters(['distribuidores' => 'distribuidor']);
        Route::resource('documentos', AdminDocumentoController::class)->except('show');
        Route::resource('usos', AdminUsoController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('solicitudes-certificado', [AdminSolicitudCertificadoController::class, 'index'])->name('solicitudes-certificado.index');
        Route::get('solicitudes-certificado/{solicitud}', [AdminSolicitudCertificadoController::class, 'show'])->name('solicitudes-certificado.show');
        Route::patch('solicitudes-certificado/{solicitud}/estado', [AdminSolicitudCertificadoController::class, 'updateEstado'])->name('solicitudes-certificado.estado');
        Route::delete('solicitudes-certificado/{solicitud}', [AdminSolicitudCertificadoController::class, 'destroy'])->name('solicitudes-certificado.destroy');
        Route::get('compradores', [\App\Http\Controllers\Admin\CompradorController::class, 'index'])->name('compradores.index');
        Route::delete('compradores/{comprador}', [\App\Http\Controllers\Admin\CompradorController::class, 'destroy'])->name('compradores.destroy');
        Route::get('ventas', [AdminVentaController::class, 'index'])->name('ventas.index');
        Route::get('ventas/{venta}', [AdminVentaController::class, 'show'])->name('ventas.show');
        Route::patch('ventas/{venta}/estado', [AdminVentaController::class, 'updateEstado'])->name('ventas.estado');
        Route::get('tienda', [AdminTiendaConfigController::class, 'edit'])->name('tienda.config');
        Route::put('tienda', [AdminTiendaConfigController::class, 'update'])->name('tienda.config.update');
        Route::resource('zonas-envio', AdminZonaEnvioController::class)->except(['show', 'create', 'edit'])->parameters(['zonas-envio' => 'zona']);
        Route::resource('certificados-lote', AdminCertificadoLoteController::class)->except('show')->parameters(['certificados-lote' => 'certificado']);
        Route::get('ordenes-compra', [AdminOrdenCompraController::class, 'index'])->name('ordenes-compra.index');
        Route::patch('ordenes-compra/{orden}/estado', [AdminOrdenCompraController::class, 'updateEstado'])->name('ordenes-compra.estado');
        Route::delete('ordenes-compra/{orden}', [AdminOrdenCompraController::class, 'destroy'])->name('ordenes-compra.destroy');
        Route::get('paginas/{slug}', [AdminPaginaController::class, 'edit'])->name('paginas.edit');
        Route::put('paginas/{slug}', [AdminPaginaController::class, 'update'])->name('paginas.update');
    });

      Route::prefix('admin/sliders')->group(function () {
        Route::get('/', [SlidersController::class, 'index'])->name('sliders.index');
        Route::get('/create', [SlidersCreate::class, 'index'])->name('sliders.create');
        Route::post('/', [SlidersCreate::class, 'store'])->name('sliders.store');
        Route::get('/{id}/edit', [SlidersEdit::class, 'index'])->name('sliders.edit');
        Route::post('/{id}', [SlidersEdit::class, 'update'])->name('sliders.update');
        Route::delete('/{id}', [SlidersController::class, 'destroy'])->name('sliders.destroy');
    });

    Route::get('/admin/contacto', [ContactManager::class, 'index'])->name('admin.contacto');
    Route::post('/admin/contacto', [ContactManager::class, 'save'])->name('admin.contacto.save');

    Route::get('admin/nosotros', [NosotrosAdmin::class, 'index'])->name('nosotros.index');
    Route::post('admin/nosotros', [NosotrosAdmin::class, 'save'])->name('nosotros.save');
    Route::delete('admin/nosotros/image/{field}', [NosotrosAdmin::class, 'deleteImage'])->name('nosotros.image.delete');

    Route::get('admin/nosotros/home', [NosotrosHomeAdmin::class, 'index'])->name('nosotros.home.index');
    Route::post('admin/nosotros/home', [NosotrosHomeAdmin::class, 'save'])->name('nosotros.home.save');
    Route::delete('admin/nosotros/home/image', [NosotrosHomeAdmin::class, 'deleteImage'])->name('nosotros.home.image.delete');


    Route::get('/admin/novcategorias', [NovCategoriesIndex::class, 'index'])->name('novcategories.index');
    Route::get('/admin/novcategorias/create', [NovCategoriesCreate::class, 'create'])->name('novcategories.create');
    Route::post('/admin/novcategorias/store', [NovCategoriesCreate::class, 'store'])->name('novcategories.store');
    Route::get('/admin/novcategorias/{id}/edit', [NovCategoriesEdit::class, 'edit'])->name('novcategories.edit');
    Route::post('/admin/novcategorias/{id}/update', [NovCategoriesEdit::class, 'update'])->name('novcategories.update');
    Route::delete('/admin/novcategorias/{id}', [NovCategoriesIndex::class, 'delete'])->name('novcategories.delete');

    Route::get('/admin/novedades', [NovedadesIndex::class, 'index'])->name('novedades.index');
    Route::get('/admin/novedades/create', [NovedadesCreate::class, 'create'])->name('novedades.create');
    Route::post('/admin/novedades', [NovedadesCreate::class, 'store'])->name('novedades.store');
    Route::delete('/admin/novedades/{id}', [NovedadesIndex::class, 'delete'])->name('novedades.delete');
    Route::post('/admin/novedades/{id}/destacado', [NovedadesIndex::class, 'toggleDestacado'])->name('novedades.toggle');
    Route::get('/admin/novedades/{id}/edit', [NovedadesEdit::class, 'edit'])->name('novedades.edit');
    Route::put('/admin/novedades/{id}', [NovedadesEdit::class, 'update'])->name('novedades.update');

            Route::prefix('admin/usuarios')->group(function () {
        Route::get('/', [UsuariosController::class, 'index'])->name('usuarios.index');
        Route::get('/create', [UsuariosController::class, 'create'])->name('usuarios.create');
        Route::post('/', [UsuariosController::class, 'store'])->name('usuarios.store');
        Route::get('/{id}/edit', [UsuariosController::class, 'edit'])->name('usuarios.edit');
        Route::put('/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
        Route::delete('/{id}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy');
    });


                Route::get('/admin/metadata', [MetadataCrud::class, 'index'])->name('admin.metadata');
    Route::post('/admin/metadata', [MetadataCrud::class, 'save'])->name('admin.metadata.save');
    Route::post('/admin/metadata/generar-productos', [MetadataCrud::class, 'generateProducts'])->name('admin.metadata.generate-products');
    Route::delete('/admin/metadata/{id}', [MetadataCrud::class, 'delete'])->name('admin.metadata.delete');

    // Product Categories Admin
    Route::get('/admin/product-categories', [ProductCategoriesController::class, 'index'])->name('product-categories.index');
    Route::get('/admin/product-categories/create', [ProductCategoriesController::class, 'create'])->name('product-categories.create');
    Route::post('/admin/product-categories', [ProductCategoriesController::class, 'store'])->name('product-categories.store');
    Route::get('/admin/product-categories/{id}/edit', [ProductCategoriesController::class, 'edit'])->name('product-categories.edit');
    Route::put('/admin/product-categories/{id}', [ProductCategoriesController::class, 'update'])->name('product-categories.update');
    Route::delete('/admin/product-categories/{id}', [ProductCategoriesController::class, 'destroy'])->name('product-categories.destroy');
    Route::post('/admin/product-categories/{id}/destacado', [ProductCategoriesController::class, 'toggleDestacado'])->name('product-categories.toggle-destacado');

    // Products Admin
    Route::get('/admin/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/admin/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/admin/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/admin/products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('/admin/products/{id}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/admin/products/image/{id}', [ProductsController::class, 'destroyImage'])->name('products.image.destroy');
    Route::delete('/admin/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');

// Admin Clientes
Route::get('/admin/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/admin/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/admin/clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/admin/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/admin/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('/admin/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
Route::post('/admin/clientes/{cliente}/toggle-activo', [ClienteController::class, 'toggleActivo'])->name('clientes.toggle-activo');

Route::get('/admin/carrito-config', [CarritoConfigController::class, 'index'])->name('admin.carrito-config');
Route::post('/admin/carrito-config', [CarritoConfigController::class, 'save'])->name('admin.carrito-config.save');

Route::get('/admin/pedidos', [PedidoController::class, 'index'])->name('admin.pedidos.index');
Route::get('/admin/pedidos/{pedido}', [PedidoController::class, 'show'])->name('admin.pedidos.show');
Route::get('/admin/pedidos/{pedido}/imprimir', [PedidoController::class, 'print'])->name('admin.pedidos.print');
Route::patch('/admin/pedidos/{pedido}/entregado', [PedidoController::class, 'toggleEntregado'])->name('admin.pedidos.entregado');
Route::patch('/admin/pedidos/{pedido}/cancelado', [PedidoController::class, 'toggleCancelado'])->name('admin.pedidos.cancelado');
Route::patch('/admin/pedidos/{pedido}/fecha-entrega', [PedidoController::class, 'updateFechaEntrega'])->name('admin.pedidos.fecha-entrega');
Route::delete('/admin/pedidos/{pedido}', [PedidoController::class, 'destroy'])->name('admin.pedidos.destroy');

Route::get('/admin/lista-precios', [ListaPrecioController::class, 'index'])->name('admin.lista-precios');
Route::post('/admin/lista-precios', [ListaPrecioController::class, 'store'])->name('admin.lista-precios.store');
Route::put('/admin/lista-precios/{id}', [ListaPrecioController::class, 'update'])->name('admin.lista-precios.update');
Route::post('/admin/lista-precios/{id}/toggle', [ListaPrecioController::class, 'togglePublicado'])->name('admin.lista-precios.toggle');
Route::delete('/admin/lista-precios/{id}', [ListaPrecioController::class, 'destroy'])->name('admin.lista-precios.destroy');

Route::get('/admin/cuenta-corriente', [CuentaCorrienteController::class, 'index'])->name('admin.cuenta-corriente');
Route::post('/admin/cuenta-corriente', [CuentaCorrienteController::class, 'store'])->name('admin.cuenta-corriente.store');
Route::put('/admin/cuenta-corriente/{id}', [CuentaCorrienteController::class, 'update'])->name('admin.cuenta-corriente.update');
Route::delete('/admin/cuenta-corriente/{id}', [CuentaCorrienteController::class, 'destroy'])->name('admin.cuenta-corriente.destroy');

Route::get('/admin/cotizaciones', [CotizacionController::class, 'index'])->name('admin.cotizaciones.index');
Route::get('/admin/cotizaciones/{cotizacion}', [CotizacionController::class, 'show'])->name('admin.cotizaciones.show');
Route::patch('/admin/cotizaciones/{cotizacion}/estado', [CotizacionController::class, 'updateEstado'])->name('admin.cotizaciones.estado');
Route::delete('/admin/cotizaciones/{cotizacion}', [CotizacionController::class, 'destroy'])->name('admin.cotizaciones.destroy');

Route::get('/admin/pagos', [AdminPagoController::class, 'index'])->name('admin.pagos.index');
Route::get('/admin/pagos/{pago}', [AdminPagoController::class, 'show'])->name('admin.pagos.show');
Route::patch('/admin/pagos/{pago}/estado', [AdminPagoController::class, 'updateEstado'])->name('admin.pagos.estado');
Route::delete('/admin/pagos/{pago}', [AdminPagoController::class, 'destroy'])->name('admin.pagos.destroy');

Route::get('/admin/mensajes-contacto', [ContactoMensajeController::class, 'index'])->name('admin.contacto-mensajes.index');
Route::get('/admin/mensajes-contacto/{mensaje}', [ContactoMensajeController::class, 'show'])->name('admin.contacto-mensajes.show');
Route::patch('/admin/mensajes-contacto/{mensaje}/estado', [ContactoMensajeController::class, 'updateEstado'])->name('admin.contacto-mensajes.estado');
Route::delete('/admin/mensajes-contacto/{mensaje}', [ContactoMensajeController::class, 'destroy'])->name('admin.contacto-mensajes.destroy');
});

// Zona privada — login/logout
Route::get('/zona-privada/login', [ClienteAuthController::class, 'showLoginForm'])->name('cliente.login');
Route::post('/zona-privada/login', [ClienteAuthController::class, 'login'])->middleware('throttle:10,1')->name('cliente.login.post');
Route::post('/zona-privada/logout', [ClienteAuthController::class, 'logout'])->name('cliente.logout');

// Zona privada — páginas protegidas
Route::middleware('auth:cliente')->prefix('zona-privada')->group(function () {
    Route::get('/productos', ProductosZona::class)->name('cliente.productos');
    Route::get('/mis-datos', \App\Livewire\Zona\MisDatos::class)->name('cliente.datos');
    Route::get('/carrito', CarritoZona::class)->name('cliente.carrito');
    Route::post('/carrito/realizar-pedido', [CarritoController::class, 'realizarPedido'])->name('cliente.carrito.pedido');
    Route::get('/pedidos', MisPedidos::class)->name('cliente.pedidos');
    Route::get('/pedidos/{id}', DetallePedido::class)->name('cliente.pedido.detalle');
    Route::get('/precios', Precios::class)->name('cliente.precios');
    Route::get('/cuenta-corriente', CuentaCorriente::class)->name('cliente.cuenta-corriente');
    Route::get('/certificados', CertificadosZona::class)->name('cliente.certificados');
    Route::get('/descargas', DescargasZona::class)->name('cliente.descargas');
    Route::post('/orden-compra', [CarritoController::class, 'subirOrdenCompra'])->name('cliente.orden-compra');
    Route::get('/info-pagos', [PagoController::class, 'index'])->name('cliente.info-pagos');
    Route::post('/info-pagos', [PagoController::class, 'enviar'])->name('cliente.info-pagos.enviar');
});
