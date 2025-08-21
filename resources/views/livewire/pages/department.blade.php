<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6" >
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Kelola Data Departemen</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Kelola data departemen untuk klinik</p>
            </div>
            <div class="flex items-center space-x-4 mt-4 sm:mt-0" >
                <x-button wire:click="$dispatch('open-modal', { id: 'manage-data' })" size="sm" >
                    Tambah data baru
                </x-button>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data departemen ..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Kode Departemen</th>
                        <th scope="col" class="px-6 py-3" >Nama Departemen</th>
                        <th scope="col" class="px-6 py-3" >Status Departemen</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                {{ $item->code }}
                            </th>
                            <td class="px-6 py-4" >
                                {{ $item->nama }}
                            </td>
                            <td class="px-6 py-4 flex flex-row gap-2" >
                                @if ($item->status_aktif == 0)
                                    <x-badge variant="danger" text="Tidak Aktif" />
                                @elseif ($item->status_aktif == 1)
                                    <x-badge variant="success" text="Aktif" />
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center" >
                                <x-button variant="success" size="sm" wire:click="doEdit('{{ $item->code }}')" >
                                    <x-icon name="pencil-square" class="size-4" />
                                </x-button>
                                <x-button variant="danger" size="sm" wire:click="doConfirmDelete('{{ $item->code }}')" >
                                    <x-icon name="trash" class="size-4" />
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td colspan="4" class="px-6 py-4 text-center" >
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $departments->links() }}
    </div>
    <x-modal id="manage-data" size="md" >
        <x-slot:title>Kelola data departemen</x-slot:title>
        <form class="space-y-3" >
            <x-input 
                type="text" id="departCode" name="departCode" 
                placeholder="Masukkan kode departemen" 
                wire:model="departCode" autocomplete="off" 
                :disabled="$selectedId != null"
            />
            <x-input 
                type="text" id="departName" name="departName" 
                placeholder="Masukkan nama departemen" 
                wire:model="departName" autocomplete="off"
            />
            <x-select 
                id="departStatus" name="departStatus" 
                placeholder="Pilih Status" :options="$statusOptions"
                :selected="$departStatus" wire:model="departStatus"
            />
        </form>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-data' })" >Batalkan</x-button>
            <x-button wire:click="save" size="sm" variant="success" >Simpan</x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="confirm-delete" size="sm" >
        <x-slot:title>Konfirmasi</x-slot:title>
        <div class="space-y-3" >
            <p class="w-full text-center text-sm text-gray-800 dark:text-white" >Apakah Anda yakin untuk menghapus data ini ?</p>
        </div>
        <x-slot:footer>
            <x-button wire:click="doDestroy" size="sm" variant="danger" >Lanjutkan</x-button>
        </x-slot:footer>
    </x-modal>
</div>
