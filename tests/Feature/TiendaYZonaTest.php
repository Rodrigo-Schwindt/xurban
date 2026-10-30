<?php

namespace Tests\Feature;

use App\Livewire\Vistas\Tienda\Checkout;
use App\Livewire\Zona\CertificadosZona;
use App\Livewire\Zona\MisPedidos;
use App\Mail\VentaMail;
use App\Models\Carrito;
use App\Models\CertificadoLote;
use App\Models\Cliente;
use App\Models\OrdenCompra;
use App\Models\Pedido;
use App\Models\Product;
use App\Models\User;
use App\Models\Venta;
use App\Support\CarritoTienda;
use Database\Seeders\XUrbanContenidoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TiendaYZonaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(XUrbanContenidoSeeder::class);
        Mail::fake();
    }

    private function cliente(array $attrs = []): Cliente
    {
        return Cliente::create($attrs + [
            'usuario' => 'dist', 'password' => bcrypt('secreto'), 'nombre' => 'Pablo Cliente',
            'email' => 'pablo@example.com', 'activo' => true, 'descuento1' => 10, 'descuento2' => 5,
        ]);
    }

    private function checkoutCompleto(string $pago = 'transferencia', string $cp = '1824')
    {
        return Livewire::test(Checkout::class)
            ->call('siguiente')                          // 1 → 2
            ->set('envio', 'envio')->set('cpEnvio', $cp)->call('calcularEnvio')
            ->call('siguiente')                          // 2 → 3
            ->set('pago', $pago)
            ->call('siguiente')                          // 3 → 4
            ->set('nombre', 'Juan Pérez')->set('email', 'juan@example.com')->set('celular', '1155556666')
            ->set('direccion', 'Calle 123')->set('localidad', 'Lanús')->set('provincia', 'Buenos Aires')
            ->set('codigoPostal', 'B1824ABC');
    }

    // ── Tienda pública ──

    public function test_checkout_con_transferencia_crea_la_venta_y_vacia_el_carrito(): void
    {
        $p = Product::first(); // $150.000 en el seeder
        CarritoTienda::agregar($p->id, 1);

        $this->checkoutCompleto()->call('realizarPedido')->assertHasNoErrors();

        $venta = Venta::with('items')->first();
        $this->assertSame('transferencia', $venta->forma_pago);
        $this->assertSame('pendiente_pago', $venta->estado);
        $this->assertEquals(150000, (float) $venta->subtotal);
        $this->assertEquals(0, (float) $venta->envio_costo);     // supera el envío gratis desde $100.000
        $this->assertStringContainsString('AMBA', $venta->envio_detalle);
        $this->assertCount(1, $venta->items);
        $this->assertSame([], CarritoTienda::items());
        Mail::assertSent(VentaMail::class, 2); // admin + comprador

        $this->get(route('tienda.compra', $venta->token))->assertOk()->assertSee($venta->numero);
    }

    public function test_el_envio_se_cobra_por_zona_debajo_del_minimo(): void
    {
        $p = Product::first();
        $p->update(['precio' => 20000]);
        CarritoTienda::agregar($p->id, 2);

        $this->checkoutCompleto('transferencia', '5000')->call('realizarPedido');

        $venta = Venta::first();
        $this->assertEquals(15000, (float) $venta->envio_costo); // Interior del país
        $this->assertEquals(55000, (float) $venta->total);
    }

    public function test_no_se_avanza_sin_una_zona_para_el_cp(): void
    {
        CarritoTienda::agregar(Product::first()->id, 1);
        \App\Models\ZonaEnvio::query()->delete();

        Livewire::test(Checkout::class)
            ->call('siguiente')
            ->set('envio', 'envio')->set('cpEnvio', '1824')->call('calcularEnvio')
            ->call('siguiente')
            ->assertSet('paso', 2)
            ->assertNotSet('errorCp', null);
    }

    public function test_el_total_se_recalcula_en_el_servidor(): void
    {
        $p = Product::first();
        CarritoTienda::agregar($p->id, 1);
        $componente = $this->checkoutCompleto();

        // El precio cambia mientras el comprador está en el checkout: se cobra el precio actual
        $p->update(['precio' => 200000]);
        $componente->call('realizarPedido');

        $this->assertEquals(200000, (float) Venta::first()->subtotal);
    }

    public function test_mercado_pago_redirige_al_checkout_y_confirma_por_api(): void
    {
        config(['services.mercadopago.access_token' => 'TEST-123']);
        CarritoTienda::agregar(Product::first()->id, 1);

        Http::fake([
            'api.mercadopago.com/checkout/preferences' => Http::response(['id' => 'pref-1', 'init_point' => 'https://www.mercadopago.com.ar/checkout/v1/redirect?pref_id=pref-1']),
        ]);

        $this->checkoutCompleto('mercadopago')->call('realizarPedido')
            ->assertRedirect('https://www.mercadopago.com.ar/checkout/v1/redirect?pref_id=pref-1');

        $venta = Venta::first();
        $this->assertSame('pref-1', $venta->mp_preference_id);
        $this->assertSame('pendiente_pago', $venta->estado);

        // Vuelta desde MP: el estado se verifica contra la API, no con lo que trae la URL
        Http::fake([
            'api.mercadopago.com/v1/payments/999' => Http::response([
                'id' => 999, 'status' => 'approved', 'external_reference' => (string) $venta->id, 'transaction_amount' => (float) $venta->total,
            ]),
        ]);
        $this->get(route('tienda.compra', $venta->token) . '?payment_id=999&status=approved')->assertOk();

        $this->assertSame('pagada', $venta->fresh()->estado);
    }

    public function test_un_pago_de_otra_venta_no_marca_esta_como_pagada(): void
    {
        config(['services.mercadopago.access_token' => 'TEST-123']);
        $venta = Venta::create([
            'nombre' => 'X', 'email' => 'x@x.com', 'celular' => '1', 'direccion' => 'a', 'localidad' => 'b', 'provincia' => 'c',
            'codigo_postal' => '1824', 'envio_tipo' => 'retiro', 'forma_pago' => 'mercadopago', 'subtotal' => 100, 'total' => 100,
        ]);

        Http::fake(['api.mercadopago.com/v1/payments/5' => Http::response([
            'status' => 'approved', 'external_reference' => '99999', 'transaction_amount' => 100,
        ])]);
        $this->get(route('tienda.compra', $venta->token) . '?payment_id=5&status=approved');

        $this->assertSame('pendiente_pago', $venta->fresh()->estado);
    }

    public function test_webhook_de_mercado_pago(): void
    {
        config(['services.mercadopago.access_token' => 'TEST-123']);
        $venta = Venta::create([
            'nombre' => 'X', 'email' => 'x@x.com', 'celular' => '1', 'direccion' => 'a', 'localidad' => 'b', 'provincia' => 'c',
            'codigo_postal' => '1824', 'envio_tipo' => 'retiro', 'forma_pago' => 'mercadopago', 'subtotal' => 100, 'total' => 100,
        ]);
        Http::fake(['api.mercadopago.com/v1/payments/77' => Http::response([
            'status' => 'approved', 'external_reference' => (string) $venta->id, 'transaction_amount' => 100,
        ])]);

        $this->postJson('/webhooks/mercadopago', ['type' => 'payment', 'data' => ['id' => '77']])->assertOk();
        $this->assertSame('pagada', $venta->fresh()->estado);

        // Con secreto configurado, una firma inválida se rechaza
        config(['services.mercadopago.webhook_secret' => 'secreto']);
        $this->postJson('/webhooks/mercadopago', ['type' => 'payment', 'data' => ['id' => '77']], ['x-signature' => 'ts=1,v1=malo'])->assertStatus(401);
    }

    public function test_admin_ve_y_cambia_el_estado_de_una_venta(): void
    {
        CarritoTienda::agregar(Product::first()->id, 1);
        $this->checkoutCompleto()->call('realizarPedido');
        $venta = Venta::first();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin/ventas')->assertOk()->assertSee($venta->numero);
        $this->get("/admin/ventas/{$venta->id}")->assertOk();
        $this->patch("/admin/ventas/{$venta->id}/estado", ['estado' => 'pagada'])->assertRedirect();
        $this->assertNotNull($venta->fresh()->pagada_at);
        $this->get('/admin/tienda')->assertOk();
    }

    // ── Zona privada ──

    public function test_pedido_de_distribuidor_en_usd_con_descuentos_e_iva(): void
    {
        $cliente = $this->cliente();
        $p = Product::first(); // USD 10, IVA 21%
        Carrito::agregar($cliente->id, $p, 2);

        $this->actingAs($cliente, 'cliente')
            ->post(route('cliente.carrito.pedido'), ['mensaje' => 'Entregar a la mañana'])
            ->assertRedirect(route('cliente.pedidos'));

        $pedido = Pedido::with('items')->first();
        // 10 × 0,90 × 0,95 = 8,55 por unidad → 17,10 + IVA 21% (3,591) = 20,691
        $this->assertEqualsWithDelta(17.10, (float) $pedido->subtotal, 0.001);
        $this->assertEqualsWithDelta(20.69, (float) $pedido->total, 0.01);
        $this->assertEqualsWithDelta(3.59, (float) $pedido->iva_detalle['21'], 0.01);
        $this->assertSame(0, Carrito::count());
    }

    public function test_iva_discriminado_por_alicuota(): void
    {
        $cliente = $this->cliente(['descuento1' => 0, 'descuento2' => 0]);
        $a = Product::first();
        $b = Product::skip(1)->first();
        $b->update(['iva' => 10.5]);
        Carrito::agregar($cliente->id, $a, 1);
        Carrito::agregar($cliente->id, $b, 1);

        $this->actingAs($cliente, 'cliente')->post(route('cliente.carrito.pedido'));

        $ivas = Pedido::first()->iva_detalle;
        $this->assertEqualsWithDelta(2.10, $ivas['21'], 0.001);
        $this->assertEqualsWithDelta(1.05, $ivas['10.5'], 0.001);
    }

    public function test_recomprar_vuelve_a_cargar_el_carrito(): void
    {
        $cliente = $this->cliente();
        Carrito::agregar($cliente->id, Product::first(), 3);
        $this->actingAs($cliente, 'cliente')->post(route('cliente.carrito.pedido'));
        $pedido = Pedido::first();

        Livewire::actingAs($cliente, 'cliente')->test(MisPedidos::class)
            ->call('recomprar', $pedido->id)
            ->assertRedirect(route('cliente.carrito'));

        $this->assertSame(3, Carrito::where('cliente_id', $cliente->id)->value('cantidad'));
    }

    public function test_no_se_puede_recomprar_el_pedido_de_otro(): void
    {
        $otro = $this->cliente(['usuario' => 'otro', 'email' => 'otro@example.com']);
        Carrito::agregar($otro->id, Product::first(), 1);
        $this->actingAs($otro, 'cliente')->post(route('cliente.carrito.pedido'));

        $yo = $this->cliente(['usuario' => 'yo', 'email' => 'yo@example.com']);
        Livewire::actingAs($yo, 'cliente')->test(MisPedidos::class)->call('recomprar', Pedido::first()->id);

        $this->assertSame(0, Carrito::where('cliente_id', $yo->id)->count());
        $this->get(route('cliente.pedido.detalle', Pedido::first()->id))->assertNotFound();
    }

    public function test_subir_orden_de_compra(): void
    {
        $cliente = $this->cliente();

        $this->actingAs($cliente, 'cliente')
            ->post(route('cliente.orden-compra'), ['archivo' => UploadedFile::fake()->create('oc.pdf', 50, 'application/pdf'), 'comentario' => 'Urgente'])
            ->assertRedirect();

        $orden = OrdenCompra::first();
        $this->assertSame($cliente->id, $orden->cliente_id);
        Storage::disk('public')->assertExists($orden->archivo_path);
    }

    public function test_buscar_certificado_por_codigo_y_lote(): void
    {
        $p = Product::first();
        CertificadoLote::create(['codigo' => $p->codigo, 'lote' => 'L-2026-01', 'archivo' => 'certificados/x.pdf', 'product_id' => $p->id]);
        $cliente = $this->cliente();

        Livewire::actingAs($cliente, 'cliente')->test(CertificadosZona::class)
            ->set('codigo', ' ' . strtolower($p->codigo) . ' ')->set('lote', 'l-2026-01')
            ->call('buscar')
            ->assertSee('Certificado de calidad')
            ->set('lote', 'OTRO')->call('buscar')
            ->assertSee('No encontramos un certificado');
    }

    public function test_paginas_de_la_zona_requieren_login_y_cargan(): void
    {
        foreach (['productos', 'carrito', 'pedidos', 'precios', 'cuenta-corriente', 'info-pagos', 'certificados', 'descargas'] as $pagina) {
            $this->get("/zona-privada/{$pagina}")->assertRedirect();
        }

        $this->actingAs($this->cliente(), 'cliente');
        foreach (['productos', 'carrito', 'pedidos', 'precios', 'cuenta-corriente', 'info-pagos', 'certificados', 'descargas'] as $pagina) {
            $this->get("/zona-privada/{$pagina}")->assertOk();
        }
        $this->get('/productos/' . Product::first()->id)->assertOk()->assertSee('USD');
    }

    public function test_admin_certificados_y_ordenes(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post('/admin/certificados-lote', ['codigo' => '40100002', 'lote' => 'a 1', 'archivo' => UploadedFile::fake()->create('c.pdf', 10, 'application/pdf')])
            ->assertRedirect('/admin/certificados-lote');
        $cert = CertificadoLote::first();
        $this->assertSame('A1', $cert->lote);
        $this->assertNotNull($cert->product_id);

        $this->post('/admin/certificados-lote', ['codigo' => '40100002', 'lote' => 'A1', 'archivo' => UploadedFile::fake()->create('c.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('lote');

        $this->get('/admin/certificados-lote')->assertOk();
        $this->get('/admin/ordenes-compra')->assertOk();
        $this->post('/admin/zonas-envio', ['nombre' => 'Mal', 'cp_desde' => 3000, 'cp_hasta' => 2000, 'costo' => 1])->assertSessionHasErrors('cp_hasta');
    }

    public function test_el_login_de_distribuidores_limita_intentos(): void
    {
        $this->cliente();
        $modal = Livewire::test(\App\Livewire\Auth\LoginModal::class)->set('username', 'dist');

        for ($i = 0; $i < 5; $i++) {
            $modal->set('password', 'mal')->call('login');
        }
        $modal->set('password', 'secreto')->call('login')->assertSet('error', fn ($e) => str_contains($e, 'Demasiados intentos'));
        $this->assertFalse(auth('cliente')->check());
    }
}
