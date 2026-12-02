<?php

namespace App\Livewire\Zona;

use App\Models\Cliente;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "Mis datos" del distribuidor (zona privada). Mismo diseño que "Mis datos" del comprador de la tienda,
 * con los datos que importan para facturar a una empresa (CUIT, condición frente al IVA, persona de contacto).
 */
#[Layout('layouts.zone')]
class MisDatos extends Component
{
    public string $usuario = '';
    public string $nombre = '';
    public string $email = '';
    public string $telefono = '';
    public string $contactoNombre = '';
    public string $cuit = '';
    public string $condicionIva = '';
    public string $domicilio = '';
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
        $cliente = $this->cliente();
        if (! $cliente) {
            return redirect()->route('home');
        }

        $this->cargar($cliente);
    }

    private function cliente(): ?Cliente
    {
        return Auth::guard('cliente')->user();
    }

    private function cargar(Cliente $c): void
    {
        $this->usuario = (string) $c->usuario;
        $this->nombre = (string) $c->nombre;
        $this->email = (string) $c->email;
        $this->telefono = (string) $c->telefono;
        $this->contactoNombre = (string) $c->contacto_nombre;
        $this->cuit = (string) ($c->cuit ?: $c->cuil);
        $this->condicionIva = (string) $c->condicion_iva;
        $this->domicilio = (string) $c->domicilio;
        $this->localidad = (string) $c->localidad;
        $this->provincia = (string) $c->provincia;
        $this->codigoPostal = (string) $c->codigo_postal;
    }

    public function guardarDatos(): void
    {
        $cliente = $this->cliente();
        if (! $cliente) {
            $this->redirect(route('home'));
            return;
        }

        $data = $this->validate([
            'nombre'         => 'required|string|max:255',
            'email'          => ['required', 'email', 'max:255', Rule::unique('clientes', 'email')->ignore($cliente->id)],
            'telefono'       => 'required|string|max:50',
            'contactoNombre' => 'nullable|string|max:255',
            'cuit'           => 'nullable|string|max:20',
            'condicionIva'   => ['nullable', Rule::in(Cliente::CONDICIONES_IVA)],
            'domicilio'      => 'nullable|string|max:255',
            'localidad'      => 'nullable|string|max:120',
            'provincia'      => 'nullable|string|max:120',
            'codigoPostal'   => 'nullable|string|max:12',
        ], [
            'email.unique' => 'Ya existe otra cuenta con ese email.',
        ], [
            'nombre' => 'razón social', 'telefono' => 'teléfono', 'contactoNombre' => 'persona de contacto', 'cuit' => 'CUIT',
            'condicionIva' => 'condición frente al IVA', 'domicilio' => 'domicilio', 'codigoPostal' => 'código postal',
        ]);

        $cliente->update([
            'nombre'          => trim($data['nombre']),
            'email'           => mb_strtolower(trim($data['email'])),
            'telefono'        => trim($data['telefono']),
            'contacto_nombre' => $data['contactoNombre'] ?: null,
            'cuit'            => $data['cuit'] ?: null,
            'condicion_iva'   => $data['condicionIva'] ?: null,
            'domicilio'       => $data['domicilio'] ?: null,
            'localidad'       => $data['localidad'] ?: null,
            'provincia'       => $data['provincia'] ?: null,
            'codigo_postal'   => $data['codigoPostal'] ? strtoupper($data['codigoPostal']) : null,
        ]);

        $this->cargar($cliente->fresh());
        $this->datosGuardados++;
        $this->dispatch('show-toast', ['message' => 'Tus datos quedaron guardados.', 'type' => 'success']);
    }

    public function cambiarPassword(): void
    {
        $cliente = $this->cliente();
        if (! $cliente) {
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

        if (! Hash::check($this->passwordActual, $cliente->password)) {
            $this->addError('passwordActual', 'La contraseña actual no es correcta.');
            return;
        }

        $cliente->forceFill(['password' => Hash::make($this->password), 'remember_token' => Str::random(60)])->save();

        // El remember_token nuevo anula el "Recordarme" de otros dispositivos; esta sesión sigue abierta
        Auth::guard('cliente')->login($cliente);
        session()->regenerate();

        $this->reset(['passwordActual', 'password', 'password_confirmation']);
        $this->resetValidation();
        $this->passwordGuardada++;
        $this->dispatch('show-toast', ['message' => 'Tu contraseña quedó actualizada.', 'type' => 'success']);
    }

    public function render()
    {
        return view('livewire.zona.mis-datos', ['condiciones' => Cliente::CONDICIONES_IVA])->title('Mis datos | Zona privada X-Urban');
    }
}
