<?php

namespace App\Livewire\Auth;

use App\Mail\NuevoRegistroMail;
use App\Models\Cliente;
use App\Models\Contact;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class LoginModal extends Component
{
    public bool $open = false;
    public string $username = '';
    public string $password = '';
    public bool $remember = false;
    public string $error = '';
    public string $variant = 'solid';

    // 'login' | 'register' | 'registered'
    public string $mode = 'login';

    public string $reg_nombre = '';
    public string $reg_usuario = '';
    public string $reg_email = '';
    public string $reg_cuit = '';
    public string $reg_telefono = '';
    public string $reg_domicilio = '';
    public string $reg_localidad = '';
    public string $reg_provincia = '';
    public string $reg_password = '';
    public string $reg_password_confirmation = '';

    protected $listeners = ['open-login-modal' => 'openModal', 'open-login' => 'openModal'];

    public function mount(string $variant = 'solid')
    {
        $this->variant = $variant;

        if (session('openLoginModal')) {
            $this->open = true;
        }
    }

    public function openModal(): void
    {
        $this->resetForms();
        $this->open = true;
    }

    public function closeModal(): void
    {
        $this->open = false;
        $this->resetForms();
    }

    public function showRegister(): void
    {
        $this->resetForms();
        $this->mode = 'register';
    }

    public function showLogin(): void
    {
        $this->resetForms();
        $this->mode = 'login';
    }

    private function resetForms(): void
    {
        $this->reset([
            'username', 'password', 'error', 'mode',
            'reg_nombre', 'reg_usuario', 'reg_email', 'reg_cuit', 'reg_telefono',
            'reg_domicilio', 'reg_localidad', 'reg_provincia',
            'reg_password', 'reg_password_confirmation',
        ]);
        $this->resetValidation();
    }

    public function register(): void
    {
        $data = $this->validate([
            'reg_nombre'    => 'required|string|max:255',
            'reg_usuario'   => 'required|string|max:255|unique:clientes,usuario',
            'reg_email'     => 'required|email|max:255|unique:clientes,email',
            'reg_cuit'      => 'nullable|string|max:20',
            'reg_telefono'  => 'nullable|string|max:50',
            'reg_domicilio' => 'nullable|string|max:255',
            'reg_localidad' => 'nullable|string|max:255',
            'reg_provincia' => 'nullable|string|max:255',
            'reg_password'  => 'required|string|min:6|confirmed',
        ], [
            'reg_usuario.unique'     => 'Ese usuario ya está en uso.',
            'reg_email.unique'       => 'Ya existe una cuenta con ese email.',
            'reg_password.confirmed' => 'Las contraseñas no coinciden.',
        ], [
            'reg_nombre'    => 'nombre',
            'reg_usuario'   => 'usuario',
            'reg_email'     => 'email',
            'reg_cuit'      => 'CUIT',
            'reg_telefono'  => 'teléfono',
            'reg_domicilio' => 'domicilio',
            'reg_localidad' => 'localidad',
            'reg_provincia' => 'provincia',
            'reg_password'  => 'contraseña',
        ]);

        $cliente = Cliente::create([
            'nombre'    => $data['reg_nombre'],
            'usuario'   => $data['reg_usuario'],
            'email'     => $data['reg_email'],
            'cuit'      => $data['reg_cuit'] ?: null,
            'telefono'  => $data['reg_telefono'] ?: null,
            'domicilio' => $data['reg_domicilio'] ?: null,
            'localidad' => $data['reg_localidad'] ?: null,
            'provincia' => $data['reg_provincia'] ?: null,
            'password'  => Hash::make($data['reg_password']),
            'activo'    => false,
        ]);

        $this->notifyNuevoRegistro($cliente);

        $this->resetForms();
        $this->mode = 'registered';
    }

    private function notifyNuevoRegistro(Cliente $cliente): void
    {
        $destino = optional(Contact::first())->mail_adm ?: config('mail.from.address');

        if (! $destino) {
            return;
        }

        try {
            Mail::to($destino)->send(new NuevoRegistroMail([
                'nombre'         => $cliente->nombre,
                'email'          => $cliente->email,
                'usuario'        => $cliente->usuario,
                'cuit'           => $cliente->cuit,
                'telefono'       => $cliente->telefono,
                'domicilio'      => $cliente->domicilio,
                'localidad'      => $cliente->localidad,
                'provincia'      => $cliente->provincia,
                'fecha_registro' => $cliente->created_at->format('d/m/Y H:i'),
            ]));
        } catch (\Throwable $e) {
            Log::error('Error al enviar email de nuevo registro: ' . $e->getMessage(), [
                'cliente_id' => $cliente->id,
            ]);
        }
    }

    public function login()
    {
        $this->error = '';

        if (empty($this->username) || empty($this->password)) {
            $this->error = 'Completá usuario y contraseña.';
            return;
        }

        // Límite de intentos por usuario + IP (en fatan no había ninguno)
        $clave = 'login-cliente:' . mb_strtolower(trim($this->username)) . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $this->error = 'Demasiados intentos. Probá de nuevo en ' . RateLimiter::availableIn($clave) . ' segundos.';
            return;
        }

        // Se acepta email o nombre de usuario
        foreach (['email', 'usuario'] as $campo) {
            if (Auth::guard('cliente')->attempt([
                $campo     => $this->username,
                'password' => $this->password,
                'activo'   => true,
            ], $this->remember)) {
                RateLimiter::clear($clave);
                session()->regenerate();

                return redirect()->route('cliente.productos');
            }
        }

        RateLimiter::hit($clave, 60);
        $this->error = 'Las credenciales no coinciden o el usuario está deshabilitado.';
        $this->password = '';
    }

    public function render()
    {
        return view('livewire.auth.login-modal');
    }
}
