@extends('layouts.admin')
@section('content')
<div class="space-y-6 pb-8 animate-fadeIn">

    @if(session('success'))
    <div id="flash-success" class="bg-green-100 border border-green-400 text-green-800 px-6 py-3 rounded-md">{{ session('success') }}</div>
    @endif
    <div id="alert-success" class="hidden bg-green-100 border border-green-400 text-green-800 px-6 py-3 rounded-md"></div>
    <div id="alert-error" class="hidden bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-md"></div>

    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h2 class="text-[20px] font-bold text-slate-800">Cuentas de distribuidores</h2>
                <p class="text-sm text-slate-500 mt-1">Ingresan a la <b>zona privada</b> desde "Distribuidores" en el sitio. Las cuentas que se registran quedan <b>pendientes</b> hasta que las aprobás (tocá el estado para activarlas).
                    Los compradores de la tienda online están en <a href="{{ route('admin.compradores.index') }}" class="text-[#222969] underline">Compradores tienda online</a>.</p>
            </div>
            <a href="{{ route('clientes.create') }}"
               class="shrink-0 px-5 py-2 bg-[#222969] text-white rounded-md text-sm font-medium hover:brightness-110 transition cursor-pointer">
                + Nuevo distribuidor
            </a>
        </div>

        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(['' => 'Todas', 'pendientes' => 'Pendientes de aprobación', 'activos' => 'Activas'] as $clave => $label)
                @php $n = $conteos[$clave ?: 'todos']; $activa = (string) $estado === $clave; @endphp
                <a href="{{ route('clientes.index', array_filter(['estado' => $clave, 'search' => request('search')])) }}"
                   class="btn btn-sm {{ $activa ? 'btn-primary' : 'btn-ghost' }}">
                    {{ $label }}
                    <span class="{{ $clave === 'pendientes' && $n && ! $activa ? 'px-1.5 rounded-full bg-amber-100 text-amber-800' : 'opacity-70' }}">({{ $n }})</span>
                </a>
            @endforeach
        </div>

        <form id="search-form" class="flex gap-3 mb-6">
            <input type="text" name="search" id="search-input"
                   value="{{ request('search') }}"
                   placeholder="Buscar por nombre, usuario, email, CUIT..."
                   class="flex-1 h-[40px] px-4 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
            <button type="submit"
                class="px-5 h-[40px] bg-[#222969] text-white rounded-md text-sm hover:bg-[#990000] transition cursor-pointer">
                Buscar
            </button>
            @if(request('search'))
            <a href="{{ route('clientes.index') }}"
               class="px-4 h-[40px] border border-slate-200 rounded-md text-sm text-slate-600 hover:bg-slate-50 flex items-center">
                Limpiar
            </a>
            @endif
        </form>

        <div id="table-container">
            @include('livewire.clientes.partials.table', compact('clientes'))
        </div>

        <div id="pagination-container" class="mt-4">
            @include('livewire.clientes.partials.pagination', compact('clientes'))
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');

    const estado = @js($estado);
    function fetchClientes(params = {}) {
        const url = new URL('{{ route("clientes.index") }}');
        if (estado) url.searchParams.set('estado', estado);
        Object.entries(params).forEach(([k, v]) => { if (v) url.searchParams.set(k, v); });

        fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                document.getElementById('table-container').innerHTML = data.html;
                document.getElementById('pagination-container').innerHTML = data.pagination;
                bindTableEvents();
            });
    }

    function bindTableEvents() {
        // Toggle activo
        document.querySelectorAll('.btn-toggle-activo').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                fetch(`/admin/clientes/${id}/toggle-activo`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                })
                .then(r => r.json())
                .then(data => {
                    showAlert('alert-success', data.message);
                    fetchClientes({ search: searchInput.value });
                });
            });
        });

        // Eliminar
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!confirm('¿Eliminás esta cuenta de distribuidor?')) return;
                const id = this.dataset.id;
                fetch(`/admin/clientes/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                })
                .then(r => r.json())
                .then(data => {
                    showAlert('alert-success', data.message);
                    fetchClientes({ search: searchInput.value });
                });
            });
        });

        // Paginación AJAX
        document.querySelectorAll('#pagination-container a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = new URL(this.href);
                fetchClientes({
                    search: searchInput.value,
                    page: url.searchParams.get('page'),
                });
            });
        });
    }

    searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchClientes({ search: searchInput.value });
    });

    function showAlert(id, msg) {
        const el = document.getElementById(id);
        el.textContent = msg;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 3500);
    }

    bindTableEvents();
});
</script>
@endsection
