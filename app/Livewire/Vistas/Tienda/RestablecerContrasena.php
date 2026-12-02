<?php

namespace App\Livewire\Vistas\Tienda;

use App\Models\Comprador;
use App\Support\CarritoTienda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Página del link "Restablecer contraseña" que recibe el comprador por mail */
#[Layout('layouts.public')]
class RestablecerContrasena extends Component
{
    #[Locked]
    public string $token = '';

    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
    }

    public function guardar()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min'       => 'La contraseña tiene que tener al menos 8 caracteres.',
        ], ['email' => 'email', 'password' => 'contraseña']);

        $estado = Password::broker('compradores')->reset(
            ['email' => $this->email, 'password' => $this->password, 'password_confirmation' => $this->password_confirmation, 'token' => $this->token],
            function (Comprador $comprador, string $password) {
                $comprador->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                Auth::guard('comprador')->login($comprador);
            }
        );

        if ($estado !== Password::PASSWORD_RESET) {
            $this->addError('email', 'El link venció o ya se usó. Pedí uno nuevo desde "¿Olvidaste tu contraseña?".');
            return null;
        }

        session()->regenerate();
        CarritoTienda::fusionarSesionEnCuenta();
        session()->flash('toast', ['message' => 'Listo, tu contraseña quedó actualizada.', 'type' => 'success']);

        return $this->redirect(route('home'));
    }

    public function render()
    {
        return view('livewire.vistas.tienda.restablecer-contrasena')->title('Restablecer contraseña | X-Urban');
    }
}
