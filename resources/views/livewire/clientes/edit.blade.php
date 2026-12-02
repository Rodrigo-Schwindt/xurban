@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn ">
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-[20px] font-bold text-slate-800">Editar cliente — {{ $cliente->nombre }}</h2>
            <a href="{{ route('clientes.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Volver</a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-md mb-6 text-sm">{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md mb-6 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="space-y-5">

            @csrf

            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nombre completo *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $cliente->email) }}" required
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Usuario *</label>
                    <input type="text" name="usuario" value="{{ old('usuario', $cliente->usuario) }}" required
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nueva contraseña (dejar vacío para no cambiar)</label>
                    <input type="password" name="password"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Descuentos generales — en cascada (%)</label>
                    <div class="grid grid-cols-3 gap-3">
                        <input type="number" name="descuento1" value="{{ old('descuento1', $cliente->descuento1) }}" min="0" max="100" step="0.01" placeholder="Desc 1"
                            class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                        <input type="number" name="descuento2" value="{{ old('descuento2', $cliente->descuento2) }}" min="0" max="100" step="0.01" placeholder="Desc 2"
                            class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                        <input type="number" name="descuento3" value="{{ old('descuento3', $cliente->descuento3) }}" min="0" max="100" step="0.01" placeholder="Desc 3"
                            class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Se aplican uno sobre otro. Ej: 30, 10 y 5 → 30% y luego 10% y luego 5%.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">CUIL</label>
                    <input type="text" name="cuil" value="{{ old('cuil', $cliente->cuil) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">CUIT</label>
                    <input type="text" name="cuit" value="{{ old('cuit', $cliente->cuit) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Domicilio</label>
                    <input type="text" name="domicilio" value="{{ old('domicilio', $cliente->domicilio) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Localidad</label>
                    <input type="text" name="localidad" value="{{ old('localidad', $cliente->localidad) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Provincia</label>
                    <input type="text" name="provincia" value="{{ old('provincia', $cliente->provincia) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Código postal</label>
                    <input type="text" name="codigo_postal" value="{{ old('codigo_postal', $cliente->codigo_postal) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Condición frente al IVA</label>
                    <select name="condicion_iva" class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969] bg-white">
                        <option value="">—</option>
                        @foreach(\App\Models\Cliente::CONDICIONES_IVA as $cond)<option value="{{ $cond }}" @selected(old('condicion_iva', $cliente->condicion_iva) === $cond)>{{ $cond }}</option>@endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Persona de contacto</label>
                    <input type="text" name="contacto_nombre" value="{{ old('contacto_nombre', $cliente->contacto_nombre) }}"
                        class="w-full h-[40px] px-3 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                </div>
            </div>

            {{-- Descuentos por categoría --}}
            @php
                $catDescIniciales = old('categorias', $cliente->categoriaDescuentos->map(fn ($c) => [
                    'product_category_id' => (string) $c->product_category_id,
                    'descuento1' => $c->descuento1,
                    'descuento2' => $c->descuento2,
                    'descuento3' => $c->descuento3,
                ])->values());
            @endphp
            <div class="pt-4 border-t border-slate-100"
                 x-data="{
                    filas: @js($catDescIniciales),
                    agregar() { this.filas.push({ product_category_id: '', descuento1: 0, descuento2: 0, descuento3: 0 }); },
                    quitar(i) { this.filas.splice(i, 1); }
                 }">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Descuentos por categoría (opcional)</label>
                        <p class="text-xs text-slate-400">Se suman en cascada por encima de los generales, solo para productos de esa categoría.</p>
                    </div>
                    <button type="button" @click="agregar()"
                        class="text-sm px-3 py-1.5 rounded-md border border-[#222969] text-[#222969] hover:bg-[#222969] hover:text-white transition cursor-pointer whitespace-nowrap">
                        + Agregar categoría
                    </button>
                </div>

                <p class="text-sm text-slate-400 py-2" x-show="filas.length === 0">Sin descuentos por categoría.</p>

                <div class="space-y-3">
                    <template x-for="(fila, i) in filas" :key="i">
                        <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-3 items-end bg-slate-50 rounded-md p-3">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="block text-xs text-slate-500 mb-1">Categoría</label>
                                    <select :name="`categorias[${i}][product_category_id]`" x-model="fila.product_category_id"
                                        class="w-full h-[38px] px-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969] bg-white">
                                        <option value="">Seleccionar…</option>
                                        @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->tree_label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Desc 1</label>
                                    <input type="number" min="0" max="100" step="0.01" :name="`categorias[${i}][descuento1]`" x-model="fila.descuento1"
                                        class="w-full h-[38px] px-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Desc 2</label>
                                    <input type="number" min="0" max="100" step="0.01" :name="`categorias[${i}][descuento2]`" x-model="fila.descuento2"
                                        class="w-full h-[38px] px-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Desc 3</label>
                                    <input type="number" min="0" max="100" step="0.01" :name="`categorias[${i}][descuento3]`" x-model="fila.descuento3"
                                        class="w-full h-[38px] px-2 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
                                </div>
                            </div>
                            <button type="button" @click="quitar(i)"
                                class="h-[38px] px-3 rounded-md border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer text-sm">
                                Quitar
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="activo" value="1" id="activo-edit"
                       {{ $cliente->activo ? 'checked' : '' }}
                       class="accent-[#222969] w-4 h-4 cursor-pointer">
                <label for="activo-edit" class="text-sm text-slate-700 cursor-pointer">Cuenta activa</label>
            </div>

            <input type="hidden" name="activo" value="0">

            <div class="flex gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                    class="px-6 py-2 bg-[#222969] text-white rounded-md text-sm font-medium hover:bg-[#990000] transition cursor-pointer">
                    Guardar cambios
                </button>
                <a href="{{ route('clientes.index') }}"
                   class="px-6 py-2 border border-slate-200 text-slate-600 rounded-md text-sm hover:bg-slate-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
