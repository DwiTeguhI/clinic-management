@props([
    'value',
    'initialText' => '',
    'options' => []
])

<div
    x-data="{
        open: false,
        loading: false,
        searchTerm: '{{ $initialText }}',
        results: JSON.parse('{{ json_encode($options) }}'),
        init() {
            this.$watch('searchTerm', (newvalue, oldvalue) => {
                if (this.loading) return;
            })
        },
        selectItem(item) {
            this.open = false;
            console.log(this.open); 
            {{-- $wire.set('{{ $value }}', item.value); --}}
        }
    }"
    @click.away="open = false"
    class="relative w-full"
>
    <div class="relative">
        <input type="text"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full ps-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            x-model="searchTerm"
            {{ $attributes->wire('model') }}
            @focus="open = true"
            @keydown.escape.window="open = false"
            @keydown.down.prevent="$focus.wrap().next()"
            @keydown.up.prevent="$focus.wrap().previous()"
        />
    </div>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="z-10 absolute mt-1 w-full bg-white rounded shadow border border-gray-100 dark:bg-gray-700 dark:border-gray-600"
        style="display: none"
    >
        <ul class="text-sm text-gray-700 dark:text-gray-200 max-h-60 overflow-hidden overflow-y-auto" >
            <template x-if="loading" >
                <li class="px-4 py-2 text-gray-500">Loading...</li>
            </template>
            <template x-if="!loading && results.length === 0" >
                <li class="px-4 py-2 text-gray-500" x-text="searchTerm.length < 4 ? 'Minimal masukkan 4 karakter' : 'Pencarian tidak ditemukan'" ></li>
            </template>
            <template x-for="(item, index) in results" :key="index" >
                <li>
                    <a 
                        href="javascript:void(0)" 
                        class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white focus:bg-gray-100 dark:focus:bg-gray-600 focus:outline-none"
                        x-text="item.label"
                        @click="selectItem(item)"
                        @keydown.enter.prevent="selectItem(item)"
                        @keydown.down.prevent="$focus.wrap().next()"
                        @keydown.up.prevent="$focus.wrap().previous()"
                    ></a>
                </li>
            </template>
        </ul>
    </div>
</div>