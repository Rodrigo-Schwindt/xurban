<?php

namespace App\Support;

use App\Models\Venta;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integración mínima con Mercado Pago Checkout Pro (API REST, sin SDK).
 * Credenciales en .env: MERCADOPAGO_ACCESS_TOKEN y, opcional, MERCADOPAGO_WEBHOOK_SECRET.
 * Pruebas: con un token "TEST-" se usa el checkout sandbox; con el token de una cuenta vendedora de prueba
 * (APP_USR-… de un TESTUSER) se usa el checkout normal y se paga con una cuenta compradora de prueba.
 */
class MercadoPago
{
    private const API = 'https://api.mercadopago.com';

    public static function configurado(): bool
    {
        return filled(config('services.mercadopago.access_token'));
    }

    /** Token "TEST-" (credenciales de prueba de una aplicación): usa el checkout sandbox */
    private static function tokenSandbox(): bool
    {
        return str_starts_with((string) config('services.mercadopago.access_token'), 'TEST-');
    }

    /**
     * Los pagos no son reales: token "TEST-" o cuenta vendedora de prueba (tag "test_user").
     * Se consulta a la API una vez por día y por token.
     */
    public static function modoPrueba(): bool
    {
        $token = (string) config('services.mercadopago.access_token');
        if (! $token) {
            return false;
        }
        if (self::tokenSandbox()) {
            return true;
        }

        return Cache::remember('mp-test-user:' . sha1($token), now()->addDay(), function () use ($token) {
            try {
                $res = Http::withToken($token)->timeout(8)->get(self::API . '/users/me');
                return $res->successful() && in_array('test_user', (array) $res->json('tags'), true);
            } catch (\Throwable) {
                return false;
            }
        });
    }

    /** Crea la preferencia de pago y devuelve [id, init_point] */
    public static function crearPreferencia(Venta $venta): array
    {
        $venta->loadMissing('items');

        $items = $venta->items->map(fn ($i) => [
            'id' => (string) ($i->codigo ?: $i->product_id),
            'title' => mb_substr($i->titulo, 0, 250),
            'quantity' => (int) $i->cantidad,
            'unit_price' => round((float) $i->precio_unitario, 2),
            'currency_id' => 'ARS',
        ])->values()->all();

        if ((float) $venta->envio_costo > 0) {
            $items[] = ['id' => 'envio', 'title' => 'Envío: ' . ($venta->envio_detalle ?: 'a domicilio'), 'quantity' => 1, 'unit_price' => round((float) $venta->envio_costo, 2), 'currency_id' => 'ARS'];
        }

        $urlRetorno = route('tienda.compra', $venta->token);

        $payload = [
            'items' => $items,
            'payer' => ['name' => $venta->nombre, 'email' => $venta->email],
            'external_reference' => (string) $venta->id,
            'statement_descriptor' => 'X-URBAN',
            'back_urls' => ['success' => $urlRetorno, 'pending' => $urlRetorno, 'failure' => $urlRetorno],
        ];

        // Mercado Pago rechaza auto_return y notification_url con URLs locales (http://localhost)
        if (str_starts_with($urlRetorno, 'https://')) {
            $payload['auto_return'] = 'approved';
            $payload['notification_url'] = route('webhooks.mercadopago');
        }

        $res = Http::withToken(config('services.mercadopago.access_token'))
            ->timeout(15)
            ->post(self::API . '/checkout/preferences', $payload);

        $link = self::tokenSandbox() ? ($res->json('sandbox_init_point') ?: $res->json('init_point')) : $res->json('init_point');

        if (! $res->successful() || ! $link) {
            throw new RuntimeException('Mercado Pago no creó la preferencia: ' . $res->status() . ' ' . mb_substr($res->body(), 0, 300));
        }

        return [$res->json('id'), $link];
    }

    public static function obtenerPago(string $paymentId): ?array
    {
        $res = Http::withToken(config('services.mercadopago.access_token'))
            ->timeout(15)
            ->get(self::API . '/v1/payments/' . urlencode($paymentId));

        return $res->successful() ? $res->json() : null;
    }

    /**
     * Consulta el pago en la API (nunca se confía en los parámetros del navegador) y actualiza la venta.
     * Devuelve true si el pago corresponde a la venta.
     */
    public static function sincronizar(Venta $venta, string $paymentId): bool
    {
        $pago = self::obtenerPago($paymentId);

        if (! $pago || (string) ($pago['external_reference'] ?? '') !== (string) $venta->id) {
            return false;
        }

        $status = $pago['status'] ?? null;

        if ($status === 'approved' && abs((float) ($pago['transaction_amount'] ?? 0) - (float) $venta->total) < 0.01) {
            $venta->marcarPagada($paymentId, $status);
        } else {
            $venta->forceFill(['mp_payment_id' => $paymentId, 'mp_status' => $status])->save();
        }

        return true;
    }

    /** Valida la firma x-signature del webhook cuando hay secreto configurado */
    public static function firmaValida(?string $firma, ?string $requestId, ?string $dataId): bool
    {
        $secreto = config('services.mercadopago.webhook_secret');

        if (! $secreto) {
            return true; // sin secreto igual se verifica el pago contra la API
        }

        $partes = collect(explode(',', (string) $firma))->mapWithKeys(function ($p) {
            [$k, $v] = array_pad(explode('=', trim($p), 2), 2, null);
            return [$k => $v];
        });

        if (! $partes->get('ts') || ! $partes->get('v1')) {
            return false;
        }

        $manifiesto = "id:" . strtolower((string) $dataId) . ";request-id:{$requestId};ts:{$partes['ts']};";

        return hash_equals(hash_hmac('sha256', $manifiesto, $secreto), $partes['v1']);
    }
}
