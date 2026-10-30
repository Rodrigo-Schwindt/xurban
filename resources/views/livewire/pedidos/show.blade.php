@extends('layouts.admin')

@section('content')
@php
    $money = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
    [$estadoClasses, $estadoLabel] = [
        'entregado' => ['bg-green-100 text-green-700', 'Entregado'],
        'cancelado' => ['bg-slate-100 text-slate-600', 'Cancelado'],
        'pendiente' => ['bg-amber-100 text-amber-700', 'Pendiente'],
    ][$pedido->estado];
    $fechaCompra = $pedido->fecha_compra ?? $pedido->created_at;
@endphp
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.pedidos.index') }}" class="text-sm text-slate-500 hover:text-[#222969] inline-flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver
            </a>
            <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-3">
                Pedido {{ $pedido->numero_pedido }}
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $estadoClasses }}">{{ $estadoLabel }}</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1">Realizado el {{ $fechaCompra->format('d/m/Y H:i') }}</p>
        </div>

        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('admin.pedidos.print', $pedido) }}" target="_blank" class="btn btn-ghost btn-sm inline-flex">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Imprimir
            </a>
            @unless($pedido->cancelado)
            <form method="POST" action="{{ route('admin.pedidos.entregado', $pedido) }}"
                  @unless($pedido->entregado) onsubmit="return confirm('Marcar como entregado? Se enviará un email al cliente.')" @endunless>
                @csrf
                @method('PATCH')
                <button type="submit" class="btn {{ $pedido->entregado ? 'btn-ghost' : 'btn-primary' }} btn-sm">
                    {{ $pedido->entregado ? 'Marcar como pendiente' : 'Marcar como entregado' }}
                </button>
            </form>
            @endunless
            <form method="POST" action="{{ route('admin.pedidos.cancelado', $pedido) }}"
                  onsubmit="return confirm('{{ $pedido->cancelado ? 'Reactivar este pedido?' : 'Cancelar este pedido?' }}')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-ghost btn-sm">
                    {{ $pedido->cancelado ? 'Reactivar pedido' : 'Cancelar pedido' }}
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Cliente</div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                @if($pedido->cliente)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Nombre</p>
                    <a href="{{ route('clientes.edit', $pedido->cliente) }}" class="text-[#222969] hover:underline font-medium">{{ $pedido->cliente->nombre }}</a>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Email</p>
                    <a href="mailto:{{ $pedido->cliente->email }}" class="text-[#222969] hover:underline break-all">{{ $pedido->cliente->email }}</a>
                </div>
                @if($pedido->cliente->telefono)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Teléfono</p>
                    <a href="tel:{{ $pedido->cliente->telefono }}" class="text-[#222969] hover:underline">{{ $pedido->cliente->telefono }}</a>
                </div>
                @endif
                @if($pedido->cliente->cuit || $pedido->cliente->cuil)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">CUIT / CUIL</p>
                    <p class="text-slate-800">{{ $pedido->cliente->cuit ?: $pedido->cliente->cuil }}</p>
                </div>
                @endif
                @if($pedido->cliente->domicilio)
                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Domicilio</p>
                    <p class="text-slate-800">
                        {{ collect([$pedido->cliente->domicilio, $pedido->cliente->localidad, $pedido->cliente->provincia])->filter()->implode(', ') }}
                    </p>
                </div>
                @endif
                @else
                <p class="text-slate-400">Sin cliente asociado.</p>
                @endif
            </div>
        </section>

        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Pago y entrega</div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Forma de pago</p>
                    <p class="text-slate-800 font-medium">{{ $pedido->forma_pago ? ucfirst(str_replace('_', ' ', $pedido->forma_pago)) : '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Tipo de entrega</p>
                    <p class="text-slate-800 font-medium">{{ $pedido->tipo_entrega ?: '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Entregado</p>
                    <p class="text-slate-800">{{ $pedido->fecha_entregado ? $pedido->fecha_entregado->format('d/m/Y H:i') : 'No' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Fecha de entrega estimada</p>
                    <form method="POST" action="{{ route('admin.pedidos.fecha-entrega', $pedido) }}" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="date" name="fecha_entrega" value="{{ $pedido->fecha_entrega?->format('Y-m-d') }}" class="f-input">
                        <button type="submit" class="btn btn-ghost btn-sm">Guardar</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Productos</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Producto</th>
                        <th class="px-4 py-3 text-center">Cantidad</th>
                        <th class="px-4 py-3 text-right">Precio unit.</th>
                        <th class="px-4 py-3 text-center hidden sm:table-cell">Desc.</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($pedido->items as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-800">{{ $item->nombre_producto }}</div>
                            @if($item->producto?->codigo)
                            <div class="text-xs text-slate-400">Cód. {{ $item->producto->codigo }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">{{ $item->cantidad }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ $money($item->precio_unitario) }}</td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            {{ (float) $item->descuento_porcentaje > 0 ? rtrim(rtrim(number_format((float) $item->descuento_porcentaje, 2, ',', ''), '0'), ',') . '%' : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap font-medium">{{ $money($item->subtotal) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 p-5 flex justify-end">
            <dl class="w-full sm:w-80 space-y-2 text-sm">
                @if((float) $pedido->descuento_monto > 0)
                <div class="flex justify-between"><dt class="text-slate-500">Precio de lista</dt><dd>{{ $money((float) $pedido->subtotal + (float) $pedido->descuento_monto) }}</dd></div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Descuentos{{ (float) $pedido->descuento_porcentaje > 0 ? ' (' . (float) $pedido->descuento_porcentaje . '%)' : '' }}</dt>
                    <dd class="text-green-700">-{{ $money($pedido->descuento_monto) }}</dd>
                </div>
                @endif
                <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>{{ $money($pedido->subtotal) }}</dd></div>
                @if((float) $pedido->descuento_pago > 0)
                <div class="flex justify-between">
                    <dt class="text-slate-500">Desc. forma de pago ({{ (float) $pedido->descuento_pago }}%)</dt>
                    <dd class="text-green-700">-{{ $money((float) $pedido->subtotal * (float) $pedido->descuento_pago / 100) }}</dd>
                </div>
                @endif
                @if((float) $pedido->costo_entrega > 0)
                <div class="flex justify-between"><dt class="text-slate-500">Entrega</dt><dd>{{ $money($pedido->costo_entrega) }}</dd></div>
                @endif
                @if((float) $pedido->iva_monto > 0)
@foreach(($pedido->iva_detalle ?: ((float) $pedido->iva_monto > 0 ? [(string) (float) $pedido->iva_porcentaje => $pedido->iva_monto] : [])) as $ivaAlic => $ivaMonto)
                <div class="flex justify-between"><dt class="text-slate-500">IVA ({{ (float) $ivaAlic }}%)</dt><dd>{{ $money($ivaMonto) }}</dd></div>
@endforeach
                @endif
                <div class="flex justify-between pt-2 border-t border-slate-100 text-base font-semibold text-slate-800">
                    <dt>Total</dt><dd>{{ $money($pedido->total) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Mensaje y adjunto</div>
        <div class="p-5 space-y-6">
            <div>
                <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Mensaje del cliente</p>
                <div class="min-h-[70px] rounded-lg border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">{{ $pedido->mensaje ?: 'Sin mensaje.' }}</div>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Archivo adjunto</p>
                @if($pedido->archivo_path)
                <a href="{{ Storage::url($pedido->archivo_path) }}" target="_blank" class="btn btn-ghost btn-sm inline-flex">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    {{ $pedido->archivo_nombre ?: 'Ver archivo' }}
                </a>
                @else
                <p class="text-slate-400 text-sm">Sin archivo adjunto.</p>
                @endif
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <form action="{{ route('admin.pedidos.destroy', $pedido) }}" method="POST" onsubmit="return confirm('Eliminar este pedido? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar pedido</button>
        </form>
    </div>
</div>
@endsection
