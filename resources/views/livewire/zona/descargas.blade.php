<div class="xu-page">
    {{-- Frame "Descargas": misma tabla que "Lista de precios" --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[74px] pb-[100px]">
        <h1 class="sr-only">Descargas</h1>
        @if($documentos->isEmpty())
            <p class="py-16 text-center text-[16px] text-xu-text">Todavía no hay archivos para descargar.</p>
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
                        @foreach($documentos as $doc)
                            @php $ext = strtoupper(pathinfo((string) $doc->archivo, PATHINFO_EXTENSION)); @endphp
                            <tr wire:key="dz-{{ $doc->id }}" class="h-[100px]">
                                <td class="pl-[1px]">@include('livewire.zona.partials.icono-archivo')</td>
                                <td>{{ $doc->titulo }}</td>
                                <td>{{ $ext ?: '—' }}</td>
                                <td>
                                    <div class="flex justify-end">
                                        @if($doc->archivo)
                                            <x-btn variant="outline" :href="Storage::url($doc->archivo)" target="_blank" rel="noopener" download class="w-[155px]">Descargar</x-btn>
                                        @endif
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
