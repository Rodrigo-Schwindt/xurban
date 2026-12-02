<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Mail con el link para elegir una contraseña nueva (compradores de la tienda) */
class RestablecerContrasenaComprador extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = route('comprador.password.reset', ['token' => $this->token, 'email' => $notifiable->getEmailForPasswordReset()]);

        return (new MailMessage)
            ->subject('Restablecer tu contraseña - X-Urban')
            ->greeting('Hola ' . $notifiable->primerNombre() . ',')
            ->line('Recibimos un pedido para restablecer la contraseña de tu cuenta.')
            ->action('Elegir una contraseña nueva', $url)
            ->line('El link vence en ' . config('auth.passwords.compradores.expire') . ' minutos.')
            ->line('Si no lo pediste vos, ignorá este mail: tu contraseña no cambia.')
            ->salutation('X-Urban');
    }
}
