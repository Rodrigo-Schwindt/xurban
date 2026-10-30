@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('novcategories.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">Editar Categoría</h2>
    </div>
    @if($errors->any())
    <div class="alert-error mb-4">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('novcategories.update', $category->id) }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        <div>
            <label for="nv-title" class="f-label">Título <span class="text-red-400">*</span></label>
            <input type="text" id="nv-title" name="title" value="{{ old('title', $category->title) }}" class="f-input" required>
        </div>
        <div>
            <label for="nv-orden" class="f-label">Orden</label>
            <input type="text" id="nv-orden" name="orden" value="{{ old('orden', $category->orden) }}" class="f-input f-input-mono" placeholder="AA">
        </div>
        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('novcategories.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
