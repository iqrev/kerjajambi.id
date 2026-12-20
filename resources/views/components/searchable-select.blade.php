@props([
    'id',
    'model',
    'options' => [],
    'placeholder' => 'Ketik untuk mencari...',
    'emptyLabel' => null,
    'live' => false,
    'required' => false,
    'hasError' => false,
    'errorId' => null,
])

<div
    class="relative mt-1.5"
    @click.outside="closeAndRestore()"
    x-data="{
        value: @if ($live) $wire.entangle(@js($model)).live @else $wire.entangle(@js($model)) @endif,
        open: false,
        query: '',
        highlightedIndex: 0,
        options: @js($options),
        required: @js($required),
        init() {
            this.syncQueryFromValue();
            this.$watch('value', () => {
                if (!this.open) {
                    this.syncQueryFromValue();
                }
            });
        },
        selectedOption() {
            const current = String(this.value ?? '');
            if (current === '') {
                return null;
            }
            return this.options.find(opt => String(opt.value) === current) ?? null;
        },
        syncQueryFromValue() {
            const selected = this.selectedOption();
            this.query = selected ? selected.label : '';
        },
        get filteredOptions() {
            const raw = this.query.trim().toLowerCase();
            if (raw === '') {
                return this.options;
            }
            const selected = this.selectedOption();
            if (selected && raw === selected.label.toLowerCase()) {
                return this.options;
            }
            const tokens = raw.split(/\s+/).filter(Boolean);
            return this.options.filter(opt => {
                const haystack = (opt.label + ' ' + (opt.sublabel ?? '')).toLowerCase();
                return tokens.every(token => haystack.includes(token));
            });
        },
        openList() {
            this.open = true;
            this.highlightedIndex = 0;
        },
        onInput() {
            this.open = true;
            this.highlightedIndex = 0;
            if (this.query.trim() === '' && !this.required) {
                this.value = '';
            }
        },
        select(option) {
            this.value = String(option.value);
            this.query = option.label;
            this.open = false;
        },
        clear() {
            this.value = '';
            this.query = '';
            this.highlightedIndex = 0;
            this.open = true;
            this.$nextTick(() => this.$refs.input?.focus());
        },
        closeAndRestore() {
            this.open = false;
            this.syncQueryFromValue();
        },
        moveHighlight(delta) {
            if (!this.open) {
                this.openList();
                return;
            }
            const count = this.filteredOptions.length;
            if (count === 0) {
                return;
            }
            this.highlightedIndex = (this.highlightedIndex + delta + count) % count;
            this.$nextTick(() => {
                const target = this.$refs.listbox?.querySelector('[data-option-index=\'' + this.highlightedIndex + '\']');
                target?.scrollIntoView({ block: 'nearest' });
            });
        },
        confirmHighlighted(event) {
            if (event.isComposing) {
                return;
            }
            if (!this.open) {
                return;
            }
            event.preventDefault();
            const chosen = this.filteredOptions[this.highlightedIndex] ?? this.filteredOptions[0] ?? null;
            if (chosen) {
                this.select(chosen);
            }
        }
    }"
>
    <div class="relative">
        <input
            id="{{ $id }}"
            x-ref="input"
            type="text"
            role="combobox"
            aria-autocomplete="list"
            :aria-expanded="open.toString()"
            aria-controls="{{ $id }}-listbox"
            x-model="query"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            @focus="openList()"
            @click="openList()"
            @input="onInput()"
            @keydown.arrow-down.prevent="moveHighlight(1)"
            @keydown.arrow-up.prevent="moveHighlight(-1)"
            @keydown.enter="confirmHighlighted($event)"
            @keydown.escape.prevent="closeAndRestore()"
            @keydown.tab="closeAndRestore()"
            @if ($hasError)
                aria-invalid="true"
                @if ($errorId) aria-describedby="{{ $errorId }}" @endif
            @endif
            class="h-11 w-full rounded-[8px] border {{ $hasError ? 'border-danger' : 'border-[#CBD5E1]' }} bg-white pl-3 pr-16 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
        >

        <div class="absolute inset-y-0 right-1 flex items-center gap-0.5">
            <button
                type="button"
                x-show="query !== '' || String(value ?? '') !== ''"
                x-cloak
                @click="clear()"
                aria-label="Hapus pilihan"
                class="inline-flex h-9 w-8 items-center justify-center rounded-[6px] text-muted transition-colors duration-150 hover:bg-surface hover:text-ink"
            >
                <x-lucide-x class="h-4 w-4" aria-hidden="true" />
            </button>

            <button
                type="button"
                @click="open ? closeAndRestore() : (openList(), $nextTick(() => $refs.input?.focus()))"
                aria-label="Buka daftar pilihan"
                class="inline-flex h-9 w-8 items-center justify-center rounded-[6px] text-muted transition-colors duration-150 hover:bg-surface hover:text-ink"
            >
                <x-lucide-chevron-down
                    class="h-4 w-4 transition-transform duration-150"
                    ::class="open ? 'rotate-180 text-primary' : ''"
                    aria-hidden="true"
                />
            </button>
        </div>
    </div>

    <div
        id="{{ $id }}-listbox"
        x-ref="listbox"
        x-show="open"
        x-cloak
        role="listbox"
        class="absolute left-0 right-0 z-30 mt-1 max-h-60 overflow-y-auto overscroll-contain rounded-[10px] border border-border bg-white py-1 shadow-sm"
    >
        @if (! $required && $emptyLabel)
            <button
                type="button"
                role="option"
                :aria-selected="(String(value ?? '') === '').toString()"
                @mousedown.prevent="value = ''; query = ''; open = false"
                class="flex min-h-[44px] w-full items-center justify-between gap-2 border-b border-border px-3 py-2 text-left text-sm transition-colors duration-150"
                :class="String(value ?? '') === '' ? 'bg-[#EFF6FF] font-medium text-primary' : 'text-[#475569] hover:bg-surface'"
            >
                <span class="truncate">{{ $emptyLabel }}</span>
                <x-lucide-check x-show="String(value ?? '') === ''" class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
            </button>
        @endif

        <template x-for="(option, index) in filteredOptions" :key="option.value">
            <button
                type="button"
                role="option"
                :data-option-index="index"
                :aria-selected="(String(value ?? '') === String(option.value)).toString()"
                @mousedown.prevent="select(option)"
                @mouseenter="highlightedIndex = index"
                class="flex min-h-[44px] w-full items-center justify-between gap-2 px-3 py-2 text-left text-sm transition-colors duration-150"
                :class="highlightedIndex === index ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface'"
            >
                <span class="min-w-0">
                    <span class="block truncate font-medium" x-text="option.label"></span>
                    <span x-show="option.sublabel" class="block truncate text-xs text-muted" x-text="option.sublabel"></span>
                </span>
                <x-lucide-check
                    x-show="String(value ?? '') === String(option.value)"
                    class="h-4 w-4 shrink-0 text-primary"
                    aria-hidden="true"
                />
            </button>
        </template>

        <p x-show="filteredOptions.length === 0" class="px-3 py-3 text-xs text-muted">
            Tidak ada wilayah yang cocok dengan "<span class="font-medium text-ink" x-text="query"></span>".
        </p>
    </div>
</div>