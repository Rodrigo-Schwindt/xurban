<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Distribuidor;
use App\Models\Documento;
use App\Models\LineaVida;
use App\Models\Nosotros;
use App\Models\NovCategories;
use App\Models\Novedades;
use App\Models\Pagina;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Sliders;
use App\Models\Uso;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Contenido inicial tomado del Figma de X-Urban: datos de contacto, categorías,
 * líneas de vida, textos institucionales y algunos ejemplos (productos, distribuidores, notas).
 * Es idempotente: no pisa lo que ya se haya cargado desde el admin.
 */
class XUrbanContenidoSeeder extends Seeder
{
    public function run(): void
    {
        $this->contacto();
        $categorias = $this->categorias();
        $this->productos($categorias['Sujeción de cargas']);
        $this->arneses($categorias['Protección en altura']);
        $this->izajes($categorias['Izajes de cargas']);
        $this->lineasVida();
        $this->paginas($categorias['Sujeción de cargas']);
        $this->nosotros();
        $this->documentos();
        $this->distribuidores();
        $this->novedades();
        $this->slider();
        $this->tienda();
    }

    /** Zonas de envío y datos de la tienda de ejemplo (editables en Admin → Tienda: pagos y envíos) */
    private function tienda(): void
    {
        if (\App\Models\ZonaEnvio::doesntExist()) {
            \App\Models\ZonaEnvio::create(['nombre' => 'AMBA', 'cp_desde' => 1000, 'cp_hasta' => 1999, 'costo' => 8000, 'demora' => '24 a 48 hs', 'activo' => true]);
            \App\Models\ZonaEnvio::create(['nombre' => 'Interior del país', 'cp_desde' => 2000, 'cp_hasta' => 9999, 'costo' => 15000, 'demora' => '3 a 5 días hábiles', 'activo' => true]);
        }

        $config = \App\Models\CarritoConfig::first() ?? new \App\Models\CarritoConfig();
        $config->tienda_envio_gratis_desde ??= 100000;
        // Formas de entrega del carrito de distribuidores (costo 0 = se coordina)
        $config->tipos_entrega = $config->tipos_entrega ?: [
            ['nombre' => 'Retiro por fábrica', 'costo' => 0],
            ['nombre' => 'Envío AMBA', 'costo' => 0],
            ['nombre' => 'Envío expreso (Interior del país)', 'costo' => 0],
        ];
        $config->tienda_info_transferencia ??= '<p>Titular: X-Urban<br>Banco: (completar)<br>CBU: (completar)<br>Alias: (completar)<br>CUIT: (completar)</p>';
        $config->save();
    }

    /** Copia un asset del seeder al disco public y devuelve la ruta guardada (busca .jpg o .png) */
    private function subir(string $carpeta, string $nombre, string $destino): ?string
    {
        foreach (['jpg', 'png', 'svg'] as $ext) {
            $origen = database_path("seeders/assets/{$carpeta}/{$nombre}.{$ext}");
            if (is_file($origen)) {
                $ruta = "{$destino}/{$nombre}.{$ext}";
                Storage::disk('public')->put($ruta, file_get_contents($origen));
                return $ruta;
            }
        }

        return null;
    }

    private function contacto(): void
    {
        $contact = Contact::first() ?? new Contact();
        foreach ([
            'direction_adm' => 'Manuel Blanco Encalada 3037 (B1824) Lanús',
            'mail_adm'      => 'info@x-urban.com.ar',
            'phone_amd'     => '+(54 9) 11 5046 0000',
            'wssp'          => '+(54 9) 11 2265 6290',
            'horario'       => 'Lunes a Viernes: 8hs a 18hs',
            'frame_adm'     => 'https://www.google.com/maps?q=Manuel+Blanco+Encalada+3037,+Lan%C3%BAs,+Buenos+Aires&output=embed',
        ] as $campo => $valor) {
            $contact->{$campo} = $contact->{$campo} ?: $valor;
        }
        $contact->save();
    }

    /** @return array<string, ProductCategory> raíces por título */
    private function categorias(): array
    {
        // Líneas de vida dejó de ser categoría: ahora es una sección propia
        ProductCategory::whereNull('parent_id')->where('title', 'Lineas de vida')->doesntHave('products')->doesntHave('children')->delete();

        $arbol = [
            'Protección en altura' => ['imagen' => 'proteccion-en-altura', 'cotiza' => true, 'hijos' => [
                'Arneses y cinturones'                  => 'arneses-y-cinturones',
                'Sistema anticaídas'                    => 'sistema-anticaidas',
                'Puntos de anclaje'                     => 'puntos-de-anclaje',
                'Kit´s & accesorios'                    => 'kits-y-accesorios',
                'Trabajo en altura & acceso por cuerda' => 'trabajo-en-altura-y-acceso-por-cuerda',
            ]],
            'Izajes de cargas' => ['imagen' => 'izajes-de-cargas', 'cotiza' => true, 'hijos' => [
                'Accesorios'               => 'izajes-accesorios',
                'Eslingas standard CS 7:1' => 'eslingas-standard-cs-7-1',
            ]],
            'Sujeción de cargas' => ['imagen' => 'sujecion-de-cargas', 'cotiza' => false, 'hijos' => [
                'Accesorios'         => 'sujecion-accesorios',
                'Accesorios cadenas' => 'accesorios-cadenas',
                'Accesorios loneros' => 'accesorios-loneros',
                'Equipos de 100 mm'  => 'equipos-de-100-mm',
                'Equipos de 25 mm'   => 'equipos-de-25-mm',
                'Equipos de 50 mm'   => 'equipos-de-50-mm',
                'Eslingas 4x4'       => 'eslingas-4x4',
            ]],
        ];

        $raices = [];
        $orden = 1;
        foreach ($arbol as $titulo => $def) {
            $raiz = ProductCategory::firstOrCreate(
                ['title' => $titulo, 'parent_id' => null],
                ['orden' => (string) $orden, 'visible' => true, 'solicitar_cotizacion' => $def['cotiza']]
            );
            if (! $raiz->image) {
                $raiz->update(['image' => $this->subir('categorias', $def['imagen'], 'product-categories')]);
            }
            $raices[$titulo] = $raiz;
            $orden++;

            $ordenHijo = 1;
            foreach ($def['hijos'] as $tituloHijo => $imagen) {
                $hijo = ProductCategory::firstOrCreate(
                    ['title' => $tituloHijo, 'parent_id' => $raiz->id],
                    ['orden' => str_pad((string) $ordenHijo, 2, '0', STR_PAD_LEFT), 'visible' => true]
                );
                $ordenHijo++;
                if (! $hijo->image) {
                    $hijo->update(['image' => $this->subir('categorias', $imagen, 'product-categories')]);
                }
            }
        }

        return $raices;
    }

    /** Ejemplos de la home del Figma (Sujeción de cargas → Equipos de 25 mm) */
    /** Arneses del frame "Protección en altura A" (productos que se consultan, sin precio) */
    private function arneses(ProductCategory $proteccion): void
    {
        $categoria = $proteccion->children()->where('title', 'Arneses y cinturones')->first() ?? $proteccion;

        $ejemplos = [
            ['30350001', 'EROS STD'], ['30350012', 'EROS CA'], ['30350004', 'APOLO STD'],
            ['30350025', 'APOLO CA'], ['30350007', 'ZEUS STD'], ['30350026', 'ZEUS "L"'],
            ['30350005', 'ZEUS "R"'], ['30350010', 'ARIÓN'], ['30350015', 'THOR'],
        ];

        foreach ($ejemplos as $i => [$codigo, $titulo]) {
            $producto = Product::firstOrCreate(['codigo' => $codigo], [
                'title' => $titulo,
                'product_category_id' => $categoria->id,
                'orden' => (string) ($i + 1),
                'visible' => true,
                'descripcion' => '<p>Arnes 1 PTO. de conexión dorsal regulación en hombros y piernas</p>',
            ]);

            if ($producto->images()->doesntExist() && ($ruta = $this->subir('productos', $codigo, 'products'))) {
                ProductImage::create(['product_id' => $producto->id, 'image' => $ruta, 'is_cover' => true, 'orden' => '1']);
            }
        }
    }

    /** Familias de "Izajes de cargas A/B": sin código ni precio, con tabla de variantes */
    private function izajes(ProductCategory $izajes): void
    {
        $eslingas = $izajes->children()->where('title', 'Eslingas standard CS 7:1')->first() ?? $izajes;
        $accesorios = $izajes->children()->where('title', 'Accesorios')->first() ?? $izajes;

        // Anchos medidos en el frame: el texto de cada columna arranca 20px después del borde
        $columnas = [
            ['titulo' => 'Código', 'grupo' => null, 'ancho' => 222],
            ['titulo' => 'Descripción', 'grupo' => null, 'ancho' => 328],
            ['titulo' => 'Tiro D.', 'grupo' => 'Capacidad nominal (kg)', 'ancho' => 138],
            ['titulo' => 'Lazo', 'grupo' => 'Capacidad nominal (kg)', 'ancho' => 130],
            ['titulo' => '“U”', 'grupo' => 'Capacidad nominal (kg)', 'ancho' => 140],
            ['titulo' => 'Terminal', 'grupo' => null, 'ancho' => 162],
        ];
        $filas = [];
        $capacidades = [['01', 1000, 800, 2000], ['02', 2000, 1600, 4000], ['40', 4000, 3200, 8000], ['65', 6500, 5200, 13000]];
        $tipos = [
            'SAG' => ['Argolla-Gancho', ['60401000', '60402000', '60404500', '60407000']],
            'SAO' => ['Argolla-Ojal', ['OJAL TEXTIL', 'OJAL TEXTIL', 'OJAL TEXTIL', 'OJAL TEXTIL']],
            'SAA' => ['Argolla-Argolla', ['60501600', '60502700', '60504000', '60506500']],
        ];
        foreach ($tipos as $sufijo => [$descripcion, $terminales]) {
            foreach ($capacidades as $i => [$t, $tiro, $lazo, $u]) {
                $filas[] = ["8100{$t}01-{$sufijo}", "Esl. Mult. 1R {$descripcion}", (string) $tiro, (string) $lazo, (string) $u, $terminales[$i]];
            }
        }

        $familias = [
            ['eslingas-textiles-simples', 'Eslingas textiles simples', $eslingas, ['columnas' => $columnas, 'filas' => $filas]],
            ['eslingas-std-circulares', 'Eslingas STD circulares', $eslingas, null],
            ['grilletes', 'Grilletes', $accesorios, null],
            ['garras-de-izaje-horizontal', 'Garras de izaje horizontal', $accesorios, null],
            ['anilla-master', 'Anilla master', $accesorios, null],
            ['anilla-ensamblada', 'Anilla ensamblada', $accesorios, null],
            ['gancho-clevis', 'Gancho clevis', $accesorios, null],
            ['conector-links', 'Conector links', $accesorios, null],
            ['cadena-g80', 'Cadena G80', $accesorios, null],
            ['gancho-de-ojo', 'Gancho de ojo', $accesorios, null],
        ];

        foreach ($familias as $i => [$archivo, $titulo, $categoria, $variantes]) {
            // Las demás familias quedan con las columnas listas para cargar sus códigos desde el admin
            $variantes ??= ['columnas' => $columnas, 'filas' => []];
            $producto = Product::firstOrCreate(['title' => $titulo, 'product_category_id' => $categoria->id], [
                'orden' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                'visible' => true,
                'variantes' => $variantes,
            ]);

            if ($producto->images()->doesntExist() && ($ruta = $this->subir('productos', "izajes-{$archivo}", 'products'))) {
                ProductImage::create(['product_id' => $producto->id, 'image' => $ruta, 'is_cover' => true, 'orden' => '1']);
            }
        }
    }

    private function productos(ProductCategory $sujecion): void
    {
        $categoria = $sujecion->children()->where('title', 'Equipos de 25 mm')->first() ?? $sujecion;

        $ejemplos = [
            ['40100002', 'Equipo 25mm con hebilla y gancho "S"'],
            ['40100005', 'Equipo 25mm con crique y Terminal "S"'],
            ['40100053', 'Equipo 25mm con crique y Terminal "J"'],
            ['40100054', 'Equipo Circular 25mm con hebilla'],
        ];

        foreach ($ejemplos as $i => [$codigo, $titulo]) {
            $producto = Product::firstOrCreate(['codigo' => $codigo], [
                'title' => $titulo,
                'product_category_id' => $categoria->id,
                'orden' => (string) ($i + 1),
                'visible' => true,
                'destacado' => true,
                'precio' => 150000,
                'precio_usd' => 10,
            ]);

            if ($producto->images()->doesntExist() && ($ruta = $this->subir('productos', $codigo, 'products'))) {
                ProductImage::create(['product_id' => $producto->id, 'image' => $ruta, 'is_cover' => true, 'orden' => '1']);
            }

            if ($producto->characteristics()->doesntExist()) {
                // Columnas de la tabla técnica del frame "Sujeción de cargas B" (Tensor y Terminal con ícono)
                $producto->characteristics()->createMany([
                    ['nombre' => 'Tensor', 'valor' => 'Crique', 'imagen' => $this->subir('caracteristicas', 'tensor', 'characteristics'), 'orden' => '1'],
                    ['nombre' => 'Terminal', 'valor' => 'Gancho S', 'imagen' => $this->subir('caracteristicas', 'terminal', 'characteristics'), 'orden' => '2'],
                    ['nombre' => 'Largo (m)', 'valor' => '3m', 'orden' => '3'],
                    ['nombre' => 'CMR', 'valor' => '750 kg', 'orden' => '4'],
                ]);
            }
        }

        // Usos del filtro lateral ("Usos" en el frame "Sujeción de cargas A")
        $productos = Product::whereIn('codigo', array_column($ejemplos, 0))->pluck('id');
        foreach (['Transporte de cargas', 'Logística', 'Construcción'] as $i => $titulo) {
            Uso::firstOrCreate(['title' => $titulo], ['orden' => (string) ($i + 1)])
                ->products()->syncWithoutDetaching($productos);
        }
    }

    private function lineasVida(): void
    {
        $beneficios = '<ul>'
            . '<li>Máxima seguridad: protección continua contra caídas en trabajos en altura.</li>'
            . '<li>Mayor eficiencia: permite desplazamientos seguros y sin interrupciones.</li>'
            . '<li>Cumplimiento normativo: sistema certificados bajo IRAM 3626 y EN 795.</li>'
            . '<li>Fácil instalación y mantenimiento: diseñados para una instalación rápida y de bajo mantenimiento.</li>'
            . '<li>Ideal para transportes: solución segura y robusta para camiones, bateas y cisternas.</li>'
            . '<li>Durabilidad y resistencia: estructura de alta resistencia para uso intensivo</li>'
            . '</ul>';

        $lineas = [
            ['Líneas de vida rígidas', 'Estación de trabajo en altura para transporte.', 'lineas-de-vida-rigidas', $beneficios],
            ['Estación de enlonado doble 12 metros', 'Empresa de Transporte Don Pedro — Bahía Blanca.', 'estacion-de-enlonado-doble', null],
            ['Estación de enlonado 12 metros', 'Agrofina — Planta Zárate.', 'estacion-de-enlonado', null],
            ['Línea de vida Interfix R', 'Placo Saint-Gobain — Planta San Juan.', 'interfix-r', null],
            ['Línea de vida Interfix M', 'Toyota — Planta Zárate.', 'interfix-m', null],
            ['Línea de vida Poste', 'Mercedes-Benz — Planta Virrey del Pino.', 'poste', null],
        ];

        foreach ($lineas as $i => [$titulo, $subtitulo, $imagen, $descripcion]) {
            $linea = LineaVida::firstOrCreate(['titulo' => $titulo], [
                'subtitulo' => $subtitulo,
                'descripcion' => $descripcion,
                'orden' => (string) ($i + 1),
                'visible' => true,
            ]);
            if (! $linea->imagen) {
                $linea->update(['imagen' => $this->subir('lineas', $imagen, 'lineas-vida')]);
            }
        }
    }

    private function paginas(ProductCategory $sujecion): void
    {
        $textoEmpresa = '<p>X-URBAN es una empresa dedicada a la fabricación de productos para la Seguridad en Trabajo en Altura, Izaje y Sujeción de Carga que desde su predio de más de 8000m2 ubicado en Lanús, realiza de principio a fin todos los procesos productivos bajo el cumplimiento de los mas altos estándares de calidad.</p>';

        $home = Pagina::slug('home');
        if (! $home->exists) {
            $home->fill(['extra' => [
                'stats_titulo' => 'Experiencia que protege. Innovación que impulsa.',
                'stats' => [
                    ['icono' => 'experiencia',           'destacado' => '+50 años',             'texto' => 'de experiencia en la industria'],
                    ['icono' => 'superficie-productiva', 'destacado' => '+8.150 m²',            'texto' => 'de superficie productiva'],
                    ['icono' => 'fabricacion-seguridad', 'destacado' => 'Fabricación integral', 'texto' => 'de soluciones de seguridad industrial'],
                ],
                'categoria_destacada_id' => $sujecion->id,
                'distribuidores_titulo' => 'Conocé nuestros distribuidores',
                'distribuidores_imagen' => $this->subir('home', 'distribuidores', 'paginas'),
            ]])->save();
        }

        $calidad = Pagina::slug('calidad');
        if (! $calidad->exists) {
            $calidad->fill([
                'titulo' => 'Compromiso de calidad',
                'texto' => '<p>X-Urban es la única empresa de la región que posee su planta de producción con la posibilidad de hacer sus productos de manera integral. Y, para ofrecerle la mayor calidad a los usuarios estamos comprometidos en cumplir diariamente con los requerimientos exigidos por los Organismos de Normalización y Certificación.</p>',
                'imagen' => $this->subir('home', 'calidad', 'paginas'),
            ])->save();
        }

        $res = Pagina::slug('res-18-25');
        if (! $res->exists) {
            $res->fill([
                'texto' => $textoEmpresa,
                'imagen' => $this->subir('home', 'nosotros-quienes', 'paginas'),
            ])->save();
        }

        Pagina::slug('experiencia-de-usuario')->save();
    }

    private function nosotros(): void
    {
        $n = Nosotros::first() ?? new Nosotros();
        if ($n->exists && $n->title) {
            return;
        }

        $n->fill([
            'title' => 'Quiénes somos',
            'description' => '<p>X-URBAN es una empresa dedicada a la fabricación de productos para la Seguridad en Trabajo en Altura, Izaje y Sujeción de Carga que desde su predio de más de 8000m2 ubicado en Lanús, realiza de principio a fin todos los procesos productivos bajo el cumplimiento de los mas altos estándares de calidad.</p>',
            'image' => $this->subir('home', 'nosotros-quienes', 'nosotros'),
            'title_1' => 'Misión',
            'description_1' => 'Desarrollar y fabricar soluciones confiables para la seguridad en trabajos en altura, izaje y sujeción de cargas, combinando innovación, calidad y experiencia industrial para brindar productos que protejan a las personas, las cargas y las operaciones de nuestros clientes.',
            'title_2' => 'Visión',
            'description_2' => 'Ser una empresa referente en soluciones de seguridad industrial en Argentina y la región, reconocida por la calidad de nuestros productos, la innovación constante y la capacidad de ofrecer soluciones integrales adaptadas a las necesidades de cada industria.',
            'title_3' => 'Valores',
            'description_3' => 'Seguridad, Calidad, Innovación, Compromiso, Confianza, Trabajo en equipo',
            'title_4' => '¿Por que elegirnos?',
            'image_4' => $this->subir('home', 'nosotros-equipo', 'nosotros'),
        ])->save();
    }

    private function documentos(): void
    {
        $docs = [
            ['calidad', 'Políticas de calidad', null],
            ['calidad', 'Certificados ISO 9001', 'icono-tuv'],
        ];

        foreach ($docs as $i => [$seccion, $titulo, $icono]) {
            Documento::firstOrCreate(['seccion' => $seccion, 'titulo' => $titulo], [
                'icono' => $icono ? $this->subir('home', $icono, 'documentos/iconos') : null,
                'orden' => (string) ($i + 1),
                'visible' => true,
            ]);
        }
    }

    /** Ejemplos del Figma (dirección aproximada en el mapa) */
    private function distribuidores(): void
    {
        $lista = [
            ['BOMBEROMANÍA', 'Pres. Luis Sáenz Peña 236', 'Ciudad Autónoma de Buenos Aires', '01152528940', null, 'https://www.bomberomania.com.ar/', -34.6106, -58.3878],
            ['ESCALERAS MIL', 'Av. Caseros 1980', 'Ciudad Autónoma de Buenos Aires', '4306 - 1111 / 1589', 'info@escalerasmil.com', null, -34.6366, -58.3925],
            ['SEGUCUER S.A.', 'Av. Caseros 1980', 'Ciudad Autónoma de Buenos Aires', '2059 - 4083 / 4306 - 5782', 'ventas@segucuer.com.ar', null, -34.6280, -58.3902],
            ['GAED S.A.', 'Av. Caseros 1980', 'Ciudad Autónoma de Buenos Aires', '4301 - 1045', null, null, -34.6455, -58.3820],
        ];

        foreach ($lista as $i => [$nombre, $direccion, $provincia, $tel, $email, $web, $lat, $lng]) {
            Distribuidor::firstOrCreate(['nombre' => $nombre], [
                'direccion' => $direccion, 'provincia' => $provincia, 'telefono' => $tel,
                'email' => $email, 'web' => $web, 'lat' => $lat, 'lng' => $lng,
                'orden' => (string) ($i + 1), 'visible' => true,
            ]);
        }
    }

    private function novedades(): void
    {
        // Restos del "banner global" que fatan guardaba como una novedad vacía
        Novedades::where('title', 'Banner global')->whereNull('image')
            ->where(fn ($q) => $q->whereNull('description')->orWhere('description', ''))
            ->delete();

        $cats = collect(['Empresa', 'Eventos', 'Carreras'])->mapWithKeys(fn ($t, $i) => [
            $t => NovCategories::firstOrCreate(['title' => $t], ['orden' => (string) ($i + 1)]),
        ]);

        $notas = [
            ['Innovación en seguridad industrial', 'Descubrí cómo la evolución en el diseño de nuestros componentes de izaje optimiza la seguridad y la productividad en cada operación.', 'innovacion'],
            ['Claves para la inspección y mantenimiento en altura', 'Una guía práctica para identificar el desgaste prematuro en arneses y líneas de vida antes de que se convierta en un riesgo.', 'inspeccion'],
            ['Nueva línea de productos certificados', 'Presentamos nuestra última incorporación en sistemas de sujeción y protección, certificada bajo las normas vigentes.', 'certificados'],
        ];

        foreach ($notas as $i => [$titulo, $texto, $imagen]) {
            $nota = Novedades::firstOrCreate(['title' => $titulo], [
                'description' => "<p>{$texto}</p>",
                'orden' => (string) ($i + 1),
                'destacado' => true,
            ]);
            if (! $nota->image) {
                $nota->update(['image' => $this->subir('novedades', $imagen, 'novedades')]);
            }
            $nota->novcategories()->syncWithoutDetaching([$cats['Empresa']->id]);
        }
    }

    private function slider(): void
    {
        if (Sliders::exists()) {
            return;
        }

        Sliders::create([
            'title' => 'Protección sin límites',
            'description' => 'Soluciones integrales para trabajo en altura e izaje.',
            'image' => $this->subir('home', 'nosotros-equipo', 'sliders'),
            'orden' => '1',
            'url' => '/nosotros',
            'button_text' => 'Conocé más',
            'button_target' => '_self',
        ]);
    }
}
