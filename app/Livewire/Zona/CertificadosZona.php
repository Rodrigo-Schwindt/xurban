<?php

namespace App\Livewire\Zona;

use App\Models\CertificadoLote;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** "Certificados de calidad": búsqueda del certificado por código de producto + N° de lote */
#[Layout('layouts.zone')]
class CertificadosZona extends Component
{
    public string $codigo = '';
    public string $lote = '';
    public bool $buscado = false;
    public ?int $certificadoId = null;

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    public function buscar(): void
    {
        $this->validate([
            'codigo' => 'required|string|max:60',
            'lote'   => 'required|string|max:100',
        ], [], ['codigo' => 'código de producto', 'lote' => 'N° de lote']);

        $this->certificadoId = CertificadoLote::where('codigo', CertificadoLote::normalizar($this->codigo))
            ->where('lote', CertificadoLote::normalizar($this->lote))
            ->value('id');
        $this->buscado = true;
    }

    public function render()
    {
        return view('livewire.zona.certificados', [
            'certificado' => $this->certificadoId ? CertificadoLote::with('product.images')->find($this->certificadoId) : null,
            'generales'   => Documento::seccion('certificados')->visible()->ordered()->get(),
        ])->title('Certificados de calidad | Zona privada X-Urban');
    }
}
