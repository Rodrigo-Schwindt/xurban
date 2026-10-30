@extends('layouts.admin')

@section('content')
<div class="space-y-8 animate-fadeIn">
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-8 space-y-2">
        <h2 class="text-2xl font-semibold text-slate-900">Cuenta corriente</h2>
        <p class="text-slate-600 text-sm">Cargá las facturas / movimientos de cada cliente. El cliente las ve y descarga desde su zona privada.</p>
    </div>

    @if(session('success'))
        <div class="px-4 py-3 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Selector de cliente --}}
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <form method="GET" action="{{ route('admin.cuenta-corriente') }}" class="max-w-md">
            <label class="block text-sm font-medium text-slate-700 mb-2">Cliente</label>
            <select name="cliente" onchange="this.form.submit()"
                    class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <option value="">— Seleccioná un cliente —</option>
                @foreach($clientes as $cli)
                <option value="{{ $cli->id }}" {{ $clienteSeleccionado && $clienteSeleccionado->id == $cli->id ? 'selected' : '' }}>
                    {{ $cli->nombre }} @if($cli->email) — {{ $cli->email }} @endif
                </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($clienteSeleccionado)

    {{-- Alta de movimiento --}}
    <form action="{{ route('admin.cuenta-corriente.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-5">
        @csrf
        <input type="hidden" name="cliente_id" value="{{ $clienteSeleccionado->id }}">
        <h3 class="text-base font-semibold text-slate-700 border-b border-slate-100 pb-3">
            Agregar movimiento — <span class="text-slate-900">{{ $clienteSeleccionado->nombre }}</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Fecha</label>
                <input type="date" name="fecha" value="{{ old('fecha') }}" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm @error('fecha') border-red-500 @enderror">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nº de pedido</label>
                <input type="text" name="numero_pedido" value="{{ old('numero_pedido') }}"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nº de factura</label>
                <input type="text" name="numero_factura" value="{{ old('numero_factura') }}"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Importe</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                    <input type="number" name="importe" value="{{ old('importe') }}" step="0.01" min="0" required
                           class="w-full pl-7 pr-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm @error('importe') border-red-500 @enderror">
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Archivo</label>
                <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" required
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 @error('archivo') text-red-600 @enderror">
            </div>
            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full px-5 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-medium text-sm">
                    Agregar
                </button>
            </div>
        </div>
        {{-- Columnas que muestra la cuenta corriente de la zona privada (Figma) --}}
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-venc">Vencimiento</label>
                <input id="cc-venc" type="date" name="vencimiento" value="{{ old('vencimiento') }}" class="f-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-tipo">Tipo</label>
                <input id="cc-tipo" type="text" name="tipo" value="{{ old('tipo') }}" class="f-input" placeholder="RCC, FAC, NC…">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-haber">Haber</label>
                <input id="cc-haber" type="number" step="0.01" name="haber" value="{{ old('haber') }}" class="f-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-saldo">Saldo</label>
                <input id="cc-saldo" type="number" step="0.01" name="saldo" value="{{ old('saldo') }}" class="f-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-orig">Importe origen</label>
                <input id="cc-orig" type="number" step="0.01" name="importe_origen" value="{{ old('importe_origen') }}" class="f-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2" for="cc-mon">Bruto moneda origen</label>
                <input id="cc-mon" type="number" step="0.01" name="importe_moneda_origen" value="{{ old('importe_moneda_origen') }}" class="f-input">
            </div>
        </div>
        <p class="f-hint">El "Saldo vencido" del distribuidor suma los saldos con vencimiento pasado.</p>
        @if($errors->any())
        <p class="text-sm text-red-600">Revisá los campos obligatorios (fecha, importe y archivo).</p>
        @endif
    </form>

    {{-- Listado --}}
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        @if($movimientos->isEmpty())
            <p class="text-slate-500 text-sm text-center py-10">Este cliente no tiene movimientos cargados.</p>
        @else
        <div class="overflow-x-auto rounded-md border border-slate-200">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="p-3 text-left w-[150px]">Fecha</th>
                        <th class="p-3 text-left">Nº de pedido</th>
                        <th class="p-3 text-left">Nº de factura</th>
                        <th class="p-3 text-left w-[150px]">Importe</th>
                        <th class="p-3 text-left w-[150px]">Vencimiento</th>
                        <th class="p-3 text-left w-[90px]">Tipo</th>
                        <th class="p-3 text-left w-[130px]">Saldo</th>
                        <th class="p-3 text-left">Archivo</th>
                        <th class="p-3 text-center w-[160px]">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($movimientos as $mov)
                    <tr>
                        <td class="p-3">
                            <input type="date" name="fecha" value="{{ $mov->fecha?->format('Y-m-d') }}" form="form-mov-{{ $mov->id }}"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <input type="text" name="numero_pedido" value="{{ $mov->numero_pedido }}" form="form-mov-{{ $mov->id }}"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <input type="text" name="numero_factura" value="{{ $mov->numero_factura }}" form="form-mov-{{ $mov->id }}"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                                <input type="number" name="importe" value="{{ $mov->importe }}" step="0.01" min="0" form="form-mov-{{ $mov->id }}"
                                       class="w-full pl-6 pr-2 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                            </div>
                        </td>
                        <td class="p-3">
                            <input type="date" name="vencimiento" value="{{ $mov->vencimiento?->format('Y-m-d') }}" form="form-mov-{{ $mov->id }}" aria-label="Vencimiento"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md text-sm {{ $mov->vencido ? 'text-red-600' : '' }}">
                        </td>
                        <td class="p-3">
                            <input type="text" name="tipo" value="{{ $mov->tipo }}" form="form-mov-{{ $mov->id }}" aria-label="Tipo"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md text-sm">
                        </td>
                        <td class="p-3">
                            <input type="number" step="0.01" name="saldo" value="{{ $mov->saldo }}" form="form-mov-{{ $mov->id }}" aria-label="Saldo"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md text-sm">
                        </td>
                        <td class="p-3">
                            <a href="{{ \Storage::url($mov->archivo_path) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 text-blue-600 hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="truncate max-w-[140px]">{{ $mov->archivo_nombre }}</span>
                            </a>
                            <label class="block mt-1.5 text-xs text-slate-500">
                                Reemplazar:
                                <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" form="form-mov-{{ $mov->id }}"
                                       class="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-slate-100 file:text-slate-600">
                            </label>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.cuenta-corriente.update', $mov->id) }}" method="POST" enctype="multipart/form-data" id="form-mov-{{ $mov->id }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-xs">
                                        Guardar
                                    </button>
                                </form>
                                <form action="{{ route('admin.cuenta-corriente.destroy', $mov->id) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este movimiento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-md transition" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $movimientos->links() }}</div>
        @endif
    </div>

    @else
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-10 text-center text-slate-500 text-sm">
        Seleccioná un cliente para ver y cargar sus movimientos.
    </div>
    @endif
</div>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.animate-fadeIn { animation: fadeIn .35s ease; }
</style>
@endsection
