<div class="xu-page">
    {{-- Frame "Lista de precios": encabezado 52px, filas de 100px con ícono de 80px --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[74px] pb-[100px]">
        <h1 class="sr-only">Lista de precios</h1>

        @if($listas->isEmpty())
            <p class="py-16 text-center text-[16px] text-xu-text">Todavía no hay listas de precios publicadas.</p>
        @else
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[760px] min-[76.25rem]:table-fixed text-[16px] leading-[23px] text-black">
                    <colgroup><col class="min-[76.25rem]:w-[139px]"><col class="min-[76.25rem]:w-[411px]"><col class="min-[76.25rem]:w-[342px]"><col class="min-[76.25rem]:w-[332px]"></colgroup>
                    <thead class="bg-[#f5f5f5]">
                        <tr class="h-[52px] text-left">
                            <th></th>
                            <th class="font-medium text-left">Descripción</th>
                            <th class="font-medium text-left">Formato</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @foreach($listas as $lista)
                            @php
                                $ext = strtolower(pathinfo($lista->archivo_nombre ?: $lista->archivo_path, PATHINFO_EXTENSION));
                                $formato = ['pdf' => 'PDF', 'xls' => 'EXCEL', 'xlsx' => 'EXCEL', 'csv' => 'CSV'][$ext] ?? strtoupper($ext);
                            @endphp
                            <tr wire:key="lp-{{ $lista->id }}" class="h-[100px]">
                                <td class="pl-[1px]">@include('livewire.zona.partials.icono-archivo')</td>
                                <td>{{ $lista->nombre }}</td>
                                <td>{{ $formato }}</td>
                                <td>
                                    <div class="flex justify-end gap-[21px]">
                                        @if($ext === 'pdf')
                                            <x-btn :href="Storage::url($lista->archivo_path)" target="_blank" rel="noopener" class="w-[155px]">Ver online</x-btn>
                                        @endif
                                        <x-btn variant="outline" wire:click="descargar({{ $lista->id }})" class="w-[155px]">Descargar</x-btn>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
