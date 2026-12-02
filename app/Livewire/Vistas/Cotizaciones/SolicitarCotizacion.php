<?php

namespace App\Livewire\Vistas\Cotizaciones;

use App\Mail\CotizacionSolicitadaMail;
use App\Models\Contact;
use App\Models\Cotizacion;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** Botón "Consultar" de los productos que no se venden online */
#[Layout('layouts.public')]
class SolicitarCotizacion extends Component
{
    public ?Product $product = null;
    public ?ProductCategory $category = null;

    public string $nombre = '';
    public string $email = '';
    public string $celular = '';
    public string $empresa = '';
    public string $cantidad = '1';
    public string $detalle = '';

    protected function rules(): array
    {
        return [
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'celular'  => 'required|string|max:80',
            'empresa'  => 'nullable|string|max:255',
            'cantidad' => 'required|integer|min:1|max:999999999',
            'detalle'  => 'required|string|min:5|max:2500',
        ];
    }

    protected $validationAttributes = [
        'nombre'  => 'nombre y apellido',
        'celular' => 'teléfono',
        'detalle' => 'consulta',
    ];

    public function mount(): void
    {
        $productId = request()->integer('product');
        $categoryId = request()->integer('category');

        if ($productId) {
            $this->product = Product::visible()->with(['category.parent.parent.parent.parent', 'images'])->find($productId);
            $this->category = $this->product?->category;
        } elseif ($categoryId) {
            $this->category = ProductCategory::visible()->with('parent.parent.parent.parent')->find($categoryId);
        }

        if ($cliente = Auth::guard('cliente')->user()) {
            $this->nombre = (string) $cliente->nombre;
            $this->email = (string) $cliente->email;
            $this->celular = (string) ($cliente->telefono ?? '');
        }
    }

    /** Cantidad de envíos exitosos (muestra la confirmación junto al botón) */
    public int $enviados = 0;

    public function submit(): void
    {
        $data = $this->validate();

        $cotizacion = Cotizacion::create([
            'cliente_id'          => Auth::guard('cliente')->id(),
            'product_id'          => $this->product?->id,
            'product_category_id' => $this->category?->id,
            'producto_titulo'     => $this->product ? trim(($this->product->codigo ? $this->product->codigo . ' - ' : '') . $this->product->title) : null,
            'categoria_titulo'    => $this->category?->fullPath(),
            'nombre'              => $data['nombre'],
            'email'               => $data['email'],
            'celular'             => $data['celular'],
            'empresa'             => $data['empresa'] ?: null,
            'cantidad'            => (int) $data['cantidad'],
            'detalle'             => $data['detalle'],
        ]);

        $this->notifyAdmin($cotizacion);

        $this->reset(['detalle']);
        $this->cantidad = '1';
        $this->resetValidation();
        $this->enviados++;

        $this->dispatch('show-toast', message: '¡Gracias! Recibimos tu consulta y te responderemos a la brevedad.', type: 'success', duration: 5000);
    }

    private function notifyAdmin(Cotizacion $cotizacion): void
    {
        $to = Contact::first()?->mail_adm ?: config('mail.from.address');

        if (! $to) {
            $cotizacion->update(['mail_error' => 'No hay email administrativo configurado.']);
            return;
        }

        try {
            Mail::to($to)->send(new CotizacionSolicitadaMail($cotizacion->fresh(['product', 'category'])));
            $cotizacion->update(['mail_sent_at' => now(), 'mail_error' => null]);
        } catch (\Throwable $e) {
            Log::error('Error al enviar solicitud de cotizacion: ' . $e->getMessage(), ['cotizacion_id' => $cotizacion->id, 'email' => $to]);
            $cotizacion->update(['mail_error' => $e->getMessage()]);
        }
    }

    public function render()
    {
        return view('livewire.vistas.cotizaciones.solicitar-cotizacion')
            ->title(($this->product ? 'Consultar ' . $this->product->title : 'Solicitar cotización') . ' | X-Urban');
    }
}
