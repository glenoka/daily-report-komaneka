@props([
    'name' => '',
    'label' => '',
    'prefix' => null,
    'value' => '',
    'placeholder' => "Paste or type list items here (bullets and numbers are cleaned automatically)…",
    'rows' => 5,
    'required' => false,
    'helper' => null,
])

<div wire:key="list-input-{{ $name }}"
wire:ignore
x-data="{
    rawUndo: '',
    showCleanedNotice: false,
    timer: null,
    itemCount: 0,
    updateCount() {
        const val = this.$refs.textarea.value.trim();
        this.itemCount = val ? val.split('\n').filter(l => l.trim().length > 0).length : 0;
    },
    undoPaste() {
        if (this.rawUndo) {
            this.$refs.textarea.value = this.rawUndo;
            this.$refs.textarea.dispatchEvent(new Event('input', { bubbles: true }));
            this.rawUndo = '';
            this.showCleanedNotice = false;
        }
    }
}"
x-init="
    updateCount();
    $refs.textarea.addEventListener('input', () => updateCount());
    window.addEventListener('list-cleaned', (e) => {
        if (e.detail.targetId === $refs.textarea.id || !e.detail.targetId) {
            rawUndo = $refs.textarea.dataset.rawPaste || '';
            showCleanedNotice = true;
            clearTimeout(timer);
            timer = setTimeout(() => { showCleanedNotice = false; }, 6000);
            updateCount();
        }
    });
"
class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <label for="{{ $name }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ink">
            @if($prefix)
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-badge-bg text-accent font-bold text-[11px] shrink-0">{{ $prefix }}</span>
            @endif
            <span>{{ $label }}</span>
            @if($required)
                <span class="text-purple font-bold">*</span>
            @endif
        </label>

        <span class="text-xs text-ink-light tabular-nums" x-text="`${itemCount} ${itemCount === 1 ? 'item' : 'items'}`"></span>
    </div>

    @if($helper)
        <p class="text-xs text-ink-muted">{{ $helper }}</p>
    @endif

    <div class="relative">
        <textarea
            wire:ignore
            wire:key="list-ta-{{ $name }}"
            x-ref="textarea"
            id="{{ $name }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            data-list-input="true"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'list-input-paste ds-input leading-relaxed']) }}
        >{{ $slot->isNotEmpty() ? $slot : $value }}</textarea>

        <!-- Cleaned notice with Undo button -->
        <div x-show="showCleanedNotice"
             x-cloak
             x-transition:enter="transition-opacity duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute bottom-3 right-3 flex items-center gap-2 bg-dark text-white text-xs px-3 py-1.5 rounded-full shadow-md">
            <svg class="w-3.5 h-3.5 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span>Bullet markers cleaned</span>
            <button type="button" @click="undoPaste" class="text-white underline font-semibold hover:opacity-80">
                Undo
            </button>
        </div>
    </div>
</div>
