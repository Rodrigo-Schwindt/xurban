<?php

namespace App\Livewire\Auth;

use App\Models\Comprador;
use App\Support\CarritoTienda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Ingreso de compradores de la tienda online (ícono de usuario del header).
 * No es el ingreso de distribuidores: ese es "Distribuidores" (LoginModal, guard "cliente").
 * Modos: login | registro | olvide | enviado
 */
class IngresoComprador extends Component
{
    public bool $open = false;
    public string $modo = 'login';
    public string $aviso = '';   // texto arriba del formulario (ej. "Ingresá para agregar productos al carrito")
    public string $error = '';

    public string $email = '';
    public string $password = '';
    public bool $recordar = true;

    public string $nombre = '';
    public string $celular = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        // Redirigido desde el checkout sin sesión: se abre el ingreso con el aviso
        if ($aviso = session('abrirIngreso')) {
            $this->aviso = $aviso;
            $this->open = true;
        }
    }

    #[On('open-ingreso')]
    public function abrir(string $aviso = ''): void
    {
        $this->limpiar();
        $this->aviso = $aviso;
        $this->open = true;
    }

    public function cerrar(): void
    {
        $this->open = false;
        $this->limpiar();
        session()->forget('carrito_pendiente');
    }

    public function ir(string $modo): void
    {
        $aviso = $this->aviso;
        $email = $this->email;
        $this->limpiar();
        $this->aviso = $aviso;
        $this->email = $email;
        $this->modo = in_array($modo, ['login', 'registro', 'olvide'], true) ? $modo : 'login';
    }

    private function limpiar(): void
    {
        $this->reset(['modo', 'aviso', 'error', 'email', 'password', 'nombre', 'celular', 'password_confirmation']);
        $this->resetValidation();
    }

    public function ingresar()
    {
        $this->error = '';
        $this->validate(['email' => 'required|email', 'password' => 'required'], [], ['email' => 'email', 'password' => 'contraseña']);

        $clave = 'ingreso-comprador:' . mb_strtolower(trim($this->email)) . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $this->error = 'Demasiados intentos. Probá de nuevo en ' . RateLimiter::availableIn($clave) . ' segundos.';
            return null;
        }

        if (! Auth::guard('comprador')->attempt(['email' => trim($this->email), 'password' => $this->password], $this->recordar)) {
            RateLimiter::hit($clave, 60);
            $this->error = 'El email o la contraseña no son correctos.';
            $this->password = '';
            return null;
        }

        RateLimiter::clear($clave);

        return $this->despuesDeIngresar('¡Hola, ' . Auth::guard('comprador')->user()->primerNombre() . '!');
    }

    public function registrar()
    {
        $data = $this->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:compradores,email',
            'celular'  => 'required|string|max:50',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique'       => 'Ya existe una cuenta con ese email. Probá ingresar.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min'       => 'La contraseña tiene que tener al menos 8 caracteres.',
        ], [
            'nombre' => 'nombre y apellido', 'email' => 'email', 'celular' => 'celular', 'password' => 'contraseña',
        ]);

        $comprador = Comprador::create([
            'nombre'   => trim($data['nombre']),
            'email'    => mb_strtolower(trim($data['email'])),
            'celular'  => trim($data['celular']),
            'password' => $data['password'],
        ]);

        Auth::guard('comprador')->login($comprador, true);

        return $this->despuesDeIngresar('¡Bienvenido/a, ' . $comprador->primerNombre() . '! Tu cuenta quedó creada.');
    }

    public function enviarRecupero(): void
    {
        $this->validate(['email' => 'required|email'], [], ['email' => 'email']);

        // Mismo mensaje exista o no la cuenta (no se revela qué emails están registrados)
        $estado = Password::broker('compradores')->sendResetLink(['email' => trim($this->email)]);

        if ($estado === Password::RESET_THROTTLED) {
            $this->addError('email', 'Ya te enviamos un link hace instantes. Revisá tu correo o esperá un minuto.');
            return;
        }

        $this->modo = 'enviado';
    }

    /** Sesión nueva, carrito de la sesión a la cuenta, producto pendiente al carrito y recarga de la página */
    private function despuesDeIngresar(string $saludo)
    {
        $pendiente = session()->pull('carrito_pendiente');
        session()->regenerate();

        CarritoTienda::fusionarSesionEnCuenta();

        if ($pendiente && ! empty($pendiente['product_id'])) {
            CarritoTienda::agregar((int) $pendiente['product_id'], (int) ($pendiente['cantidad'] ?? 1));
            session()->flash('abrir_carrito', true);
        }

        session()->flash('toast', ['message' => $saludo, 'type' => 'success']);

        // Se recarga la página actual para que el header muestre la cuenta
        $volver = request()->header('Referer');
        $volver = $volver && str_starts_with($volver, url('/')) ? $volver : route('home');

        return $this->redirect($volver, navigate: false);
    }

    public function render()
    {
        return view('livewire.auth.ingreso-comprador');
    }
}
