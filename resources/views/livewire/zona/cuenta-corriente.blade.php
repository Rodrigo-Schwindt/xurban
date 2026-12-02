<div class="xu-page">
    @php
        $ars = fn ($v) => $v === null ? '—' : '$' . number_format((float) $v, 2, ',', '.');
        $saldoTotal = $movimientos->sum(fn ($m) => (float) ($m->saldo ?? 0));
        $saldoVencido = $movimientos->filter->vencido->sum(fn ($m) => (float) $m->saldo);
    @endphp

    {{-- Frame "Cuenta corriente": saldos de 392×74, encabezado 52px y filas de 55px --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[109px] pb-[170px]">
        <h1 class="sr-only">Cuenta corriente</h1>

        <div class="flex flex-col sm:flex-row gap-[24px]">
            <div class="sm:w-[392px] h-[74px] bg-[#f8f8f8] border border-xu-line rounded-[4px] px-[12px] pt-[15px]">
                <p class="text-[20px] leading-[normal] text-red-600">Saldo vencido</p>
                <p class="mt-[4px] text-[16px] leading-[normal] font-semibold text-red-600">{{ $ars($saldoVencido) }}</p>
            </div>
            <div class="sm:w-[392px] h-[74px] bg-[#f8f8f8] border border-xu-line rounded-[4px] px-[12px] pt-[15px]">
                <p class="text-[20px] leading-[normal] text-black">Saldo total</p>
                <p class="mt-[4px] text-[16px] leading-[normal] font-semibold text-black">{{ $ars($saldoTotal) }}</p>
            </div>
        </div>

        <div class="mt-[24px] relative overflow-x-auto">
            <table class="w-full min-w-[1000px] min-[76.25rem]:table-fixed text-[16px] leading-[23px] text-black">
                <colgroup>
                    <col class="min-[76.25rem]:w-[146px]"><col class="min-[76.25rem]:w-[168px]"><col class="min-[76.25rem]:w-[84px]"><col class="min-[76.25rem]:w-[86px]"><col class="min-[76.25rem]:w-[190px]"><col class="min-[76.25rem]:w-[140px]"><col class="min-[76.25rem]:w-[154px]"><col class="min-[76.25rem]:w-[200px]"><col class="min-[76.25rem]:w-[56px]">
                </colgroup>
                <thead class="bg-[#f5f5f5]">
                    <tr class="h-[52px] leading-[normal]">
                        <th class="pl-[5px] font-medium text-left">Emisión</th>
                        <th class="pl-[5px] font-medium text-left">Vencimiento</th>
                        <th class="pl-[5px] font-medium text-left">Tipo</th>
                        <th class="font-medium text-right">Número</th>
                        <th class="pl-[62px] font-medium text-left">Haber PS</th>
                        <th class="pl-[13px] font-medium text-left">Saldo PS</th>
                        <th class="pl-[6px] font-medium text-left">Importe origen</th>
                        <th class="pr-[31px] font-medium text-right">Importe bruto<br>moneda origen</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-xu-line border-b border-xu-line">
                    @forelse($movimientos as $m)
                        <tr wire:key="cc-{{ $m->id }}" class="h-[55px] {{ $m->vencido ? 'text-red-600' : '' }}">
                            <td class="pl-[5px]">{{ $m->fecha?->format('d/m/Y') }}</td>
                            <td class="pl-[5px]">{{ $m->vencimiento?->format('d/m/Y') ?? '—' }}</td>
                            <td class="pl-[5px]">{{ $m->tipo ?: '—' }}</td>
                            <td class="text-right">{{ $m->numero_factura ?: $m->numero_pedido }}</td>
                            <td class="pl-[63px] whitespace-nowrap">{{ $ars($m->haber ?? $m->importe) }}</td>
                            <td class="pl-[5px] whitespace-nowrap">{{ $ars($m->saldo) }}</td>
                            <td class="pl-[25px] whitespace-nowrap">{{ $ars($m->importe_origen ?? $m->importe) }}</td>
                            <td class="pr-[31px] text-right whitespace-nowrap">{{ $ars($m->importe_moneda_origen) }}</td>
                            <td class="pl-[26px]">
                                @if($m->archivo_path)
                                    <button type="button" wire:click="descargar({{ $m->id }})" class="block hover:text-xu-blue cursor-pointer" aria-label="Descargar comprobante">
                                        <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14"/></svg>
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
