<div>
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[100px]">
        <h1 class="sr-only">Lista de precios</h1>

        @if($listas->isEmpty())
            <p class="py-16 text-center text-[16px] text-xu-text">Todavía no hay listas de precios publicadas.</p>
        @else
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[720px] text-[15px] text-black">
                    <thead class="bg-[#f5f5f5]">
                        <tr class="text-left">
                            <th class="py-[15px] w-[90px]"></th>
                            <th class="py-[15px] font-medium">Descripción</th>
                            <th class="py-[15px] font-medium">Formato</th>
                            <th class="py-[15px]"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @foreach($listas as $lista)
                            @php
                                $ext = strtolower(pathinfo($lista->archivo_nombre ?: $lista->archivo_path, PATHINFO_EXTENSION));
                                $formato = ['pdf' => 'PDF', 'xls' => 'EXCEL', 'xlsx' => 'EXCEL', 'csv' => 'CSV'][$ext] ?? strtoupper($ext);
                            @endphp
                            <tr wire:key="lp-{{ $lista->id }}">
                                <td class="py-[6px]">
                                    <span class="size-[70px] flex items-center justify-center bg-[#f8f8f8] rounded-[4px] text-xu-deep">
                                        <svg class="w-[28px] h-[28px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h4"/></svg>
                                    </span>
                                </td>
                                <td>{{ $lista->nombre }}</td>
                                <td>{{ $formato }}</td>
                                <td>
                                    <div class="flex justify-end gap-[16px]">
                                        @if($ext === 'pdf')
                                            <x-btn :href="Storage::url($lista->archivo_path)" target="_blank" rel="noopener" class="w-[148px]">Ver online</x-btn>
                                        @endif
                                        <x-btn variant="outline" wire:click="descargar({{ $lista->id }})" class="w-[148px]">Descargar</x-btn>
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
