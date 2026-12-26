<div
    x-show="toast"
    x-cloak
    x-transition
    role="alert"
    class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-5 py-4 text-sm font-medium text-white shadow-lg"
    :class="toastType === 'error' ? 'bg-rose-600' : 'bg-emerald-600'"
    x-text="toast">
</div>
