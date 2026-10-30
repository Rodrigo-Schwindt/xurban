<div>
    @php
        $ars = fn ($v) => $v === null ? '—' : '$' . number_format((float) $v, 2, ',', '.');
        $saldoTotal = $movimientos->sum(fn ($m) => (float) ($m->saldo ?? 0));
        $saldoVencido = $movimientos->filter->vencido->sum(fn ($m) => (float) $m->saldo);
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[100px]">
        <h1 class="sr-only">Cuenta corriente</h1>

        <div class="flex flex-col sm:flex-row gap-[24px]">
            <div class="sm:w-[392px] bg-[#f8f8f8] border border-xu-line rounded-[4px] px-[13px] py-[12px]">
                <p class="text-[18px] text-red-600">Saldo vencido</p>
                <p class="mt-1 text-[15px] font-semibold text-red-600">{{ $ars($saldoVencido) }}</p>
            </div>
            <div class="sm:w-[392px] bg-[#f8f8f8] border border-xu-line rounded-[4px] px-[13px] py-[12px]">
                <p class="text-[18px] text-black">Saldo total</p>
                <p class="mt-1 text-[15px] font-semibold text-black">{{ $ars($saldoTotal) }}</p>
            </div>
        </div>

        <div class="mt-[32px] relative overflow-x-auto">
            <table class="w-full min-w-[980px] text-[14px] text-black">
                <thead class="bg-[#f5f5f5]">
                    <tr class="text-left">
                        <th class="py-[14px] px-2 font-medium">Emisión</th>
                        <th class="py-[14px] px-2 font-medium">Vencimiento</th>
                        <th class="py-[14px] px-2 font-medium">Tipo</th>
                        <th class="py-[14px] px-2 font-medium text-right">Número</th>
                        <th class="py-[14px] px-2 font-medium text-right">Haber PS</th>
                        <th class="py-[14px] px-2 font-medium text-right">Saldo PS</th>
                        <th class="py-[14px] px-2 font-medium text-right">Importe origen</th>
                        <th class="py-[14px] px-2 font-medium text-right leading-tight">Importe bruto<br>moneda origen</th>
                        <th class="py-[14px] w-[50px]"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-xu-line border-b border-xu-line">
                    @forelse($movimientos as $m)
                        <tr wire:key="cc-{{ $m->id }}" class="{{ $m->vencido ? 'text-red-600' : '' }}">
                            <td class="py-[14px] px-2">{{ $m->fecha?->format('d/m/Y') }}</td>
                            <td class="py-[14px] px-2">{{ $m->vencimiento?->format('d/m/Y') ?? '—' }}</td>
                            <td class="py-[14px] px-2">{{ $m->tipo ?: '—' }}</td>
                            <td class="py-[14px] px-2 text-right">{{ $m->numero_factura ?: $m->numero_pedido }}</td>
                            <td class="py-[14px] px-2 text-right">{{ $ars($m->haber ?? $m->importe) }}</td>
                            <td class="py-[14px] px-2 text-right">{{ $ars($m->saldo) }}</td>
                            <td class="py-[14px] px-2 text-right">{{ $ars($m->importe_origen ?? $m->importe) }}</td>
                            <td class="py-[14px] px-2 text-right">{{ $ars($m->importe_moneda_origen) }}</td>
                            <td class="text-center">
                                @if($m->archivo_path)
                                    <button type="button" wire:click="descargar({{ $m->id }})" class="p-1 hover:text-xu-blue cursor-pointer" aria-label="Descargar comprobante">
                                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14"/></svg>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="py-16 text-center text-xu-text">Todavía no hay movimientos en tu cuenta corriente.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
