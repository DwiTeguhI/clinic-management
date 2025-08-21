@props([
    'initialText' => '',
])
<div
    x-data="{
        open: false,
        searchTerm: '{{ $initialText }}',
        results: [],
        isLoading: false,
        debounceTimer: null,
        selectedValue: @entangle($attributes->wire('model')),
        searchUrl: '{{ url($searchUrl) }}',
        displayColumn: '{{ $displayColumn }}',
        valueColumn: '{{ $valueColumn }}',
        init() {
            this.$watch('searchTerm', (newvalue, oldvalue) => {
                if (this.isLoading) return;

                if (newvalue !== this.searchTerm) {
                    this.selectedValue = null;
                }
            })
        },
        search() {
            this.open = true;
            clearTimeout(this.debounceTimer);

            if (this.searchTerm.length < 4) {
                this.results = [];
                this.isLoading = false;
                return;
            }

            this.isLoading = true;
            this.debounceTimer = setTimeout(async () => {
                try {
                    const url = new URL(this.searchUrl);
                    url.searchParams.append('term', this.searchTerm);
                    url.searchParams.append('display_column', this.displayColumn);
                    url.searchParams.append('value_column', this.valueColumn);

                    const response = await fetch(url);
                    if (!response.ok) throw new Error('Network response failed');

                    this.results = await response.json();
                } catch (error) {
                    console.error('search error : ', error);
                    this.results = [];
                } finally {
                    this.isLoading = false;
                }
            }, 300);
        },
        selectItem(item) {
            this.searchTerm = item[this.displayColumn];
            this.selectedValue = item[this.valueColumn];
            this.open = false;
            this.results = [];
        }
    }"
    @click.away="open = false"
    class="relative w-full"
>
    <input type="hidden" name="{{ $name }}" x-model="selectedValue" />
    <div class="relative" >
        <input type="text"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            placeholder="{{ $placeholder }}"
            autocomplete="off"
            x-model="searchTerm"
            @input="search()"
            @focus="open = true"
            @keydown.escape.window="open = false"
            @keydown.down.prevent="$focus.wrap().next()"
            @keydown.up.prevent="$focus.wrap().previous()"
        />
        <div x-show="isLoading" class="absolute inset-y-0 right-0 flex items-center pr-3" >
            <svg class="animate-spin h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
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
        <ul class="text-sm text-gray-700 dark:text-gray-200 max-h-60 overflow-hidden overflow-y-auto" x-ref="resultList">
            <template x-if="isLoading" >
                <li class="px-4 py-2 text-gray-500">Loading...</li>
            </template>
            <template x-if="!isLoading && results.length === 0" >
                <li class="px-4 py-2 text-gray-500" x-text="searchTerm.length < 4 ? 'Minimal masukan 2 karakter' : 'Pencarian tidak ditemukan'" ></li>
            </template>
            <template x-for="(item, index) in results" :key="index" >
                <li>
                    <a href="#" 
                        class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white focus:bg-gray-100 dark:focus:bg-gray-600 focus:outline-none"
                        @click.prevent="selectItem(item)"
                        x-text="item[displayColumn]"
                        :data-value="item[valueColumn]"
                        @keydown.enter.prevent="selectItem(item)"
                        @keydown.down.prevent="$focus.wrap().next()"
                        @keydown.up.prevent="$focus.wrap().previous()"
                    ></a>
                </li>
            </template>
        </ul>
    </div>
</div>