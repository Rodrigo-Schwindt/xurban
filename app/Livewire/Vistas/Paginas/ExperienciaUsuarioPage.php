<?php

namespace App\Livewire\Vistas\Paginas;

use App\Models\Contact;
use App\Models\Pagina;
use App\Models\SolicitudCertificado;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** "Experiencia de usuario": el cliente final pide el certificado de su producto por N° de lote */
#[Layout('layouts.public')]
class ExperienciaUsuarioPage extends Component
{
    public $nombre = '';
    public $email = '';
    public $lote = '';
    public $remito = '';

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'email'  => 'required|email|max:255',
        'lote'   => 'required|string|max:100',
        'remito' => 'nullable|string|max:100',
    ];

    protected $validationAttributes = [
        'nombre' => 'nombre y apellido',
        'email'  => 'correo electrónico',
        'lote'   => 'N° de lote',
    ];

    /** Cantidad de envíos exitosos (muestra la confirmación junto al botón) */
    public int $enviados = 0;

    public function enviar(): void
    {
        $data = $this->validate();
        $solicitud = SolicitudCertificado::create($data);

        try {
            $destino = Contact::first()?->mail_adm;
            if ($destino) {
                Mail::raw(
                    "Nueva solicitud de certificado desde el sitio web:\n\n"
                    . "Nombre: {$data['nombre']}\n"
                    . "Email: {$data['email']}\n"
                    . "N° de lote: {$data['lote']}\n"
                    . 'Remito: ' . ($data['remito'] ?: '-') . "\n",
                    fn ($m) => $m->to($destino)->replyTo($data['email'], $data['nombre'])->subject("Solicitud de certificado - Lote {$data['lote']}")
                );
                $solicitud->update(['mail_sent_at' => now()]);
            }
        } catch (\Throwable $e) {
            Log::error('Error al enviar solicitud de certificado: ' . $e->getMessage(), ['solicitud_id' => $solicitud->id]);
            $solicitud->update(['mail_error' => $e->getMessage()]);
        }

        $this->reset(['nombre', 'email', 'lote', 'remito']);
        $this->resetValidation();
        $this->enviados++;
        $this->dispatch('show-toast', ['message' => 'Recibimos tu solicitud. Te enviaremos el certificado por email.', 'type' => 'success']);
    }

    public function render()
    {
        return view('livewire.vistas.paginas.experiencia-usuario', [
            'pagina' => Pagina::slug('experiencia-de-usuario'),
        ])->title('Experiencia de usuario | X-Urban');
    }
}
