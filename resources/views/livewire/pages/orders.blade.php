<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6" >
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Layanan Pemesanan</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Layanan pemesanan homeclinic</p>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data jadwal..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Staff</th>
                        <th scope="col" class="px-6 py-3" >Jadwal</th>
                        <th scope="col" class="px-6 py-3" >Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <td class="px-6 py-4" >
                                <span class="block font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <span class="block">
                                        {{ $item->doktername }}
                                    </span>
                                    <span class="font-light text-gray-400">
                                        {{ $item->specialist }}
                                    </span>
                                </span>
                            </td>
                            <td class="px-6 py-4" >
                                <span class="block font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $item->date }}
                                </span>
                                <span class="font-light">
                                    {{ $item->start }} - {{ $item->end }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex flex-row gap-2" >
                                @if ($item->status == 0)
                                    <x-badge variant="danger" text="penuh" />
                                @else
                                    <x-badge variant="success" text="tersedia waktu" />
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center" >
                                <x-button variant="warning" size="sm" wire:click="showOrder('{{ $item->id }}')" >
                                    <x-icon name="document-plus" class="size-4" />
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
        {{ $schedules->links() }}
    </div>
    <x-modal id="manage-order" >
        <x-slot:title>
            Kelola Data Pesanan
        </x-slot:title>
        <div class="grid grid-cols-2 gap-3" >
            <div>
                <x-input 
                    label="Nama Dokter/Perawat" id="staffname" name="staffname"
                    type="text" placeholder="Masukkan nama dokter/perawat"
                    autocomplete="off" wire:model="staffname" :readonly="true"
                />
            </div>
            <div>
                <x-input 
                    label="Tanggal yang dipilih" id="requestDate" name="requestDate"
                    type="date" autocomplete="off" 
                    wire:model="requestDate" :readonly="true"
                />
            </div>
            <div class="col-span-2" >
                <x-textarea 
                    label="Alamat Kunjungan" id="address" name="address"
                    autocomplete="off" rows="2"
                    wire:model="address" :readonly="true"
                    helpText="*pastikan alamat utama sesuai dengan alama tempat kunjungan"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-order' })" >
                Tutup
            </x-button>
            <x-button size="sm" variant="success" wire:click="doOrder" >
                Ajukan
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>