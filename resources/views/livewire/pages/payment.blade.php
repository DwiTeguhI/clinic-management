<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Pembayaran & Finalisasi</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Pembayaran dan finalisais kunjungan pasien</p>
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
                                @php
                                    $datevisit = $item->service == 'Reguler' 
                                        ? $item->arrival_date 
                                        : $item->visit_date;
                                @endphp
                                {{ \Carbon\Carbon::parse($datevisit)->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4 font-medium" >
                                @php
                                    $status = $item->service == 'Reguler' ? $item->arrival_status : $item->visit_status
                                @endphp
                                <div class="flex flex-row" >
                                    <x-badge variant="warning" :text="$status" />
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                @if ($status == 'Sedang Berjalan')
                                    <x-button variant="warning" size="sm" wire:click="showPaymentForm('{{ $item->id }}')" >
                                        <x-icon name="document-plus" class="size-4" />
                                    </x-button>
                                @elseif ($status == 'Selesai')
                                    <x-button variant="primary" size="sm" wire:click="showDetail('{{ $item->id }}')" >
                                        <x-icon name="eye" class="size-4" />
                                    </x-button>
                                    <x-button variant="danger" size="sm" wire:click="downloadPDF('{{ $item->id }}')" >
                                        <x-icon name="document-text" class="size-4" />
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

        <x-modal id="manage-payment" >
            <x-slot:title>Kelola Data Pembayaran</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    @forelse ($procedures as $item)
                        <div>
                            <x-input 
                                label="Nama Prosedur" id="procedureNames-{{ $item->id }}" name="procedureNames-{{ $item->id }}"
                                type="text" :readonly="true"
                                placeholder="Nama Prosedure"
                                wire:model.lazy="procedureNames.{{ $item->id }}"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Harga" id="procedureCosts-{{ $item->id }}" 
                                name="procedureCosts-{{ $item->id }}" type="number"
                                placeholder="Harga" 
                                wire:model.lazy="procedureCosts.{{ $item->id }}"
                            />
                        </div>
                    @empty
                        <div class="col-span-2 pb-2 border-b border-gray-200">
                            <span class="font-medium tex-lg">
                                Tidak ada perawatan tambahan
                            </span>
                        </div>
                    @endforelse
                    @forelse ($labs as $item)
                        <div>
                            <x-input 
                                label="Nama Order Lab" id="labNames-{{ $item->id }}" name="labNames-{{ $item->id }}"
                                type="text" :readonly="true"
                                placeholder="Nama Order Lab"
                                wire:model.lazy="labNames.{{ $item->id }}"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Harga" id="labCosts-{{ $item->id }}" 
                                name="labCosts-{{ $item->id }}" type="number"
                                placeholder="Harga" 
                                wire:model.lazy="labCosts.{{ $item->id }}"
                            />
                        </div>
                    @empty
                        <div class="col-span-2 pb-2 border-b border-gray-200">
                            <span class="font-medium tex-lg">
                                Tidak ada tes lab
                            </span>
                        </div>
                    @endforelse
                    @forelse ($medicines as $item)
                        <div>
                            <x-input 
                                label="Nama Obat" id="medicineNames-{{ $item->id }}" name="medicineNames-{{ $item->id }}"
                                type="text" :readonly="true"
                                placeholder="Nama Obat"
                                wire:model.lazy="medicineNames.{{ $item->id }}"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Harga" id="medicineCosts-{{ $item->id }}" 
                                name="medicineCosts-{{ $item->id }}" type="number"
                                placeholder="Harga" :readonly="true"
                                wire:model.lazy="medicineCosts.{{ $item->id }}"
                            />
                        </div>
                    @empty
                        <div class="col-span-2 pb-2 border-b border-gray-200">
                            <span class="font-medium tex-lg">
                                Tidak ada resep yang disarankan
                            </span>
                        </div>
                    @endforelse
                    <div class="col-span-2">
                        <x-textarea 
                            label="Hasil Akhir" id="summary" name="summary"
                            placeholder="Masukkan hasil akhir" rows="2"
                            wire:model="summary"
                        />
                    </div>
                    <div class="col-span-2">
                        <x-input 
                            label="Jenis Pembayaran" id="typePayment" 
                            name="typePayment" type="text" 
                            placeholder="Masukkan jenis pembayaran" 
                            autocomplete="off" wire:model="typePayment"
                        />
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-payment' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="save" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-detail" >
            <x-slot:title>Detail Konsultasi</x-slot:title>
            <div class="space-y-3" >
                <div class="grid grid-cols-2 gap-2" >
                    <div class="text-start">
                        <h6 class="text-sm font-medium">
                            Ditagihkan ke :
                        </h6>
                        <div class="w-10/12 text-sm text-gray-400 font-light" >
                            <span class="block" >
                                {{ optional($summaryService)->fullname ?? '' }}
                            </span>
                            <span class="block" >
                                {{ optional($summaryService)->address ?? '' }} 
                                - ({{ optional($summaryService)->phone ?? '' }})
                            </span>
                        </div>
                    </div>
                    <div class="text-end space-y-1.5">
                        <div>
                            <h6 class="text-sm font-medium">Nomor Rekam Medis :</h6>
                            <div class="flex flex-row justify-end">
                                <x-badge variant="success" :text="reformatMedicalRecordNumber(
                                    optional($summaryService)->mrn ?? '000000000000000'
                                )" />
                            </div>
                        </div>
                        <div>
                            <h6 class="text-sm font-medium">Nomor Kunjungan :</h6>
                            <span class="text-sm text-gray-400 font-light" >
                                {{ optional($summaryService)->visit_number ?? '-' }}
                            </span>
                        </div>
                        <div>
                            <h6 class="text-sm font-medium">Tanggal Pelayanan :</h6>
                            <span class="text-sm text-gray-400 font-light" >
                                {{ optional($summaryService)->service_date ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="text-start space-y-2">
                        <div>
                            <h6 class="text-sm font-medium">
                                Diagnosa awal :
                            </h6>
                            <div class="w-10/12 text-sm text-gray-400 font-light" >
                                <span class="block" >
                                    {{ optional($summaryService)->initial ?? '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="text-end space-y-2">
                        <div class="flex flex-col items-end" >
                            <h6 class="text-sm font-medium">
                                Diagnosa akhir :
                            </h6>
                            <div class="w-10/12 text-sm text-gray-400 font-light" >
                                <span class="text-end" >
                                    {{ optional($summaryService)->final ?? '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative overflow-x-auto sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Nama Layanan / Produk</th>
                                <th scope="col" class="px-6 py-3 text-end" >Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($billingDetail as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-3" >
                                        {{ $item->name }}
                                    </td>
                                    <td class="px-6 py-3 font-medium text-end" >
                                        {{ formatIdr($item->price) }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="2" class="px-6 py-3 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Tidak ada penagihan</h3>
                                    </td>
                                </tr>
                            @endforelse
                            @if ($billingDetail)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="2" class="px-6 py-3 text-end" >
                                        <span class="font-medium text-gray-800">
                                            Total : 
                                        </span>
                                        {{ formatIdr($billtotal) }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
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
