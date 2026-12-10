<div x-data="{
        toasts: [],
        addToast(message, type = 'success', duration = 4000) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, type, show: false });
            this.$nextTick(() => {
                const toast = this.toasts.find(t => t.id === id);
                if (toast) toast.show = true;
            });
            if (duration > 0) {
                setTimeout(() => {
                    this.removeToast(id);
                }, duration);
            }
        },
        removeToast(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (toast) {
                toast.show = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
     }"
     x-init="
        @if(session('success'))
            addToast('{{ addslashes(session('success')) }}', 'success');
        @endif
        @if(session('error'))
            addToast('{{ addslashes(session('error')) }}', 'error');
        @endif
        @if(session('info'))
            addToast('{{ addslashes(session('info')) }}', 'info');
        @endif
        @if(session('status'))
            addToast('{{ addslashes(session('status')) }}', 'success');
        @endif
     "
     @toast.window="addToast($event.detail.message, $event.detail.type || 'success', $event.detail.duration || 4000)"
     class="fixed top-5 right-5 z-[99999] flex flex-col space-y-3 pointer-events-none max-w-sm sm:max-w-md w-full px-4 sm:px-0">
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.show"
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-6"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="pointer-events-auto w-full p-4 rounded-2xl shadow-xl border flex items-start space-x-3.5 transition-all backdrop-blur-md bg-white/95 dark:bg-slate-900/95"
             :class="{
                 'border-emerald-500/30 text-emerald-900 dark:text-emerald-200 shadow-emerald-500/10': toast.type === 'success',
                 'border-rose-500/30 text-rose-900 dark:text-rose-200 shadow-rose-500/10': toast.type === 'error',
                 'border-blue-500/30 text-blue-900 dark:text-blue-200 shadow-blue-500/10': toast.type === 'info'
             }">
             
            <!-- Icon by Type -->
            <div class="shrink-0 p-2 rounded-xl"
                 :class="{
                     'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400': toast.type === 'success',
                     'bg-rose-100 dark:bg-rose-950/80 text-rose-600 dark:text-rose-400': toast.type === 'error',
                     'bg-blue-100 dark:bg-blue-950/80 text-blue-600 dark:text-blue-400': toast.type === 'info'
                 }">
                <!-- Success Checkmark Icon -->
                <svg x-show="toast.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
                <!-- Error Cross Icon -->
                <svg x-show="toast.type === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                <!-- Info Icon -->
                <svg x-show="toast.type === 'info'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <!-- Content Area -->
            <div class="flex-1 pt-0.5 min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-wider"
                   :class="{
                       'text-emerald-700 dark:text-emerald-400': toast.type === 'success',
                       'text-rose-700 dark:text-rose-400': toast.type === 'error',
                       'text-blue-700 dark:text-blue-400': toast.type === 'info'
                   }"
                   x-text="toast.type === 'success' ? 'Sukses' : (toast.type === 'error' ? 'Pemberitahuan' : 'Informasi')">
                </p>
                <p class="text-xs sm:text-sm font-medium mt-0.5 text-slate-800 dark:text-slate-200 leading-snug break-words" x-text="toast.message"></p>
            </div>

            <!-- Dismiss Button -->
            <button type="button" 
                    @click="removeToast(toast.id)"
                    class="shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </template>
</div>
