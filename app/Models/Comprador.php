<?php

namespace App\Models;

use App\Notifications\RestablecerContrasenaComprador;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** Comprador de la tienda online (público). Guard "comprador". Los distribuidores son App\Models\Cliente. */
class Comprador extends Authenticatable
{
    use Notifiable;

    protected $table = 'compradores';

    protected $fillable = [
        'nombre', 'email', 'celular', 'password',
        'cuit', 'direccion', 'localidad', 'provincia', 'codigo_postal', 'carrito',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'carrito'  => 'array',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function primerNombre(): string
    {
        return (string) \Illuminate\Support\Str::of($this->nombre)->words(1, '');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RestablecerContrasenaComprador($token));
    }
}
