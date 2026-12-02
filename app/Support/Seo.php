<?php

namespace App\Support;

use App\Models\Metadata;
use App\Models\Novedades;
use App\Models\Product;
use Illuminate\Support\Str;

class Seo
{
    public static function forCurrentRoute(array $overrides = []): array
    {
        $routeName = optional(request()->route())->getName();
        $routeId = request()->route('id');

        $title = self::title(null);
        $description = 'X-Urban - Soluciones integrales para trabajo en altura e izaje.';
        $keywords = 'x-urban, proteccion en altura, sujecion de cargas, izaje de cargas, lineas de vida';
        // Imagen para compartir en redes (1200x630). Productos y notas del blog usan su propia foto.
        $imagenPorDefecto = asset('og-image.png');
        $image = $imagenPorDefecto;
        $type = 'website';
        $robots = 'index, follow';
        $metadata = null;

        if ($routeName === 'home') {
            $metadata = Metadata::getForSection('home');
            $title = self::title();
        } elseif ($routeName === 'nosotros') {
            $metadata = Metadata::getForSection('nosotros');
            $title = self::title('Nosotros');
        } elseif ($routeName === 'productos.public') {
            $metadata = Metadata::getForSection('productos');
            $title = self::title('Productos');
        } elseif ($routeName === 'producto.detalle' && $routeId) {
            $product = Product::with(['images', 'category', 'characteristics'])->find($routeId);
            $metadata = Metadata::getForProduct($routeId);

            if ($product) {
                $title = self::title($product->title);
                $description = self::productDescription($product);
                $keywords = self::productKeywords($product);
                $image = $product->cover_url ? asset($product->cover_url) : $image;
                $type = 'product';
            }
        } elseif ($routeName === 'novedades.public') {
            $metadata = Metadata::getForSection('novedades');
            $title = self::title('Novedades');
        } elseif ($routeName === 'novedad.detalle' && $routeId) {
            $novedad = Novedades::find($routeId);
            $metadata = Metadata::getForNovedad($routeId);

            if ($novedad) {
                $title = self::title($novedad->title);
                $description = self::clean(Str::limit($novedad->description ?: $novedad->title, 160, ''));
                $image = $novedad->image ? asset('storage/' . $novedad->image) : $image;
                $type = 'article';
            }
        } elseif ($routeName === 'contacto') {
            $metadata = Metadata::getForSection('contacto');
            $title = self::title('Contacto');
        } elseif ($routeName === 'cotizaciones.create') {
            $title = self::title('Solicitar cotizacion');
            $description = 'Formulario para solicitar cotizaciones de productos X-Urban.';
            $keywords = 'X-Urban, cotizacion, proteccion en altura, izaje';
        } elseif (Str::startsWith((string) $routeName, 'cliente.')) {
            $title = self::title(self::privateTitle((string) $routeName));
            $description = 'Zona privada de clientes X-Urban.';
            $keywords = 'X-Urban, zona privada';
            $robots = 'noindex, nofollow';
        } elseif (request()->is('admin*') || $routeName === 'login') {
            $title = self::title('Panel Administrativo');
            $description = 'Panel administrativo X-Urban.';
            $keywords = 'X-Urban, admin';
            $robots = 'noindex, nofollow';
        }

        if ($metadata) {
            $description = $metadata->description ?: $description;
            $keywords = $metadata->keywords ?: $keywords;
        }

        return [
            'title' => $overrides['title'] ?? $title,
            'description' => $overrides['description'] ?? self::clean($description),
            'keywords' => $overrides['keywords'] ?? self::clean($keywords),
            'robots' => $overrides['robots'] ?? $robots,
            'canonical' => $overrides['canonical'] ?? url()->current(),
            'image' => $overrides['image'] ?? $image,
            // Medidas solo para og-image.png (las fotos de productos/notas tienen tamaños variables)
            'image_es_og' => ($overrides['image'] ?? $image) === $imagenPorDefecto,
            'type' => $overrides['type'] ?? $type,
            'site_name' => self::brand(),
        ];
    }

    public static function brand(): string
    {
        return config('app.name') && config('app.name') !== 'Laravel'
            ? config('app.name')
            : 'X-Urban';
    }

    public static function title(?string $page = null): string
    {
        $brand = self::brand();

        return filled($page) ? trim($page) . ' | ' . $brand : $brand;
    }

    private static function privateTitle(string $routeName): string
    {
        return [
            'cliente.productos' => 'Productos',
            'cliente.carrito' => 'Carrito',
            'cliente.pedidos' => 'Historico de pedidos',
            'cliente.pedido.detalle' => 'Detalle de pedido',
            'cliente.precios' => 'Lista de precios',
            'cliente.cuenta-corriente' => 'Cuenta corriente',
            'cliente.info-pagos' => 'Info de pagos',
            'cliente.login' => 'Zona privada',
        ][$routeName] ?? 'Zona privada';
    }

    private static function productDescription(Product $product): string
    {
        $parts = collect([
            $product->title,
            $product->codigo ? 'Codigo ' . $product->codigo : null,
            $product->category?->title,
        ]);

        return self::clean(Str::limit($parts->filter()->implode(' - '), 160, ''));
    }

    private static function productKeywords(Product $product): string
    {
        return collect()
            ->push('X-Urban')
            ->push($product->codigo)
            ->push($product->title)
            ->push($product->category?->title)
            ->merge($product->characteristics->flatMap(fn ($char) => [$char->nombre, $char->valor]))
            ->map(fn ($value) => self::clean($value))
            ->filter()
            ->unique(fn ($value) => Str::lower($value))
            ->values()
            ->implode(', ');
    }

    private static function clean($value): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text ?? '');
    }
}
