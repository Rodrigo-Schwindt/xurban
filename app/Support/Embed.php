<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Arma iframes a partir de lo que se carga en el admin (un <iframe> pegado o una URL),
 * dejando pasar solo dominios conocidos. Nunca imprime el HTML cargado tal cual.
 */
class Embed
{
    private const HOSTS_PERMITIDOS = [
        'www.google.com', 'google.com', 'maps.google.com', 'www.google.com.ar',
        'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com',
    ];

    public static function iframe(?string $codigo, string $titulo = 'Mapa'): HtmlString
    {
        $src = self::src($codigo);

        if (! $src) {
            return new HtmlString('');
        }

        return new HtmlString(sprintf(
            '<iframe src="%s" title="%s" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" allow="autoplay; encrypted-media; picture-in-picture"></iframe>',
            e($src),
            e($titulo)
        ));
    }

    /** URL embebible de un video de YouTube/Vimeo a partir de la URL normal del video */
    public static function videoSrc(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1];
        }

        if (preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return self::src($url);
    }

    private static function src(?string $codigo): ?string
    {
        $codigo = trim((string) $codigo);

        if ($codigo === '') {
            return null;
        }

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $codigo, $m)) {
            $codigo = html_entity_decode($m[1]);
        }

        $host = parse_url($codigo, PHP_URL_HOST);
        $scheme = parse_url($codigo, PHP_URL_SCHEME);

        if ($scheme !== 'https' || ! in_array(strtolower((string) $host), self::HOSTS_PERMITIDOS, true)) {
            return null;
        }

        return $codigo;
    }
}
