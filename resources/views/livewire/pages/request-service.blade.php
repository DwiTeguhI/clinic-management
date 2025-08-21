<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Pengajuan Kunjungan</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >
                    Kelola data pengajuan pasien
                </p>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search"
                name="search" placeholder="Pencarian data pasien..."
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Pasien</th>
                        <th scope="col" class="px-6 py-3" >Nomor Telepon</th>
                        <th scope="col" class="px-6 py-3" >Nama Dokter/Perawat</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Kunjungan</th>
                        <th scope="col" class="px-6 py-3" >Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                <span class="block">
                                    {{ $item->fullname }}
                                </span>
                                <span class="font-light" >
                                    {{ reformatMedicalRecordNumber($item->mrn) }}
                                </span>
                            </th>
                            <td class="px-6 py-4" >
                                {{ $item->phone }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ $item->staffname }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ $item->visitdate }}
                            </td>
                            <td class="px-6 py-4" >
                                <div class="flex flex-row" >
                                    @if ($item->status == 'Pengajuan')
                                        <x-badge variant="warning" :text="$item->status" />
                                    @else
                                        <x-badge variant="danger" :text="$item->status" />
                                    @endif
                                </div>
                                @if ($item->status == 'Ditolak') 
                                    <span class="text-xs text-gray-400">
                                        {{ $item->status_note }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4" >
                                <div class="flex flex-row gap-2" >
                                    @if ($item->status != 'Ditolak') 
                                        <x-button variant="primary" size="sm" wire:click="showConfirm('{{ $item->id }}')" >
                                            <x-icon name="book-open" class="size-4" />
                                        </x-button>
                                        <x-button variant="danger" size="sm" wire:click="showReject('{{ $item->id }}')" >
                                            <x-icon name="no-symbol" class="size-4" />
                                        </x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td colspan="5" class="px-6 py-4 text-center" >
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $services->links() }}
    </div>
    <x-modal id="manage-confirm" size="sm" >
        <x-slot:title>Konfirmasi Pengajuan</x-slot:title>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2" >
                <x-input 
                    label="Nama Dokter/Perawat" id="staffname" name="staffname"
                    type="text" placeholder="Masukkan nama dokter/perawat" 
                    autocomplete="off" wire:model="staffname" :readonly="true"
                />
            </div>
            <div>
                <x-input 
                    label="Waktu Mulai" id="timeStart" name="timeStart" 
                    type="time" autocomplete="off" wire:model="timeStart" 
                />
            </div>
            <div>
                <x-input 
                    label="Waktu Selesai" id="timeEnd" name="timeEnd" 
                    type="time" autocomplete="off" wire:model="timeEnd" 
                />
            </div>
            <div class="col-span-2" >
                <x-textarea 
                    label="Catatan" id="note" name="note"
                    autocomplete="off" placeholder="Masukkan catatan" 
                    wire:model="note"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-confirm' })" >
                Tutup
            </x-button>
            <x-button size="sm" variant="success" wire:click="doConfirm" >
                Konfirmasi
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="manage-reject" size="sm" >
        <x-slot:title>Tolak Pengajuan</x-slot:title>
        <div class="space-y-3">
            <div>
                <x-textarea 
                    label="Alasan ditolak" id="reject" name="reject"
                    autocomplete="off" rows="2" wire:model="reject"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-reject' })" >
                Tutup
            </x-button>
            <x-button size="sm" variant="success" wire:click="doReject" >
                Konfirmasi
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
