<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Konsultasi Pasien</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Sesi konsultasi pasien</p>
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
                                <div class="flex flex-row">
                                    @php
                                        $variant = $status == 'Selesai' 
                                            ? 'success'
                                            : 'warning';
                                    @endphp
                                    <x-badge :variant="$variant" :text="$status" />
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                @if ($status == 'Sedang Berjalan')
                                    <x-button variant="warning" size="sm" wire:click="showMedicalHistory('{{ $item->mrn }}', '{{ $item->id }}')" >
                                        <x-icon name="document-plus" class="size-4" />
                                    </x-button>
                                    <x-button variant="success" size="sm" wire:click="showDiagnosis('{{ $item->id }}')" >
                                        <x-icon name="book-open" class="size-4" />
                                    </x-button>
                                @elseif ($status == 'Selesai')
                                    <x-button variant="primary" size="sm" wire:click="showDetail('{{ $item->id }}')" >
                                        <x-icon name="eye" class="size-4" />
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

        <x-modal id="manage-medical" >
            <x-slot:title>Kelola Riwayat Medis</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4" >
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Alasan Kunjungan" id="reason" name="reason"
                            wire:model="reason" rows="2" :readonly="true"
                        />
                    </div>
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Keluhan Utama" id="complaint" name="complaint"
                            wire:model="complaint" rows="2"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" label="Riwayat Penyakit" id="medicalHistory"
                            name="medicalHistory" placeholder="Masukkan Riwayat Penyakit"
                            autocomplete="off" wire:model="medicalHistory"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" label="Riwayat Penyakit Lampau" id="pastMedicalHistory"
                            name="pastMedicalHistory" placeholder="Masukkan Riwayat Penyakit Lampau"
                            autocomplete="off" wire:model="pastMedicalHistory"
                        />
                    </div>
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Riwayat Alergi" id="allergies" name="allergies"
                            wire:model="allergies" rows="2"
                        />
                    </div>
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Catatan Konsultasi" id="consultation" name="consultation"
                            wire:model="consultation" rows="2"
                        />
                    </div>
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Riwayat Penyakit</th>
                                <th scope="col" class="px-6 py-3" >Riwayat Penyakit Lampau</th>
                                <th scope="col" class="px-6 py-3" >Alergi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($medical as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4" >
                                        {{ $item->medical_history }}
                                    </td>
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->past_medical_history }}
                                    </td>
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->allergies }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="3" class="px-6 py-4 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Riwayat belum ada</h3>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <x-slot:footer>
                <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-medical' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="save" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-diagnosis" >
            <x-slot:title>Diagnosa Pasien</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4" >
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Alasan Kunjungan" id="reason" name="reason"
                            wire:model="reason" rows="2" :readonly="true"
                        />
                    </div>
                    <div class="col-span-2" >
                        <x-textarea 
                            label="Detail Diagnosa" id="detail" name="detail"
                            wire:model="detail" rows="2"
                        />
                    </div>
                    <div class="col-span-2">
                        <x-select 
                            label="Kepastian Diagnosa" id="certainty" name="certainty"
                            placeholder="Pilih Status" :options="$statusArr"
                            wire:model="certainty"
                        />
                    </div>
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Detail Diagnosa</th>
                                <th scope="col" class="px-6 py-3" >Kepastian Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($diagnosis as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4" >
                                        {{ $item->detail }}
                                    </td>
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->certainty }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="2" class="px-6 py-4 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Riwayat belum ada</h3>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <x-slot:footer>
                <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-diagnosis' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="saveDiagnosis" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-detail" >
            <x-slot:title>Detail Konsultasi</x-slot:title>
            <div class="space-y-3" >
                <div>
                    <h3 class="text-lg font-medium pb-2 mb-2 border-b border-gray-200">
                        Riwayat Medis
                    </h3>
                    <div class="relative overflow-x-auto sm:rounded mb-4" >
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                                <tr>
                                    <th scope="col" class="px-6 py-3" >Riwayat Penyakit</th>
                                    <th scope="col" class="px-6 py-3" >Riwayat Penyakit Lampau</th>
                                    <th scope="col" class="px-6 py-3" >Alergi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($medical as $item)
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4" >
                                            {{ $item->medical_history }}
                                        </td>
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->past_medical_history }}
                                        </td>
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->allergies }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td colspan="3" class="px-6 py-4 text-center" >
                                            <h3 class="font-medium text-gray-900 mb-2">Riwayat belum ada</h3>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <h3 class="text-lg font-medium pb-2 mb-2 border-b border-gray-200">
                        Hasil Diagnosa
                    </h3>
                    <div class="relative overflow-x-auto sm:rounded mb-4" >
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                                <tr>
                                    <th scope="col" class="px-6 py-3" >Detail Diagnosa</th>
                                    <th scope="col" class="px-6 py-3" >Kepastian Diagnosa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($diagnosis as $item)
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4" >
                                            {{ $item->detail }}
                                        </td>
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->certainty }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td colspan="2" class="px-6 py-4 text-center" >
                                            <h3 class="font-medium text-gray-900 mb-2">Riwayat belum ada</h3>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
