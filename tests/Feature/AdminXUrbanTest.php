<?php

namespace Tests\Feature;

use App\Models\Distribuidor;
use App\Models\Documento;
use App\Models\LineaVida;
use App\Models\Pagina;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SolicitudCertificado;
use App\Models\User;
use App\Models\Uso;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminXUrbanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_las_pantallas_nuevas_cargan(): void
    {
        $linea = LineaVida::create(['titulo' => 'Poste', 'visible' => true]);
        $dist = Distribuidor::create(['nombre' => 'Dist', 'visible' => true]);
        $doc = Documento::create(['seccion' => 'calidad', 'titulo' => 'ISO', 'visible' => true]);
        $sol = SolicitudCertificado::create(['nombre' => 'A', 'email' => 'a@a.com', 'lote' => 'L1']);

        foreach ([
            '/admin/lineas-vida', '/admin/lineas-vida/create', "/admin/lineas-vida/{$linea->id}/edit",
            '/admin/distribuidores', '/admin/distribuidores/create', "/admin/distribuidores/{$dist->id}/edit",
            '/admin/documentos', '/admin/documentos?seccion=descargas', '/admin/documentos/create', "/admin/documentos/{$doc->id}/edit",
            '/admin/usos', '/admin/solicitudes-certificado', "/admin/solicitudes-certificado/{$sol->id}",
            '/admin/paginas/home', '/admin/paginas/calidad', '/admin/paginas/res-18-25', '/admin/paginas/experiencia-de-usuario',
            '/admin/products/create', '/admin/nosotros',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/admin/paginas/inventada')->assertNotFound();
    }

    public function test_crud_de_lineas_de_vida(): void
    {
        $this->post('/admin/lineas-vida', [
            'titulo' => 'Interfix R', 'subtitulo' => 'Planta San Juan', 'descripcion' => '<ul><li>Seguro</li></ul>',
            'orden' => '1', 'visible' => '1', 'imagen' => UploadedFile::fake()->image('l.jpg'),
        ])->assertRedirect('/admin/lineas-vida');

        $linea = LineaVida::first();
        $this->assertTrue($linea->visible);
        Storage::disk('public')->assertExists($linea->imagen);

        // Sin imagen nueva conserva la anterior
        $this->put("/admin/lineas-vida/{$linea->id}", ['titulo' => 'Interfix R2'])->assertRedirect();
        $this->assertSame('Interfix R2', $linea->fresh()->titulo);
        $this->assertFalse($linea->fresh()->visible);
        $this->assertSame($linea->imagen, $linea->fresh()->imagen);

        $this->deleteJson("/admin/lineas-vida/{$linea->id}")->assertOk();
        $this->assertSame(0, LineaVida::count());
        Storage::disk('public')->assertMissing($linea->imagen);
    }

    public function test_la_linea_de_vida_nueva_exige_imagen(): void
    {
        $this->post('/admin/lineas-vida', ['titulo' => 'Sin foto'])->assertSessionHasErrors('imagen');
    }

    public function test_crud_de_distribuidores_valida_coordenadas(): void
    {
        $this->post('/admin/distribuidores', ['nombre' => 'X', 'lat' => '200'])->assertSessionHasErrors('lat');

        $this->post('/admin/distribuidores', ['nombre' => 'Segucuer', 'lat' => '-34.6', 'lng' => '-58.4', 'visible' => '1'])
            ->assertRedirect('/admin/distribuidores');
        $d = Distribuidor::first();
        $this->assertEqualsWithDelta(-34.6, $d->lat, 0.0001);

        $this->deleteJson("/admin/distribuidores/{$d->id}")->assertOk();
        $this->assertSame(0, Distribuidor::count());
    }

    public function test_documentos_por_seccion_y_quitar_archivo(): void
    {
        $this->post('/admin/documentos', [
            'seccion' => 'descargas', 'titulo' => 'Catálogo 2026', 'visible' => '1',
            'archivo' => UploadedFile::fake()->create('catalogo.pdf', 100, 'application/pdf'),
        ])->assertRedirect('/admin/documentos?seccion=descargas');

        $doc = Documento::first();
        Storage::disk('public')->assertExists($doc->archivo);

        $this->post('/admin/documentos', ['seccion' => 'inventada', 'titulo' => 'X'])->assertSessionHasErrors('seccion');

        $this->put("/admin/documentos/{$doc->id}", ['seccion' => 'descargas', 'titulo' => 'Catálogo', 'remove_archivo' => '1']);
        $this->assertNull($doc->fresh()->archivo);
        Storage::disk('public')->assertMissing($doc->archivo);
    }

    public function test_usos_y_asignacion_a_productos(): void
    {
        $this->post('/admin/usos', ['title' => 'Construcción'])->assertRedirect();
        $uso = Uso::first();

        $this->post('/admin/products', [
            'title' => 'Arnés EROS', 'codigo' => '30350001', 'visible' => '1', 'usos' => [$uso->id],
            'descripcion' => '<p>Arnés 1 punto</p>',
            'ficha_tecnica' => UploadedFile::fake()->create('ficha.pdf', 50, 'application/pdf'),
            'features' => [['texto' => 'Enganche dorsal', 'icono' => UploadedFile::fake()->image('i.png'), 'orden' => '1']],
            'caracteristicas' => [
                ['nombre' => 'Tensor', 'valor' => 'Crique', 'imagen' => UploadedFile::fake()->image('t.png')],
                ['nombre' => 'Largo (m)', 'valor' => '3m'],
                ['nombre' => '', 'valor' => 'se ignora'],
            ],
        ])->assertRedirect();

        $p = Product::with(['usos', 'features', 'characteristics'])->first();
        $this->assertSame('30350001', $p->codigo);
        $this->assertSame([$uso->id], $p->usos->pluck('id')->all());
        $this->assertCount(1, $p->features);
        $this->assertCount(2, $p->characteristics);
        Storage::disk('public')->assertExists($p->ficha_tecnica);
        $iconoTensor = $p->characteristics->firstWhere('nombre', 'Tensor')->imagen;
        Storage::disk('public')->assertExists($iconoTensor);

        // Al reeditar sin volver a subir, los íconos se conservan; si se quita la fila, se borra el archivo
        $this->put("/admin/products/{$p->id}", [
            'title' => 'Arnés EROS', 'visible' => '1',
            'features' => [['texto' => 'Enganche dorsal', 'icono_actual' => $p->features->first()->icono]],
            'caracteristicas' => [['nombre' => 'Largo (m)', 'valor' => '3m']],
        ])->assertRedirect();

        $p->refresh()->load(['usos', 'features', 'characteristics']);
        $this->assertCount(0, $p->usos);
        $this->assertNotNull($p->features->first()->icono);
        $this->assertCount(1, $p->characteristics);
        Storage::disk('public')->assertMissing($iconoTensor);

        $this->deleteJson("/admin/usos/{$uso->id}")->assertOk();
    }

    public function test_no_se_puede_reasignar_un_archivo_ajeno_por_campo_oculto(): void
    {
        $p = Product::create(['title' => 'P', 'visible' => true]);
        Storage::disk('public')->put('otro/archivo.png', 'x');

        $this->put("/admin/products/{$p->id}", [
            'title' => 'P',
            'features' => [['texto' => 'Hack', 'icono_actual' => 'otro/archivo.png']],
        ]);

        $this->assertNull($p->features()->first()->icono);
        Storage::disk('public')->assertExists('otro/archivo.png');
    }

    public function test_paginas_home_y_res(): void
    {
        $cat = ProductCategory::create(['title' => 'Sujeción', 'visible' => true]);

        $this->put('/admin/paginas/home', [
            'stats_titulo' => 'Frase',
            'stats' => [
                ['icono' => 'experiencia', 'destacado' => '+50 años', 'texto' => 'de experiencia'],
                ['icono' => 'experiencia', 'destacado' => '', 'texto' => ''],
            ],
            'categoria_destacada_id' => $cat->id,
            'distribuidores_imagen' => UploadedFile::fake()->image('d.jpg'),
        ])->assertRedirect('/admin/paginas/home');

        $home = Pagina::slug('home');
        $this->assertCount(1, $home->extra('stats'));
        $this->assertSame((string) $cat->id, (string) $home->extra('categoria_destacada_id'));
        Storage::disk('public')->assertExists($home->extra('distribuidores_imagen'));

        $this->put('/admin/paginas/home', ['stats' => [['icono' => 'inventado', 'texto' => 'x']]])->assertSessionHasErrors('stats.0.icono');

        $this->put('/admin/paginas/res-18-25', ['texto' => '<p>Hola</p>', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'])->assertRedirect();
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', Pagina::slug('res-18-25')->video);
        $this->get('/res-18-25')->assertOk()->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    }

    public function test_estado_de_solicitud_de_certificado(): void
    {
        $s = SolicitudCertificado::create(['nombre' => 'A', 'email' => 'a@a.com', 'lote' => 'L1']);

        $this->patch("/admin/solicitudes-certificado/{$s->id}/estado", ['estado' => 'respondida'])->assertRedirect();
        $this->assertSame('respondida', $s->fresh()->estado);
        $this->assertNotNull($s->fresh()->respondida_at);

        $this->patch("/admin/solicitudes-certificado/{$s->id}/estado", ['estado' => 'cualquiera'])->assertSessionHasErrors('estado');
    }

    public function test_un_usuario_sin_rol_no_entra_al_admin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'cliente']));
        $this->get('/admin/lineas-vida')->assertForbidden();
    }

    public function test_la_tabla_de_variantes_se_guarda_y_se_muestra_como_familia(): void
    {
        $izajes = ProductCategory::create(['title' => 'Izajes de cargas', 'visible' => true, 'solicitar_cotizacion' => true]);
        $variantes = [
            'columnas' => [
                ['titulo' => 'Código', 'grupo' => '', 'ancho' => 222],
                ['titulo' => 'Tiro D.', 'grupo' => 'Capacidad nominal (kg)', 'ancho' => 138],
                ['titulo' => 'Lazo', 'grupo' => 'Capacidad nominal (kg)', 'ancho' => 130],
                ['titulo' => '', 'grupo' => '', 'ancho' => null], // columna vacía: se descarta
            ],
            'filas' => [['81000101-SAG', '1000', '800', 'x'], ['', '', '', '']],
        ];

        $this->post('/admin/products', [
            'title' => 'Eslingas textiles simples', 'product_category_id' => $izajes->id, 'visible' => '1',
            'variantes_json' => json_encode($variantes),
        ])->assertRedirect();

        $p = Product::where('title', 'Eslingas textiles simples')->first();
        $this->assertSame(['Código', 'Tiro D.', 'Lazo'], array_column($p->variantes['columnas'], 'titulo'));
        $this->assertSame([['81000101-SAG', '1000', '800']], $p->variantes['filas']);
        $this->assertTrue($p->esFamilia());
        $this->assertSame([['grupo' => null, 'titulo' => 'Código', 'span' => 1], ['grupo' => 'Capacidad nominal (kg)', 'titulo' => 'Tiro D.', 'span' => 2]], $p->tablaVariantes()['cabecera']);

        $this->get("/admin/products/{$p->id}/edit")->assertOk()->assertSee('81000101-SAG');
        $this->get("/productos/{$p->id}")->assertOk()->assertSeeInOrder(['Capacidad nominal (kg)', 'Tiro D.', 'Lazo', '81000101-SAG', '1000', '800']);
        $this->get("/productos?category={$izajes->id}")->assertOk()->assertSee('aspect-[288/222]', false);

        // Sin variantes vuelve a ser un producto común
        $this->put("/admin/products/{$p->id}", ['title' => $p->title, 'product_category_id' => $izajes->id, 'visible' => '1', 'variantes_json' => ''])->assertRedirect();
        $this->assertNull($p->fresh()->variantes);
        $this->assertFalse($p->fresh()->esFamilia());
    }
}
