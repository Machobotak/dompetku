@props(['paginator'])

@if ($paginator && $paginator->hasPages())
    <div class="border-t border-slate-100 px-6 py-4">
        {{ $paginator->onEachSide(1)->links() }}
    </div>
@endif
