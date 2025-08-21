<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Cek Tanda Vital</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Cek tanda vital pasien</p>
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
                        <th scope="col" class="px-6 py-3" >Nomor Antrian</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Kedatangan</th>
                        <th scope="col" class="px-6 py-3" >Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $item)
                        @php
                            $status = $item->service == 'Reguler'
                                ? $item->arrival_status 
                                : $item->visit_status;

                            $datevisit = $item->service == 'Reguler' 
                                ? $item->arrival_date 
                                : $item->visit_date;
                        @endphp
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                <span class="block">
                                    {{ $item->fullname }}
                                </span>
                                <span class="font-light" >
                                    {{ reformatMedicalRecordNumber($item->mrn) }}
                                </span>
                            </th>
                            <td class="px-6 py-4 font-medium" >
                                {{ optional($item)->visit_number ?? '-' }}
                                <div class="flex flex-row gap-2">
                                    @if ($item->service == 'Reguler')
                                        <x-badge variant="success" :text="$item->service" />
                                    @else
                                        <x-badge variant="danger" :text="$item->service" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium" >
                                {{ \Carbon\Carbon::parse($datevisit)->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4 font-medium" >
                                <div class="flex flex-row" >
                                    @php
                                        $variant = $status == 'Selesai' 
                                            ? 'success'
                                            : 'warning';
                                    @endphp
                                    <x-badge :variant="$variant" :text="$status" />
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                @if ($item->vital_id)
                                    <x-button variant="primary" size="sm" wire:click="showVitalDetail('{{ $item->vital_id }}')" >
                                        <x-icon name="eye" class="size-4" />
                                    </x-button>
                                @endif
                                @if (in_array($status, array('Dikonfirmasi', 'Menunggu')))
                                    <x-button variant="warning" size="sm" wire:click="showVitalForm('{{ $item->id }}')" >
                                        <x-icon name="heart" class="size-4" />
                                    </x-button>
                                @endif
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
            {{ $services->links() }}
        </div>

        <x-modal id="manage-vital" size="sm" >
            <x-slot:title>Cek Tanda Vital Pasien</x-slot:title>
            <div>
                <div class="grid grid-cols-1 gap-3">
                    <div>
                        <x-textarea 
                            label="Alasan Kunjungan" id="reason" name="reason"
                            wire:model="reason" rows="2" :readonly="true"
                        />
                    </div>
                    <div>
                        <x-select 
                            label="Status Kunjungan" id="status" name="status"
                            placeholder="Pilih Status"
                            wire:model="status" :options="$statusArr"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Suhu Badan" type="number" id="bodyTemperature"
                            name="bodyTemperature" placeholder="Masukkan suhu badan" wire:model="bodyTemperature" autocomplete="off"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Detak Jantun BPM" type="number" id="heartRate"
                            name="heartRate" placeholder="Masukkan BPM detak jantung" wire:model="heartRate" autocomplete="off"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Berat Badan" type="number" id="weight"
                            name="weight" placeholder="Masukkan berat badan" wire:model="weight" autocomplete="off"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Nadi" type="number" id="pulse"
                            name="pulse" placeholder="Masukkan nadi" wire:model="pulse" autocomplete="off"
                        />
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-vital' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="save" >
                    Simpan Data
                </x-button>
            </x-slot:footer>
        </x-modal>
        <x-modal id="manage-detail" size="sm" >
            <x-slot:title>Data Tanda Vital Pasien</x-slot:title>
            <div class="space-y-4">
                <div class="flex items-start">
                    <x-icon name="exclamation-triangle" class="size-4 text-yellow-300 mr-3" />
                    <div>
                        <span class="text-xs text-gray-500 block">
                            Alasan Kunjungan
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            {{ optional($selectedVital)->reason ?? '-' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-start">
                    <x-icon name="heart" class="size-4 text-gray-400 mr-3" />
                    <div>
                        <span class="text-xs text-gray-500 block">
                            Detak Jantung BPM
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            {{ optional($selectedVital)->heart_rate ?? '' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-start">
                    <x-icon name="hashtag" class="size-4 text-gray-400 mr-3" />
                    <div>
                        <span class="text-xs text-gray-500 block">
                            Suhu Badan
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            {{ optional($selectedVital)->body_temperature ?? '' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-start">
                    <x-icon name="hashtag" class="size-4 text-gray-400 mr-3" />
                    <div>
                        <span class="text-xs text-gray-500 block">
                            Berat Badan
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            {{ optional($selectedVital)->weight ?? '' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-start">
                    <x-icon name="hashtag" class="size-4 text-gray-400 mr-3" />
                    <div>
                        <span class="text-xs text-gray-500 block">
                            Nadi
                        </span>
                        <span class="text-sm font-medium text-gray-800">
                            {{ optional($selectedVital)->pulse ?? '' }}
                        </span>
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-detail' })" >
                    Tutup
                </x-button>
            </x-slot:footer>
        </x-modal>
    </div>
</div>
