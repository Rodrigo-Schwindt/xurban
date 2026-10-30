@if($clientes->hasPages())
<div class="flex items-center justify-between pt-2">
    <span class="text-[13px] text-slate-500">
        Mostrando {{ $clientes->firstItem() }}–{{ $clientes->lastItem() }} de {{ $clientes->total() }}
    </span>
    <div class="flex gap-1">
        {{ $clientes->links() }}
    </div>
</div>
@endif
