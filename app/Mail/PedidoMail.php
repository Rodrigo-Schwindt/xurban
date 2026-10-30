<?php

namespace App\Mail;

use App\Models\Pedido;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/**
 * Mail de pedido nuevo. Se manda dos veces al confirmar el carrito:
 * al admin (con datos de contacto del cliente y el archivo adjunto) y al cliente (confirmación).
 */
class PedidoMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Pedido $pedido, public bool $paraAdmin = false)
    {
        $this->pedido->loadMissing(['cliente', 'items.producto']);
    }

    public function envelope(): Envelope
    {
        $numero = $this->pedido->numero_pedido;

        return new Envelope(
            subject: $this->paraAdmin
                ? "Nuevo pedido {$numero} - " . ($this->pedido->cliente?->nombre ?? 'Cliente')
                : "Recibimos tu pedido {$numero}",
            replyTo: $this->paraAdmin && $this->pedido->cliente?->email
                ? [$this->pedido->cliente->email]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.pedido');
    }

    public function attachments(): array
    {
        $path = $this->pedido->archivo_path;

        if (! $this->paraAdmin || ! $path || ! Storage::disk('public')->exists($path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('public', $path)
                ->as($this->pedido->archivo_nombre ?: basename($path)),
        ];
    }
}
