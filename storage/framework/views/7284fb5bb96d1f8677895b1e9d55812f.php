<?php $__env->startSection('content'); ?>
<div class="space-y-6 animate-fadeIn pt-20">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-10">
        <h2 class="text-xl font-semibold text-slate-800">Sliders <span class="text-slate-400 font-normal text-base" id="totalCount">(<?php echo e($sliders->total()); ?>)</span></h2>
        <a href="<?php echo e(route('sliders.create')); ?>" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Crear Slider
        </a>
    </div>

    <div id="alertContainer"></div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <div class="relative">
            <input type="text" id="searchInput" placeholder="Buscar por título u orden…" class="f-input pl-9">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <button id="clearSearch" type="button" class="absolute top-2.5 right-3 text-slate-400 hover:text-slate-600 hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <p id="searchResults" class="mt-1.5 text-xs text-slate-400 hidden"></p>
    </div>

    <p class="text-xs text-slate-400 text-center">
        Pág. <span id="currentPage"><?php echo e($sliders->currentPage()); ?></span> de <span id="lastPage"><?php echo e($sliders->lastPage()); ?></span> —
        <span id="firstItem"><?php echo e($sliders->firstItem()); ?></span>–<span id="lastItem"><?php echo e($sliders->lastItem()); ?></span> de <span id="totalItems"><?php echo e($sliders->total()); ?></span>
    </p>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center cursor-pointer hover:text-slate-600 sort-header" data-sort="orden">Orden</th>
                    <th class="px-4 py-3 text-left">Archivo</th>
                    <th class="px-4 py-3 text-left cursor-pointer hover:text-slate-600 sort-header" data-sort="title">Título / Descripción</th>
                    <th class="px-4 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody id="slidersTable" class="divide-y divide-slate-50">
                <?php echo $__env->make('livewire.sliders.partials.table', ['sliders' => $sliders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </tbody>
        </table>
    </div>

    <div id="pagination">
        <?php echo $__env->make('livewire.sliders.partials.pagination', ['sliders' => $sliders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput  = document.getElementById('searchInput');
    const clearSearch  = document.getElementById('clearSearch');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        clearSearch.classList.toggle('hidden', !this.value);
        searchResults.classList.toggle('hidden', !this.value);
        searchTimeout = setTimeout(loadSliders, 300);
    });

    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        this.classList.add('hidden');
        searchResults.classList.add('hidden');
        loadSliders();
    });

    document.querySelectorAll('.sort-header').forEach(h => {
        h.addEventListener('click', () => loadSliders(1, h.dataset.sort));
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            const id = e.target.closest('.delete-btn').dataset.id;
            if (confirm('¿Eliminar este slider?')) {
                fetch(`/admin/sliders/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => { if (data.success) { loadSliders(); showAlert(data.message, 'success'); } })
                .catch(() => showAlert('Error al eliminar el slider', 'error'));
            }
        }
        if (e.target.closest('.pagination a')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            const page = new URL(url).searchParams.get('page');
            loadSliders(page);
        }
    });

    function loadSliders(page = 1, sortField = 'orden', sortDirection = 'asc') {
        const search = searchInput.value;
        const url = `<?php echo e(route('sliders.index')); ?>?page=${page}&search=${encodeURIComponent(search)}&sortField=${sortField}&sortDirection=${sortDirection}`;
        fetch(url, { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            document.getElementById('slidersTable').innerHTML = data.html;
            document.getElementById('pagination').innerHTML = data.pagination;
            if (search) searchResults.textContent = `Resultados para "${search}"`;
        })
        .catch(() => showAlert('Error al cargar los sliders', 'error'));
    }

    function showAlert(message, type) {
        const cls = type === 'success' ? 'alert-success' : 'alert-error';
        const div = Object.assign(document.createElement('div'), { className: cls, textContent: message });
        document.getElementById('alertContainer').replaceChildren(div);
        setTimeout(() => div.remove(), 4000);
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/sliders/index.blade.php ENDPATH**/ ?>