<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Aviso de compra de la tienda: al admin (paraAdmin) o confirmación al comprador */
class VentaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Venta $venta, public bool $paraAdmin = false)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->paraAdmin
                ? "Nueva compra en la tienda {$this->venta->numero} - {$this->venta->nombre}"
                : "Recibimos tu pedido {$this->venta->numero} - X-Urban",
            replyTo: $this->paraAdmin ? [$this->venta->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.venta');
    }
}
