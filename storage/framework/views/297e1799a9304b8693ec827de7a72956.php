<?php $__env->startSection('content'); ?>
<div class="space-y-6 pb-8 animate-fadeIn">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div id="flash-success" class="bg-green-100 border border-green-400 text-green-800 px-6 py-3 rounded-md"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div id="alert-success" class="hidden bg-green-100 border border-green-400 text-green-800 px-6 py-3 rounded-md"></div>
    <div id="alert-error" class="hidden bg-red-100 border border-red-400 text-red-700 px-6 py-3 rounded-md"></div>

    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <h2 class="text-[20px] font-bold text-slate-800">Clientes</h2>
            <a href="<?php echo e(route('clientes.create')); ?>"
               class="px-5 py-2 bg-[#222969] text-white rounded-md text-sm font-medium hover:bg-[#990000] transition cursor-pointer">
                + Nuevo cliente
            </a>
        </div>

        <form id="search-form" class="flex gap-3 mb-6">
            <input type="text" name="search" id="search-input"
                   value="<?php echo e(request('search')); ?>"
                   placeholder="Buscar por nombre, usuario, email, CUIT..."
                   class="flex-1 h-[40px] px-4 border border-slate-200 rounded-md text-sm focus:outline-none focus:border-[#222969]">
            <button type="submit"
                class="px-5 h-[40px] bg-[#222969] text-white rounded-md text-sm hover:bg-[#990000] transition cursor-pointer">
                Buscar
            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
            <a href="<?php echo e(route('clientes.index')); ?>"
               class="px-4 h-[40px] border border-slate-200 rounded-md text-sm text-slate-600 hover:bg-slate-50 flex items-center">
                Limpiar
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </form>

        <div id="table-container">
            <?php echo $__env->make('livewire.clientes.partials.table', compact('clientes'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div id="pagination-container" class="mt-4">
            <?php echo $__env->make('livewire.clientes.partials.pagination', compact('clientes'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');

    function fetchClientes(params = {}) {
        const url = new URL('<?php echo e(route("clientes.index")); ?>');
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
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Content-Type': 'application/json' },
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
                if (!confirm('¿Eliminás este cliente?')) return;
                const id = this.dataset.id;
                fetch(`/admin/clientes/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Content-Type': 'application/json' },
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/clientes/index.blade.php ENDPATH**/ ?>