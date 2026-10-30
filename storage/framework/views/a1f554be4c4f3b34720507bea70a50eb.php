<?php
    $selectedCategoryId = (int) ($selected ?? 0);
    $fieldId = $id ?? 'pc-parent';
    $fieldName = $name ?? 'parent_id';
    $clearText = $clearLabel ?? '-- Grupo principal --';
?>
<div class="relative"
     x-data="{
        open: false,
        query: '',
        selectedId: <?php echo e($selectedCategoryId); ?>,
        options: <?php echo e(Illuminate\Support\Js::from($categories->map(fn ($c) => [
            'id' => $c->id,
            'title' => $c->title,
            'depth' => $c->depth,
            'path' => $c->fullPath(),
            'parentPath' => $c->depth > 0 ? optional($c->parent)->fullPath() : null,
        ])->values())); ?>,
        get filtered() {
            if (!this.query.trim()) return this.options;
            const q = this.query.toLowerCase();
            return this.options.filter(o => o.title.toLowerCase().includes(q) || o.path.toLowerCase().includes(q));
        },
        get selectedLabel() {
            const found = this.options.find(o => o.id === this.selectedId);
            return found ? found.title : '<?php echo e($clearText); ?>';
        }
     }"
     x-on:click.outside="open = false"
     x-on:keydown.escape="open = false">

    <input type="hidden" name="<?php echo e($fieldName); ?>" :value="selectedId || ''">

    <button type="button" id="<?php echo e($fieldId); ?>"
            x-on:click="open = !open; if (open) $nextTick(() => $refs.categorySearch.focus())"
            :aria-expanded="open.toString()"
            class="f-select w-full flex items-center justify-between gap-2 text-left cursor-pointer">
        <span class="truncate" x-text="selectedLabel"></span>
        <svg class="w-4 h-4 flex-shrink-0 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="absolute z-30 top-full left-0 mt-2 w-full min-w-[260px] bg-white rounded-[12px] shadow-xl border border-slate-100 overflow-hidden">

        <div class="p-2 border-b border-slate-100">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <input type="text" x-ref="categorySearch" x-model="query"
                       placeholder="Buscar categoría..."
                       aria-label="Buscar categoría"
                       class="w-full h-[38px] pl-9 pr-3 rounded-[8px] border border-slate-200 text-[13px] text-slate-700 focus:outline-none focus:border-[#222969]">
            </div>
        </div>

        <ul class="max-h-[280px] overflow-y-auto py-1">
            <li>
                <button type="button"
                        x-on:click="selectedId = 0; open = false; query = ''"
                        class="w-full text-left px-4 py-2 text-[14px] transition-colors cursor-pointer"
                        :class="selectedId === 0 ? 'text-[#222969] font-semibold bg-red-50' : 'text-slate-700 hover:bg-slate-50'">
                    <?php echo e($clearText); ?>

                </button>
            </li>
            <template x-for="option in filtered" :key="option.id">
                <li>
                    <button type="button"
                            x-on:click="selectedId = option.id; open = false; query = ''"
                            class="w-full text-left px-4 py-2 transition-colors cursor-pointer"
                            :class="[
                                option.id === selectedId ? 'bg-red-50' : 'hover:bg-slate-50',
                                option.depth === 0 ? 'border-t border-slate-100' : ''
                            ]"
                            :style="'padding-left:' + (16 + option.depth * 16) + 'px'">
                        <span class="block text-[14px] leading-tight"
                              :class="option.id === selectedId ? 'text-[#222969] font-semibold' : (option.depth === 0 ? 'text-slate-800 font-semibold' : 'text-slate-600')"
                              x-text="option.title"></span>
                        <template x-if="option.parentPath">
                            <span class="block text-[11px] text-slate-400 leading-tight mt-0.5" x-text="option.parentPath"></span>
                        </template>
                    </button>
                </li>
            </template>
            <li x-show="filtered.length === 0" class="px-4 py-3 text-[13px] text-slate-400">No se encontraron categorías</li>
        </ul>
    </div>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/partials/category-select.blade.php ENDPATH**/ ?>