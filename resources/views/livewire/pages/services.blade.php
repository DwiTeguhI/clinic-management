<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0">Data Kunjungan Pasien</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Kelola data kunjungan pasien
                </p>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search"
                name="search" placeholder="Pencarian data kunjungan pasien..."
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3">Tanggal Pelayanan</th>
                        <th scope="col" class="px-6 py-3">Nama Pasien</th>
                        <th scope="col" class="px-6 py-3">Jenis Layanan</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                {{ \Carbon\Carbon::parse($item->created_at)->format('F j, Y') }}
                            </th>
                            <td class="px-6 py-4">
                                <span class="block font-medium">
                                    {{ $item->fullname }}
                                </span>
                                <span class="font-light text-gray-400">
                                    {{ reformatMedicalRecordNumber($item->mrn) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-row">
                                    @if ($item->type == 'Reguler')
                                        <x-badge variant="primary" :text="$item->type" />
                                    @else
                                        <x-badge variant="danger" :text="$item->type" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-row">
                                    <x-badge variant="warning" text="belum finalisasi" />
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                <x-button variant="primary" size="sm" >
                                    <x-icon name="eye" class="size-4" />
                                </x-button>
                                <x-button variant="warning" size="sm" >
                                    <x-icon name="pencil-square" class="size-4" />
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <td colspan="5" class="px-6 py-4 text-center" >
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
