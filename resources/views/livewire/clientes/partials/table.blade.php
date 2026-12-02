<table class="w-full text-sm border-collapse">
    <thead>
        <tr class="bg-slate-50 text-slate-600 font-semibold text-left">
            <th class="px-4 py-3 border-b border-slate-100">Nombre</th>
            <th class="px-4 py-3 border-b border-slate-100">Usuario</th>
            <th class="px-4 py-3 border-b border-slate-100">Email</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Descuento</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Estado</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Acciones</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-50">
        @forelse($clientes as $cliente)
        <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3 font-medium text-slate-800">
                {{ $cliente->nombre }}
                @if($cliente->cuit)
                <span class="block text-[11px] text-slate-400">CUIT: {{ $cliente->cuit }}</span>
                @endif
            </td>
            <td class="px-4 py-3 text-slate-600">{{ $cliente->usuario }}</td>
            <td class="px-4 py-3 text-slate-600">{{ $cliente->email }}</td>
            <td class="px-4 py-3 text-center text-slate-700 font-medium">
                {{ number_format($cliente->descuento, 0) }}%
            </td>
            <td class="px-4 py-3 text-center">
                <button
                    class="btn-toggle-activo px-2.5 py-1 rounded-full text-[12px] font-medium cursor-pointer transition-colors
                           {{ $cliente->activo ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}"
                    data-id="{{ $cliente->id }}">
                    {{ $cliente->activo ? 'Activo' : 'Pendiente' }}
                </button>
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('clientes.edit', $cliente->id) }}"
                       class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded text-[12px] font-medium hover:bg-blue-100 transition-colors">
                        Editar
                    </a>
                    <button
                        class="btn-delete px-3 py-1.5 bg-red-50 text-red-700 rounded text-[12px] font-medium hover:bg-red-100 transition-colors cursor-pointer"
                        data-id="{{ $cliente->id }}">
                        Eliminar
                    </button>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-4 py-10 text-center text-slate-400">No se encontraron clientes</td>
        </tr>
        @endforelse
    </tbody>
</table>
