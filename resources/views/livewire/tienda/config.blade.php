@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => 'Tienda online: pagos y envíos'])

    <div class="rounded-xl border p-4 text-sm {{ $mpActivo ? 'bg-green-50 border-green-200 text-green-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
        @if($mpActivo && \App\Support\MercadoPago::modoPrueba())
            <b>Mercado Pago está en modo prueba</b> (cuenta o credenciales de prueba): los pagos no son reales y solo se puede pagar con cuentas y tarjetas de prueba.
            Para cobrar de verdad, reemplazá el <code class="font-mono">MERCADOPAGO_ACCESS_TOKEN</code> por el de producción.
        @elseif($mpActivo)
            <b>Mercado Pago está activo.</b> Los compradores pueden pagar con tarjeta, débito o dinero en cuenta.
        @else
            <b>Mercado Pago no está configurado</b>: el checkout ofrece solo transferencia. Para activarlo cargá
            <code class="font-mono">MERCADOPAGO_ACCESS_TOKEN</code> (y opcional <code class="font-mono">MERCADOPAGO_WEBHOOK_SECRET</code>) en el archivo <code class="font-mono">.env</code> del servidor.
        @endif
    </div>

    <form method="POST" action="{{ route('admin.tienda.config.update') }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="t-gratis" class="f-label">Envío gratis a partir de ($)</label>
                <input id="t-gratis" type="number" step="0.01" min="0" name="tienda_envio_gratis_desde" value="{{ old('tienda_envio_gratis_desde', $config->tienda_envio_gratis_desde) }}" class="f-input" placeholder="Vacío = nunca gratis">
            </div>
            <label class="flex items-center gap-2.5 cursor-pointer select-none md:pt-7">
                <input type="checkbox" name="tienda_retiro" value="1" @checked(old('tienda_retiro', $config->tienda_retiro ?? true)) class="w-4 h-4 rounded accent-[#222969]">
                <span class="text-sm font-medium text-slate-700">Ofrecer "Retiro por fábrica" (sin costo)</span>
            </label>
        </div>
        <div>
            <label for="t-transf" class="f-label">Datos para transferencia bancaria</label>
            <textarea id="t-transf" name="tienda_info_transferencia" rows="5" class="f-textarea" data-editor="160">{{ old('tienda_info_transferencia', $config->tienda_info_transferencia) }}</textarea>
            <p class="f-hint">Se muestran al elegir transferencia, en la confirmación del pedido y en el mail al comprador.</p>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

    {{-- Zonas de envío --}}
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-4">
        <div>
            <span class="sec-label">Zonas de envío por código postal ("Mercado Flex")</span>
            <p class="f-hint">Se toma la parte numérica del CP (B1824ABC → 1824). Si un CP entra en dos rangos gana el más chico. Un CP fuera de todas las zonas no puede pedir envío.</p>
        </div>

        <div class="divide-y divide-slate-100 border border-slate-100 rounded-lg">
            @forelse($zonas as $z)
                <form method="POST" action="{{ route('admin.zonas-envio.update', $z) }}" class="grid grid-cols-2 md:grid-cols-12 gap-2 items-center p-3">
                    @csrf @method('PUT')
                    <input type="text" name="nombre" value="{{ $z->nombre }}" class="f-input md:col-span-3" aria-label="Nombre" required>
                    <input type="number" name="cp_desde" value="{{ $z->cp_desde }}" class="f-input f-input-mono md:col-span-2" aria-label="CP desde" required>
                    <input type="number" name="cp_hasta" value="{{ $z->cp_hasta }}" class="f-input f-input-mono md:col-span-2" aria-label="CP hasta" required>
                    <input type="number" step="0.01" name="costo" value="{{ $z->costo }}" class="f-input md:col-span-2" aria-label="Costo" required>
                    <input type="text" name="demora" value="{{ $z->demora }}" class="f-input md:col-span-1" aria-label="Demora" placeholder="48 hs">
                    <label class="flex items-center gap-1 text-xs text-slate-600 md:col-span-1"><input type="checkbox" name="activo" value="1" @checked($z->activo) class="accent-[#222969]"> Activa</label>
                    <div class="flex gap-2 md:col-span-1 justify-end">
                        <button type="submit" class="btn btn-ghost btn-xs">Guardar</button>
                        <button type="button" onclick="xuDelete('{{ route('admin.zonas-envio.destroy', $z) }}', '¿Eliminar esta zona?')" class="tbl-del cursor-pointer" title="Eliminar">×</button>
                    </div>
                </form>
            @empty
                <p class="p-4 text-sm text-slate-400">Todavía no hay zonas: sin zonas solo se puede retirar por fábrica.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.zonas-envio.store') }}" class="grid grid-cols-2 md:grid-cols-12 gap-2 items-end pt-2">
            @csrf
            <div class="md:col-span-3"><label class="f-label" for="z-nombre">Nombre</label><input id="z-nombre" type="text" name="nombre" class="f-input" placeholder="AMBA" required></div>
            <div class="md:col-span-2"><label class="f-label" for="z-desde">CP desde</label><input id="z-desde" type="number" name="cp_desde" class="f-input f-input-mono" placeholder="1000" required></div>
            <div class="md:col-span-2"><label class="f-label" for="z-hasta">CP hasta</label><input id="z-hasta" type="number" name="cp_hasta" class="f-input f-input-mono" placeholder="1999" required></div>
            <div class="md:col-span-2"><label class="f-label" for="z-costo">Costo ($)</label><input id="z-costo" type="number" step="0.01" name="costo" class="f-input" required></div>
            <div class="md:col-span-2"><label class="f-label" for="z-demora">Demora</label><input id="z-demora" type="text" name="demora" class="f-input" placeholder="24 a 48 hs"></div>
            <input type="hidden" name="activo" value="1">
            <div class="md:col-span-1"><button type="submit" class="btn btn-primary w-full justify-center">Agregar</button></div>
        </form>
    </div>
</div>
@endsection
