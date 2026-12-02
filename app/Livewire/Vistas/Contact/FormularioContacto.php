<?php

namespace App\Livewire\Vistas\Contact;

use App\Models\Contact;
use App\Models\ContactoMensaje;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

/**
 * Formulario "Nombre / Email / Teléfono / Empresa / Mensaje" del Figma.
 * Se usa en Contacto y en el detalle de cada línea de vida ($origen indica de dónde vino).
 */
class FormularioContacto extends Component
{
    public string $origen = 'Contacto';

    public $name = '';
    public $email = '';
    public $phone = '';
    public $company = '';
    public $message = '';

    protected function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:50',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string|min:5|max:5000',
        ];
    }

    protected $validationAttributes = [
        'name' => 'nombre y apellido',
        'phone' => 'teléfono',
        'company' => 'empresa',
        'message' => 'mensaje',
    ];

    /** Cantidad de envíos exitosos (muestra la confirmación junto al botón) */
    public int $enviados = 0;

    public function submit(): void
    {
        $data = $this->validate();

        $mensaje = ContactoMensaje::create($data + [
            'origen' => $this->origen,
            'estado' => ContactoMensaje::ESTADO_PENDIENTE,
        ]);

        // El mensaje ya quedó guardado en el admin: si el mail falla se registra, pero no se le muestra error al visitante
        try {
            $destino = Contact::first()?->mail_adm;
            if ($destino) {
                Mail::raw(
                    "Nuevo mensaje desde el sitio web ({$this->origen}):\n\n"
                    . "Nombre: {$data['name']}\n"
                    . 'Empresa: ' . ($data['company'] ?: '-') . "\n"
                    . "Email: {$data['email']}\n"
                    . "Teléfono: {$data['phone']}\n\n"
                    . "Mensaje:\n{$data['message']}",
                    fn ($m) => $m->to($destino)->replyTo($data['email'], $data['name'])->subject("Consulta web: {$this->origen}")
                );
                $mensaje->update(['mail_sent_at' => now()]);
            }
        } catch (\Throwable $e) {
            Log::error('Error al enviar mensaje de contacto: ' . $e->getMessage(), ['mensaje_id' => $mensaje->id]);
            $mensaje->update(['mail_error' => $e->getMessage()]);
        }

        $this->reset(['name', 'email', 'phone', 'company', 'message']);
        $this->resetValidation();
        $this->enviados++;
        $this->dispatch('show-toast', ['message' => '¡Gracias! Recibimos tu consulta y te responderemos a la brevedad.', 'type' => 'success']);
    }

    public function render()
    {
        return view('livewire.vistas.contact.formulario-contacto');
    }
}
