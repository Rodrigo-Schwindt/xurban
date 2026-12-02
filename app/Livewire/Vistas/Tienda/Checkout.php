<?php

namespace App\Livewire\Vistas\Tienda;

use App\Mail\VentaMail;
use App\Models\CarritoConfig;
use App\Models\Contact;
use App\Models\Venta;
use App\Models\ZonaEnvio;
use App\Support\CarritoTienda;
use App\Support\MercadoPago;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** Checkout de la tienda pública en 4 pasos (frames "Carrito 3–6" del Figma) */
#[Layout('layouts.public')]
class Checkout extends Component
{
    public int $paso = 1;

    // Paso 2: envío
    public string $envio = 'envio';         // retiro | envio
    public string $cpEnvio = '';
    public ?int $zonaId = null;
    public ?string $errorCp = null;

    // Paso 3: pago
    public string $pago = 'mercadopago';

    // Paso 4: facturación
    public string $nombre = '';
    public string $cuit = '';
    public string $email = '';
    public string $celular = '';
    public string $direccion = '';
    public string $localidad = '';
    public string $provincia = '';
    public string $codigoPostal = '';
    public string $mensaje = '';
    public bool $otraDireccion = false;
    public string $entregaDireccion = '';
    public string $entregaLocalidad = '';
    public string $entregaProvincia = '';
    public string $entregaCodigoPostal = '';

    public function mount()
    {
        // Para comprar hay que ingresar como comprador (ícono de usuario)
        $comprador = Auth::guard('comprador')->user();
        if (! $comprador) {
            session()->flash('abrirIngreso', 'Ingresá o creá tu cuenta para continuar con la compra.');
            return $this->redirect(route('home'));
        }

        // Datos de la cuenta y de la última compra
        $this->nombre = $comprador->nombre;
        $this->email = $comprador->email;
        $this->celular = (string) $comprador->celular;
        $this->cuit = (string) $comprador->cuit;
        $this->direccion = (string) $comprador->direccion;
        $this->localidad = (string) $comprador->localidad;
        $this->provincia = (string) $comprador->provincia;
        $this->codigoPostal = (string) $comprador->codigo_postal;
        $this->cpEnvio = (string) $comprador->codigo_postal;

        if (! MercadoPago::configurado()) {
            $this->pago = 'transferencia';
        }
        if (! $this->config()?->tienda_retiro) {
            $this->envio = 'envio';
        }
    }

    private function config(): ?CarritoConfig
    {
        return once(fn () => CarritoConfig::first());
    }

    // ── Paso 1 ──
    public function incrementar(int $productId): void
    {
        CarritoTienda::setCantidad($productId, (CarritoTienda::items()[$productId] ?? 0) + 1);
        $this->dispatch('carrito-tienda-actualizado');
    }

    public function decrementar(int $productId): void
    {
        CarritoTienda::setCantidad($productId, max(1, (CarritoTienda::items()[$productId] ?? 1) - 1));
        $this->dispatch('carrito-tienda-actualizado');
    }

    public function quitar(int $productId): void
    {
        CarritoTienda::quitar($productId);
        $this->dispatch('carrito-tienda-actualizado');
    }

    // ── Paso 2 ──
    public function calcularEnvio(): void
    {
        $this->errorCp = null;
        $this->zonaId = null;

        if (! ZonaEnvio::cpNumerico($this->cpEnvio)) {
            $this->errorCp = 'Ingresá un código postal válido (ej. 1824 o B1824ABC).';
            return;
        }

        $zona = ZonaEnvio::paraCodigoPostal($this->cpEnvio);

        if (! $zona) {
            $this->errorCp = 'Todavía no hacemos envíos a ese código postal. Podés elegir retiro por fábrica o escribirnos.';
            return;
        }

        $this->zonaId = $zona->id;
        if ($this->codigoPostal === '') {
            $this->codigoPostal = strtoupper(trim($this->cpEnvio));
        }
    }

    public function updatedCpEnvio(): void
    {
        $this->zonaId = null;
    }

    private function zona(): ?ZonaEnvio
    {
        return $this->zonaId ? ZonaEnvio::where('activo', true)->find($this->zonaId) : null;
    }

    private function costoEnvio(float $subtotal): float
    {
        if ($this->envio !== 'envio' || ! $this->zona()) {
            return 0.0;
        }

        $gratisDesde = (float) ($this->config()?->tienda_envio_gratis_desde ?? 0);

        return $gratisDesde > 0 && $subtotal >= $gratisDesde ? 0.0 : (float) $this->zona()->costo;
    }

    // ── Navegación ──
    public function siguiente(): void
    {
        if (CarritoTienda::detalle()->isEmpty()) {
            $this->paso = 1;
            return;
        }

        if ($this->paso === 2) {
            if ($this->envio === 'retiro' && ! $this->config()?->tienda_retiro) {
                $this->envio = 'envio';
            }
            if ($this->envio === 'envio' && ! $this->zona()) {
                $this->calcularEnvio();
                if (! $this->zona()) {
                    $this->errorCp ??= 'Calculá el envío con tu código postal para continuar.';
                    return;
                }
            }
        }

        if ($this->paso === 3 && $this->pago === 'mercadopago' && ! MercadoPago::configurado()) {
            $this->pago = 'transferencia';
        }

        $this->paso = min(4, $this->paso + 1);
    }

    public function volver(): void
    {
        $this->paso = max(1, $this->paso - 1);
    }

    public function irA(int $paso): void
    {
        // Solo hacia atrás (los pasos siguientes se validan con "Siguiente")
        if ($paso >= 1 && $paso < $this->paso) {
            $this->paso = $paso;
        }
    }

    // ── Paso 4 ──
    protected function rules(): array
    {
        $req = $this->otraDireccion ? 'required' : 'nullable';

        return [
            'nombre'              => 'required|string|max:255',
            'cuit'                => 'nullable|string|max:20',
            'email'               => 'required|email|max:255',
            'celular'             => 'required|string|max:40',
            'direccion'           => 'required|string|max:255',
            'localidad'           => 'required|string|max:120',
            'provincia'           => 'required|string|max:120',
            'codigoPostal'        => 'required|string|max:12',
            'mensaje'             => 'nullable|string|max:2000',
            'entregaDireccion'    => "{$req}|string|max:255",
            'entregaLocalidad'    => "{$req}|string|max:120",
            'entregaProvincia'    => "{$req}|string|max:120",
            'entregaCodigoPostal' => "{$req}|string|max:12",
            'pago'                => 'required|in:mercadopago,transferencia',
            'envio'               => 'required|in:retiro,envio',
        ];
    }

    protected $validationAttributes = [
        'nombre' => 'nombre o razón social',
        'codigoPostal' => 'código postal',
        'entregaDireccion' => 'dirección de entrega',
        'entregaLocalidad' => 'localidad de entrega',
        'entregaProvincia' => 'provincia de entrega',
        'entregaCodigoPostal' => 'código postal de entrega',
    ];

    public function realizarPedido()
    {
        if (! Auth::guard('comprador')->check()) {
            session()->flash('abrirIngreso', 'Tu sesión se cerró. Ingresá de nuevo para terminar la compra.');
            return $this->redirect(route('home'));
        }

        $this->validate();

        $detalle = CarritoTienda::detalle();
        if ($detalle->isEmpty()) {
            $this->paso = 1;
            return null;
        }

        if ($this->envio === 'envio' && ! $this->zona()) {
            $this->paso = 2;
            $this->errorCp = 'Volvé a calcular el envío con tu código postal.';
            return null;
        }

        if ($this->pago === 'mercadopago' && ! MercadoPago::configurado()) {
            $this->pago = 'transferencia';
        }

        $subtotal = (float) $detalle->sum('subtotal');
        $costoEnvio = $this->costoEnvio($subtotal);
        $zona = $this->zona();

        $venta = DB::transaction(function () use ($detalle, $subtotal, $costoEnvio, $zona) {
            $venta = Venta::create([
                'comprador_id' => Auth::guard('comprador')->id(),
                'nombre' => $this->nombre, 'cuit' => $this->cuit ?: null, 'email' => $this->email,
                'celular' => $this->celular, 'direccion' => $this->direccion, 'localidad' => $this->localidad,
                'provincia' => $this->provincia, 'codigo_postal' => strtoupper($this->codigoPostal),
                'mensaje' => $this->mensaje ?: null,
                'entrega_direccion' => $this->otraDireccion ? $this->entregaDireccion : null,
                'entrega_localidad' => $this->otraDireccion ? $this->entregaLocalidad : null,
                'entrega_provincia' => $this->otraDireccion ? $this->entregaProvincia : null,
                'entrega_codigo_postal' => $this->otraDireccion ? strtoupper($this->entregaCodigoPostal) : null,
                'envio_tipo' => $this->envio,
                'envio_detalle' => $this->envio === 'retiro' ? 'Retiro por fábrica' : trim(($zona?->nombre ?? '') . ' (CP ' . strtoupper($this->cpEnvio) . ')'),
                'envio_costo' => $costoEnvio,
                'forma_pago' => $this->pago,
                'subtotal' => $subtotal,
                'total' => $subtotal + $costoEnvio,
            ]);

            foreach ($detalle as $item) {
                $venta->items()->create([
                    'product_id' => $item['product']->id,
                    'codigo' => $item['product']->codigo,
                    'titulo' => $item['product']->title,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $venta;
        });

        // Se guardan los datos para precargarlos en la próxima compra
        Auth::guard('comprador')->user()?->update([
            'celular' => $this->celular, 'cuit' => $this->cuit ?: null, 'direccion' => $this->direccion,
            'localidad' => $this->localidad, 'provincia' => $this->provincia, 'codigo_postal' => strtoupper($this->codigoPostal),
        ]);

        CarritoTienda::vaciar();
        $this->dispatch('carrito-tienda-actualizado');
        $this->notificar($venta);

        if ($venta->forma_pago === 'mercadopago') {
            try {
                [$preferenciaId, $initPoint] = MercadoPago::crearPreferencia($venta);
                $venta->update(['mp_preference_id' => $preferenciaId]);

                return redirect()->away($initPoint);
            } catch (\Throwable $e) {
                Log::error('Mercado Pago: ' . $e->getMessage(), ['venta_id' => $venta->id]);
                session()->flash('toast', ['message' => 'No pudimos conectar con Mercado Pago. Tu pedido quedó registrado: podés reintentar el pago o pagar por transferencia.', 'type' => 'error']);
            }
        }

        return $this->redirectRoute('tienda.compra', $venta->token);
    }

    private function notificar(Venta $venta): void
    {
        $venta->load('items');
        $envios = [
            [optional(Contact::first())->mail_adm ?: config('mail.from.address'), true],
            [$venta->email, false],
        ];

        foreach ($envios as [$email, $paraAdmin]) {
            if (! $email) {
                continue;
            }
            try {
                Mail::to($email)->send(new VentaMail($venta, $paraAdmin));
            } catch (\Throwable $e) {
                Log::error('Error al enviar mail de venta: ' . $e->getMessage(), ['venta_id' => $venta->id, 'email' => $email]);
            }
        }
    }

    public function render()
    {
        $detalle = CarritoTienda::detalle();
        $subtotal = (float) $detalle->sum('subtotal');
        $costoEnvio = $this->costoEnvio($subtotal);

        return view('livewire.vistas.tienda.checkout', [
            'detalle'     => $detalle,
            'subtotal'    => $subtotal,
            'costoEnvio'  => $costoEnvio,
            'total'       => $subtotal + $costoEnvio,
            'zona'        => $this->zona(),
            'config'      => $this->config(),
            'mpActivo'    => MercadoPago::configurado(),
            'gratisDesde' => (float) ($this->config()?->tienda_envio_gratis_desde ?? 0),
        ])->title('Mi carrito | X-Urban');
    }
}
