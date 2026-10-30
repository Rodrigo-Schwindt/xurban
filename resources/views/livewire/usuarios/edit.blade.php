@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('usuarios.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">Editar Usuario</h2>
    </div>

    @if($errors->any())
    <div class="alert-error mb-4">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('usuarios.update', $user->id) }}" method="POST" class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label for="u-name" class="f-label">Nombre <span class="text-red-400">*</span></label>
            <input id="u-name" type="text" name="name" value="{{ old('name', $user->name) }}" class="f-input" required>
            @error('name')<p class="f-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="u-email" class="f-label">Email <span class="text-red-400">*</span></label>
            <input id="u-email" type="email" name="email" value="{{ old('email', $user->email) }}" class="f-input" required>
            @error('email')<p class="f-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="u-role" class="f-label">Rol <span class="text-red-400">*</span></label>
            <select id="u-role" name="role" class="f-select">
                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                <option value="user" @selected($user->role === 'user')>Usuario</option>
            </select>
            @error('role')<p class="f-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="passwordInput" class="f-label">Contraseña <span class="f-hint">(dejar vacío para mantener)</span></label>
            <div class="relative">
                <input type="password" name="password" id="passwordInput" placeholder="Nueva contraseña (opcional)" class="f-input pr-10">
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg id="eyeIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.522 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password')<p class="f-error">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.426-4.568M9.88 9.88a3 3 0 104.24 4.24M6.1 6.1l11.8 11.8"/>`;
    } else {
        input.type = 'password';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.522 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>`;
    }
});
</script>
@endsection
