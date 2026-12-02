<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Dirección → coordenadas con Nominatim (OpenStreetMap). Sin API key; uso moderado (máx. 1 consulta por segundo).
 * Prueba de lo más preciso a lo más general: dirección completa, búsqueda estructurada,
 * y por último solo localidad/provincia (resultado "aproximado").
 */
class Geocodificador
{
    private const URL = 'https://nominatim.openstreetmap.org/search';

    /** @return array{lat: float, lng: float, aproximada: bool}|null */
    public static function buscar(?string $direccion, ?string $localidad, ?string $provincia): ?array
    {
        $direccion = self::limpiar($direccion);
        $localidad = self::limpiar($localidad);
        $provincia = self::limpiar($provincia);

        if (! $direccion && ! $localidad) {
            return null;
        }

        $intentos = [];
        if ($direccion) {
            $intentos[] = [['q' => implode(', ', array_filter([$direccion, $localidad, $provincia, 'Argentina']))], false];
            $intentos[] = [array_filter(['street' => $direccion, 'city' => $localidad, 'state' => $provincia, 'country' => 'Argentina']), false];
            // Abreviaturas comunes que Nominatim no entiende ("Av.", "Pres.", "Gral.")
            $expandida = self::expandir($direccion);
            if ($expandida !== $direccion) {
                $intentos[] = [['q' => implode(', ', array_filter([$expandida, $localidad, $provincia, 'Argentina']))], false];
            }
        }
        if ($localidad || $provincia) {
            $intentos[] = [['q' => implode(', ', array_filter([$localidad, $provincia, 'Argentina']))], true];
        }

        foreach ($intentos as $i => [$params, $aproximada]) {
            if ($i > 0) {
                usleep(1_100_000); // política de uso de Nominatim
            }
            if ($res = self::consultar($params)) {
                return $res + ['aproximada' => $aproximada];
            }
        }

        return null;
    }

    private static function consultar(array $params): ?array
    {
        $params += ['format' => 'json', 'limit' => 1, 'countrycodes' => 'ar'];

        return Cache::remember('geo:' . md5(json_encode($params)), now()->addDays(30), function () use ($params) {
            try {
                $res = Http::withHeaders(['User-Agent' => 'X-Urban sitio web (administracion de distribuidores)', 'Accept-Language' => 'es'])
                    ->timeout(10)
                    ->get(self::URL, $params);

                $primero = $res->successful() ? ($res->json()[0] ?? null) : null;

                return $primero ? ['lat' => round((float) $primero['lat'], 7), 'lng' => round((float) $primero['lon'], 7)] : null;
            } catch (\Throwable $e) {
                Log::warning('Geocodificación: ' . $e->getMessage(), ['params' => $params]);
                return null;
            }
        });
    }

    private static function limpiar(?string $texto): ?string
    {
        $texto = trim(preg_replace('/\s+/u', ' ', (string) $texto));

        return $texto === '' ? null : $texto;
    }

    private static function expandir(string $direccion): string
    {
        $abreviaturas = [
            '/\bAv(da)?\.?\s/iu'  => 'Avenida ',
            '/\bPres\.?\s/iu'     => 'Presidente ',
            '/\bGral\.?\s/iu'     => 'General ',
            '/\bDr\.?\s/iu'       => 'Doctor ',
            '/\bCnel\.?\s/iu'     => 'Coronel ',
            '/\bTte\.?\s/iu'      => 'Teniente ',
            '/\bSto\.?\s/iu'      => 'Santo ',
            '/\bPje\.?\s/iu'      => 'Pasaje ',
        ];

        return preg_replace(array_keys($abreviaturas), array_values($abreviaturas), $direccion);
    }
}
