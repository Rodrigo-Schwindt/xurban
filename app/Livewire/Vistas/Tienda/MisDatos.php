<?php

namespace App\Livewire\Vistas\Tienda;

use App\Models\Comprador;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "Mis datos" del comprador de la tienda: datos personales, de facturación y envío
 * (los mismos que pide el checkout, que se precargan desde acá) y cambio de contraseña.
 */
#[Layout('layouts.public')]
class MisDatos extends Component
{
    public string $nombre = '';
    public string $email = '';
    public string $celular = '';
    public string $cuit = '';
    public string $direccion = '';
    public string $localidad = '';
    public string $provincia = '';
    public string $codigoPostal = '';

    public string $passwordActual = '';
    public string $password = '';
    public string $password_confirmation = '';

    /** Contadores de guardados exitosos (muestran la confirmación junto a cada botón) */
    public int $datosGuardados = 0;
    public int $passwordGuardada = 0;

    public function mount()
    {
        $comprador = $this->comprador();
        if (! $comprador) {
            session()->flash('abrirIngreso', 'Ingresá a tu cuenta para ver tus datos.');
            return $this->redirect(route('home'));
        }

        $this->cargar($comprador);
    }

    private function comprador(): ?Comprador
    {
        return Auth::guard('comprador')->user();
    }

    private function cargar(Comprador $c): void
    {
        $this->nombre = $c->nombre;
        $this->email = $c->email;
        $this->celular = (string) $c->celular;
        $this->cuit = (string) $c->cuit;
        $this->direccion = (string) $c->direccion;
        $this->localidad = (string) $c->localidad;
        $this->provincia = (string) $c->provincia;
        $this->codigoPostal = (string) $c->codigo_postal;
    }

    public function guardarDatos(): void
    {
        $comprador = $this->comprador();
        if (! $comprador) {
            $this->redirect(route('home'));
            return;
        }

        $data = $this->validate([
            'nombre'       => 'required|string|max:255',
            'email'        => ['required', 'email', 'max:255', Rule::unique('compradores', 'email')->ignore($comprador->id)],
            'celular'      => 'required|string|max:50',
            'cuit'         => 'nullable|string|max:20',
            'direccion'    => 'nullable|string|max:255',
            'localidad'    => 'nullable|string|max:120',
            'provincia'    => 'nullable|string|max:120',
            'codigoPostal' => 'nullable|string|max:12',
        ], [
            'email.unique' => 'Ya existe otra cuenta con ese email.',
        ], [
            'nombre' => 'nombre y apellido', 'celular' => 'celular', 'cuit' => 'CUIT / CUIL', 'direccion' => 'dirección',
            'localidad' => 'localidad', 'provincia' => 'provincia', 'codigoPostal' => 'código postal',
        ]);

        $comprador->update([
            'nombre'        => trim($data['nombre']),
            'email'         => mb_strtolower(trim($data['email'])),
            'celular'       => trim($data['celular']),
            'cuit'          => $data['cuit'] ?: null,
            'direccion'     => $data['direccion'] ?: null,
            'localidad'     => $data['localidad'] ?: null,
            'provincia'     => $data['provincia'] ?: null,
            'codigo_postal' => $data['codigoPostal'] ? strtoupper($data['codigoPostal']) : null,
        ]);

        $this->cargar($comprador->fresh());
        $this->datosGuardados++;
        $this->dispatch('show-toast', ['message' => 'Tus datos quedaron guardados.', 'type' => 'success']);
    }

    public function cambiarPassword(): void
    {
        $comprador = $this->comprador();
        if (! $comprador) {
            $this->redirect(route('home'));
            return;
        }

        $this->validate([
            'passwordActual' => 'required|string',
            'password'       => 'required|string|min:8|confirmed|different:passwordActual',
        ], [
            'password.confirmed' => 'Las contraseñas nuevas no coinciden.',
            'password.min'       => 'La contraseña tiene que tener al menos 8 caracteres.',
            'password.different' => 'La contraseña nueva tiene que ser distinta de la actual.',
        ], ['passwordActual' => 'contraseña actual', 'password' => 'contraseña nueva']);

        if (! Hash::check($this->passwordActual, $comprador->password)) {
            $this->addError('passwordActual', 'La contraseña actual no es correcta.');
            return;
        }

        $comprador->forceFill(['password' => $this->password, 'remember_token' => Str::random(60)])->save();

        // El remember_token nuevo anula el "Recordarme" de otros dispositivos; esta sesión sigue abierta
        Auth::guard('comprador')->login($comprador);
        session()->regenerate();

        $this->reset(['passwordActual', 'password', 'password_confirmation']);
        $this->resetValidation();
        $this->passwordGuardada++;
        $this->dispatch('show-toast', ['message' => 'Tu contraseña quedó actualizada.', 'type' => 'success']);
    }

    public function render()
    {
        return view('livewire.vistas.tienda.mis-datos')->title('Mis datos | X-Urban');
    }
}
