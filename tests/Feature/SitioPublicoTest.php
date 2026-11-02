<?php

namespace Tests\Feature;

use App\Livewire\Vistas\Contact\FormularioContacto;
use App\Livewire\Vistas\Cotizaciones\SolicitarCotizacion;
use App\Livewire\Vistas\Paginas\ExperienciaUsuarioPage;
use App\Livewire\Vistas\Productos\AgregarAlCarrito;
use App\Models\Carrito;
use App\Models\Cliente;
use App\Models\ContactoMensaje;
use App\Models\Cotizacion;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SolicitudCertificado;
use App\Models\User;
use Database\Seeders\XUrbanContenidoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SitioPublicoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(XUrbanContenidoSeeder::class);
    }

    public function test_las_paginas_publicas_responden(): void
    {
        $producto = Product::first();

        foreach (['/', '/nosotros', '/productos', '/productos/' . $producto->id, '/lineas-de-vida', '/blog',
                  '/donde-comprar', '/res-18-25', '/calidad', '/experiencia-de-usuario', '/contacto'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_un_producto_oculto_no_se_puede_abrir(): void
    {
        $producto = Product::first();
        $producto->update(['visible' => false]);

        $this->get('/productos/' . $producto->id)->assertNotFound();
    }

    public function test_el_admin_requiere_login(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/products')->assertOk();
    }

    public function test_la_zona_privada_manda_al_login_de_distribuidores(): void
    {
        $this->get('/zona-privada/productos')->assertRedirect(route('cliente.login'));
    }

    public function test_el_formulario_de_contacto_guarda_el_mensaje_con_su_origen(): void
    {
        Livewire::test(FormularioContacto::class, ['origen' => 'Línea de vida: Poste'])
            ->set('name', 'Ana Pérez')
            ->set('email', 'ana@example.com')
            ->set('phone', '1155556666')
            ->set('message', 'Quiero una cotización para mi planta.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertDispatched('show-toast');

        $this->assertDatabaseHas('contacto_mensajes', ['email' => 'ana@example.com', 'origen' => 'Línea de vida: Poste']);
    }

    public function test_el_formulario_de_contacto_valida_obligatorios(): void
    {
        Livewire::test(FormularioContacto::class)
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'phone', 'message']);

        $this->assertSame(0, ContactoMensaje::count());
    }

    public function test_la_solicitud_de_certificado_se_guarda(): void
    {
        Livewire::test(ExperienciaUsuarioPage::class)
            ->set('nombre', 'Juan')
            ->set('email', 'juan@example.com')
            ->set('lote', 'L-2026-001')
            ->call('enviar')
            ->assertHasNoErrors();

        $this->assertSame('L-2026-001', SolicitudCertificado::first()->lote);
    }

    public function test_consultar_un_producto_crea_la_cotizacion(): void
    {
        $producto = Product::first();

        Livewire::withQueryParams(['product' => $producto->id])
            ->test(SolicitarCotizacion::class)
            ->set('nombre', 'Juan')
            ->set('email', 'juan@example.com')
            ->set('celular', '1155556666')
            ->set('detalle', 'Necesito 20 unidades.')
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertSame($producto->id, Cotizacion::first()->product_id);
    }

    public function test_el_publico_suma_al_carrito_de_la_tienda_sin_cuenta(): void
    {
        $producto = Product::first();

        Livewire::test(AgregarAlCarrito::class, ['productId' => $producto->id])
            ->call('incrementar')
            ->call('agregar')
            ->assertDispatched('abrir-carrito')
            ->call('agregar');

        $this->assertSame(3, \App\Support\CarritoTienda::items()[$producto->id]);
        $this->assertSame(0, Carrito::count()); // no toca el carrito de distribuidores
    }

    public function test_en_la_zona_sin_sesion_el_carrito_abre_el_login(): void
    {
        Livewire::test(AgregarAlCarrito::class, ['productId' => Product::first()->id, 'zona' => true])
            ->call('agregar')
            ->assertDispatched('open-login');

        $this->assertSame(0, Carrito::count());
    }

    public function test_un_distribuidor_suma_productos_al_pedido_en_usd(): void
    {
        $cliente = Cliente::create([
            'usuario' => 'dist', 'password' => bcrypt('secreto'), 'nombre' => 'Distribuidor Test',
            'email' => 'dist@example.com', 'activo' => true,
        ]);
        $producto = Product::first();

        $this->actingAs($cliente, 'cliente');

        Livewire::test(AgregarAlCarrito::class, ['productId' => $producto->id, 'zona' => true])
            ->call('incrementar')
            ->call('agregar')
            ->call('agregar');

        $item = Carrito::where('cliente_id', $cliente->id)->where('producto_id', $producto->id)->first();
        $this->assertSame(3, $item->cantidad);
        $this->assertEquals(10, (float) $item->precio_unitario); // precio_usd del seeder
    }

    public function test_los_productos_que_se_consultan_no_van_al_carrito_de_la_tienda(): void
    {
        $proteccion = ProductCategory::where('title', 'Protección en altura')->first();
        $producto = Product::create(['title' => 'Arnés', 'product_category_id' => $proteccion->id, 'visible' => true, 'precio' => 1000]);

        Livewire::test(AgregarAlCarrito::class, ['productId' => $producto->id])->call('agregar');

        $this->assertSame([], \App\Support\CarritoTienda::items());
    }

    public function test_sin_stock_no_se_puede_comprar_en_la_tienda(): void
    {
        $producto = Product::first();
        $producto->update(['con_stock' => false]);

        Livewire::test(AgregarAlCarrito::class, ['productId' => $producto->id])->call('agregar');

        $this->assertSame([], \App\Support\CarritoTienda::items());
    }

    public function test_el_filtro_con_stock_oculta_los_productos_sin_stock(): void
    {
        $sinStock = Product::where('codigo', '40100054')->first();
        $sinStock->update(['con_stock' => false]);

        // Filtrado por su categoría: el listado general pagina y con las familias de Izajes queda en otra página
        $this->get(route('productos.public', ['category' => $sinStock->product_category_id]))->assertSee($sinStock->title)->assertSee('Sin stock');

        \Livewire\Livewire::test(\App\Livewire\Vistas\Productos\ProductosPublic::class)
            ->set('category', $sinStock->product_category_id)
            ->set('conStock', true)
            ->assertDontSee($sinStock->title)
            ->assertSee('Equipo 25mm con hebilla');
    }
}
