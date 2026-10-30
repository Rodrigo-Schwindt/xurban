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

#[Layout('layouts.public')]
class SolicitarCotizacion extends Component
{
    public ?Product $product = null;
    public ?ProductCategory $category = null;

    public string $nombre = '';
    public string $email = '';
    public string $celular = '';
    public string $cantidad = '';
    public string $diametro_mm = '';
    public string $largo_mm = '';
    public string $calidad_material = '';
    public string $terminacion_superficial = '';
    public string $detalle = '';

    protected function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'celular' => 'required|string|max:80',
            'cantidad' => 'required|integer|min:1|max:999999999',
            'diametro_mm' => 'required|numeric|min:0.01|max:9999999.99',
            'largo_mm' => 'required|numeric|min:0.01|max:9999999.99',
            'calidad_material' => 'required|string|max:120',
            'terminacion_superficial' => 'required|string|max:120',
            'detalle' => 'nullable|string|max:2500',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nombre' => 'nombre y apellido',
            'email' => 'email',
            'celular' => 'celular',
            'cantidad' => 'cantidad',
            'diametro_mm' => 'diametro',
            'largo_mm' => 'largo',
            'calidad_material' => 'calidad del material',
            'terminacion_superficial' => 'terminacion superficial',
            'detalle' => 'detalle',
        ];
    }

    public function mount(): void
    {
        $productId = request()->integer('product');
        $categoryId = request()->integer('category');

        if ($productId) {
            $this->product = Product::with(['category.parent.parent.parent.parent', 'characteristics'])->find($productId);
            $this->category = $this->product?->category;
        } elseif ($categoryId) {
            $this->category = ProductCategory::with('parent.parent.parent.parent')->find($categoryId);
        }

        if ($cliente = Auth::guard('cliente')->user()) {
            $this->nombre = (string) $cliente->nombre;
            $this->email = (string) $cliente->email;
            $this->celular = (string) ($cliente->telefono ?? '');
        }

        $this->cantidad = '1';
        $this->prefillFromProduct();
    }

    public function submit(): void
    {
        $data = $this->validate();

        $cliente = Auth::guard('cliente')->user();
        $cotizacion = Cotizacion::create([
            'cliente_id' => $cliente?->id,
            'product_id' => $this->product?->id,
            'product_category_id' => $this->category?->id,
            'producto_titulo' => $this->product?->title,
            'categoria_titulo' => $this->category?->fullPath(),
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'celular' => $data['celular'],
            'cantidad' => (int) $data['cantidad'],
            'diametro_mm' => (float) $data['diametro_mm'],
            'largo_mm' => (float) $data['largo_mm'],
            'calidad_material' => $data['calidad_material'],
            'terminacion_superficial' => $data['terminacion_superficial'],
            'detalle' => $data['detalle'] ?: null,
        ]);

        $this->notifyAdmin($cotizacion);

        $this->reset(['cantidad', 'diametro_mm', 'largo_mm', 'calidad_material', 'terminacion_superficial', 'detalle']);
        $this->cantidad = '1';
        $this->prefillFromProduct();

        $this->dispatch(
            'show-toast',
            message: 'Solicitud de cotizacion enviada correctamente.',
            type: 'success',
            duration: 5000
        );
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
            $cotizacion->update([
                'mail_sent_at' => now(),
                'mail_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error al enviar solicitud de cotizacion: ' . $e->getMessage(), [
                'cotizacion_id' => $cotizacion->id,
                'email' => $to,
            ]);

            $cotizacion->update(['mail_error' => $e->getMessage()]);
        }
    }

    private function prefillFromProduct(): void
    {
        if (! $this->product) {
            return;
        }

        $material = $this->product->characteristics->firstWhere('nombre', 'Material')?->valor;
        if ($material && $this->calidad_material === '') {
            $this->calidad_material = (string) $material;
        }

        $categoryPath = strtoupper((string) $this->category?->fullPath());
        if ($this->terminacion_superficial === '') {
            if (str_contains($categoryPath, 'ZINC')) {
                $this->terminacion_superficial = 'Zincada';
            } elseif (str_contains($categoryPath, 'NATURAL')) {
                $this->terminacion_superficial = 'Natural';
            }
        }
    }

    public function render()
    {
        return view('livewire.vistas.cotizaciones.solicitar-cotizacion');
    }
}
