<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Contenido inicial tomado del Figma de X-Urban (datos de contacto y árbol de categorías).
 * Es idempotente: se puede correr varias veces sin duplicar.
 */
class XUrbanContenidoSeeder extends Seeder
{
    public function run(): void
    {
        $contact = Contact::first() ?? new Contact();
        $contact->fill([
            'direction_adm' => 'Manuel Blanco Encalada 3037 (B1824) Lanús',
            'mail_adm'      => 'info@x-urban.com.ar',
            'phone_amd'     => '+(54 9) 11 5046 0000',
            'wssp'          => '+(54 9) 11 2265 6290',
            'horario'       => 'Lunes a Viernes: 8hs a 18hs',
        ])->save();

        $arbol = [
            'Protección en altura' => [
                'Arneses y cinturones'                  => 'arneses-y-cinturones.png',
                'Sistema anticaídas'                    => 'sistema-anticaidas.png',
                'Puntos de anclaje'                     => 'puntos-de-anclaje.png',
                'Kit´s & accesorios'                    => 'kits-y-accesorios.png',
                'Trabajo en altura & acceso por cuerda' => 'trabajo-en-altura-y-acceso-por-cuerda.png',
            ],
            'Izajes de cargas' => [
                'Accesorios'               => 'izajes-accesorios.png',
                'Eslingas standard CS 7:1' => 'eslingas-standard-cs-7-1.png',
            ],
            'Sujeción de cargas' => [
                'Accesorios'         => 'sujecion-accesorios.png',
                'Accesorios cadenas' => 'accesorios-cadenas.png',
                'Accesorios loneros' => 'accesorios-loneros.png',
                'Equipos de 100 mm'  => 'equipos-de-100-mm.png',
                'Equipos de 25 mm'   => 'equipos-de-25-mm.png',
                'Equipos de 50 mm'   => 'equipos-de-50-mm.png',
                'Eslingas 4x4'       => 'eslingas-4x4.png',
            ],
            'Lineas de vida' => [],
        ];

        $ordenRaiz = 1;
        foreach ($arbol as $titulo => $hijos) {
            $raiz = ProductCategory::firstOrCreate(
                ['title' => $titulo, 'parent_id' => null],
                ['orden' => (string) $ordenRaiz, 'visible' => true]
            );
            $ordenRaiz++;

            $ordenHijo = 1;
            foreach ($hijos as $tituloHijo => $imagen) {
                $hijo = ProductCategory::firstOrCreate(
                    ['title' => $tituloHijo, 'parent_id' => $raiz->id],
                    ['orden' => str_pad((string) $ordenHijo, 2, '0', STR_PAD_LEFT), 'visible' => true]
                );
                $ordenHijo++;

                if (! $hijo->image) {
                    $origen = database_path('seeders/assets/categorias/' . $imagen);
                    if (is_file($origen)) {
                        $destino = 'product-categories/' . $imagen;
                        Storage::disk('public')->put($destino, file_get_contents($origen));
                        $hijo->update(['image' => $destino]);
                    }
                }
            }
        }
    }
}
