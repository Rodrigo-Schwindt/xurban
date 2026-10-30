@extends('layouts.admin')
@section('content')
@php $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.'); @endphp
<div class="space-y-6 animate-fadeIn max-w-5xl">
    @include('partials.admin.encabezado', ['titulo' => 'Venta ' . $venta->numero, 'volver' => route('admin.ventas.index')])

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                    <tr><th class="px-4 py-3 text-left">Producto</th><th class="px-4 py-3 text-center">Cant.</th><th class="px-4 py-3 text-right">Precio</th><th class="px-4 py-3 text-right">Subtotal</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($venta->items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                @if($item->product)<a href="{{ route('products.edit', $item->product_id) }}" class="hover:underline">{{ $item->titulo }}</a>@else{{ $item->titulo }}@endif
                                @if($item->codigo)<span class="block text-xs text-slate-400 font-mono">{{ $item->codigo }}</span>@endif
                            </td>
                            <td class="px-4 py-3 text-center">{{ $item->cantidad }}</td>
                            <td class="px-4 py-3 text-right">{{ $money($item->precio_unitario) }}</td>
                            <td class="px-4 py-3 text-right">{{ $money($item->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t border-slate-100 text-sm">
                    <tr><td colspan="3" class="px-4 py-2 text-right text-slate-500">Subtotal</td><td class="px-4 py-2 text-right">{{ $money($venta->subtotal) }}</td></tr>
                    <tr><td colspan="3" class="px-4 py-2 text-right text-slate-500">Envío ({{ $venta->envio_detalle }})</td><td class="px-4 py-2 text-right">{{ $money($venta->envio_costo) }}</td></tr>
                    <tr><td colspan="3" class="px-4 py-3 text-right font-semibold">Total</td><td class="px-4 py-3 text-right font-semibold text-base">{{ $money($venta->total) }}</td></tr>
                </tfoot>
            </table>
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.ventas.estado', $venta) }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
                @csrf @method('PATCH')
                <label for="v-estado" class="f-label">Estado</label>
                <select id="v-estado" name="estado" class="f-select">
                    @foreach(\App\Models\Venta::ESTADOS as $clave => $label)
                        <option value="{{ $clave }}" @selected($venta->estado === $clave)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary w-full justify-center">Guardar estado</button>
                <dl class="pt-2 text-xs text-slate-500 space-y-1">
                    <div><dt class="inline font-semibold">Pago:</dt> <dd class="inline">{{ $venta->forma_pago_label }}</dd></div>
                    @if($venta->pagada_at)<div><dt class="inline font-semibold">Pagada:</dt> <dd class="inline">{{ $venta->pagada_at->format('d/m/Y H:i') }}</dd></div>@endif
                    @if($venta->mp_payment_id)<div><dt class="inline font-semibold">Pago MP:</dt> <dd class="inline font-mono">{{ $venta->mp_payment_id }} ({{ $venta->mp_status }})</dd></div>@endif
                </dl>
            </form>

            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 text-sm space-y-3">
                <span class="sec-label">Comprador</span>
                <p class="text-slate-800 font-medium">{{ $venta->nombre }}@if($venta->cuit)<span class="block text-xs text-slate-400">CUIT/CUIL {{ $venta->cuit }}</span>@endif</p>
                <p><a href="mailto:{{ $venta->email }}?subject={{ rawurlencode('Tu pedido ' . $venta->numero) }}" class="text-[#222969] hover:underline">{{ $venta->email }}</a><br>{{ $venta->celular }}</p>
                <p>{{ $venta->direccion }}<br>{{ $venta->localidad }}, {{ $venta->provincia }} ({{ $venta->codigo_postal }})</p>
                @if($venta->entrega_direccion)
                    <p class="pt-2 border-t border-slate-100"><span class="font-semibold">Entregar en:</span><br>{{ $venta->entrega_direccion }}<br>{{ $venta->entrega_localidad }}, {{ $venta->entrega_provincia }} ({{ $venta->entrega_codigo_postal }})</p>
                @endif
                @if($venta->mensaje)
                    <p class="pt-2 border-t border-slate-100 bg-slate-50 rounded p-2">{{ $venta->mensaje }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
