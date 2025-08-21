<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6" >
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Riwayat Pemeriksaan</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Data riwayat pemerikasaan Anda</p>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data riwayat ..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Kunjungan</th>
                        <th scope="col" class="px-6 py-3" >Layanan / Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($history as $item)
                        @php
                            $status = $item->service == 'Reguler' ? $item->arrival_status : $item->visit_status;
                        @endphp
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                <span class="block">{{ $item->fullname }}</span>
                                <span class="font-light text-gray-400">
                                    {{ $item->mrn }}
                                </span>
                            </th>
                            <td class="px-6 py-4" >
                                @php
                                    $datevisit = $item->service == 'Reguler' 
                                        ? $item->arrival_date 
                                        : $item->visit_date;
                                @endphp
                                {{ \Carbon\Carbon::parse($datevisit)->format('Y-m-d') }}
                            </td>
                            <td class="px-6 py-4" >
                                <div class="flex flex-row gap-2" >
                                    @if ($item->service == 'Reguler') 
                                        <x-badge variant="success" :text="$item->service" />
                                    @else
                                        <x-badge variant="danger" :text="$item->service" />
                                    @endif
                                    <x-badge variant="primary" text="{{ $item->service == 'Reguler' ? $item->arrival_status : $item->visit_status }}" />
                                </div>
                                @if ($item->service == 'Homecare' && $status == 'Ditolak') 
                                    <span class="text-xs text-gray-400">
                                        {{ $item->status_note }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center" >
                                @if ($status == 'Selesai')
                                    <x-button size="sm" wire:click="showDetail('{{ $item->id }}')" >
                                        <x-icon name="eye" class="size-4" />
                                    </x-button>
                                    <x-button size="sm" variant="warning" wire:click="showInvoice('{{ $item->id }}')" >
                                        <x-icon name="document-currency" class="size-4" />
                                    </x-button>
                                    <x-button size="sm" variant="danger" wire:click="downloadPDF('{{ $item->id }}')" >
                                        <x-icon name="document-text" class="size-4" />
                                    </x-button>
                                @endif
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
        {{ $history->links() }}
    </div>
    <x-modal id="manage-detail" >
        <x-slot:title>Detail Pemeriksaan</x-slot:title>
        <div class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-3" >
                    <div class="flex flex-row items-center" >
                        <x-icon name="user" class="size-4 text-gray-400 mr-3" />
                        <div class="text-sm" >
                            <span class="block font-light text-gray-400">
                                Nama Lengkap
                            </span>
                            <span class="block font-medium text-gray-900">
                                {{ optional($selectedService)->fullname ?? '' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-row items-center" >
                        <x-icon name="identification" class="size-4 text-gray-400 mr-3" />
                        <div class="text-sm" >
                            <span class="block font-light text-gray-400">
                                Nomor Rekam Medis
                            </span>
                            <span class="block font-medium text-gray-900">
                                {{ reformatMedicalRecordNumber(optional($selectedService)->mrn ?? '') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="space-y-3" >
                    <div class="flex flex-row items-center" >
                        <x-icon name="briefcase" class="size-4 text-gray-400 mr-3" />
                        <div class="text-sm" >
                            <span class="block font-light text-gray-400">
                                Jenis Layanan
                            </span>
                            <span class="block font-medium text-gray-900">
                                {{ optional($selectedService)->service ?? '' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-row items-center" >
                        <x-icon name="calendar-days" class="size-4 text-gray-400 mr-3" />
                        <div class="text-sm" >
                            <span class="block font-light text-gray-400">
                                Tanggal Kunjungan
                            </span>
                            <span class="block font-medium text-gray-900">
                                @if ($selectedService)
                                    {{ $selectedService->service == 'Reguler' ? $selectedService->arrival_date : $selectedService->visit_date }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <h5 class="text-lg font-medium flex flex-row items-center pb-2 border-b border-gray-300">
                <x-icon name="heart" class="size-5 text-rose-500 mr-2" />
                Vital
            </h5>
            <div class="w-full">
                <div class="max-w-lg mx-auto">
                    <div class="grid grid-cols-4 gap-3">
                        <div class="text-xs p-2 flex flex-col items-center bg-gray-200 rounded">
                            <span>Detak Jantung</span>
                            <span class="font-medium text-gray-900" >{{ optional($selectedService)->heart_rate ?? '' }} bpm</span>
                        </div>
                        <div class="text-xs p-2 flex flex-col items-center bg-gray-200 rounded">
                            <span>Suhu</span>
                            <span class="font-medium text-gray-900" >{{ optional($selectedService)->temperature ?? '' }}</span>
                        </div>
                        <div class="text-xs p-2 flex flex-col items-center bg-gray-200 rounded">
                            <span>Berat Badan</span>
                            <span class="font-medium text-gray-900" >{{ optional($selectedService)->weight ?? '' }}</span>
                        </div>
                        <div class="text-xs p-2 flex flex-col items-center bg-gray-200 rounded">
                            <span>Nadi</span>
                            <span class="font-medium text-gray-900" >{{ optional($selectedService)->pulse ?? '' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-3" >
                    <h5 class="text-lg font-medium flex flex-row items-center pb-2 border-b border-gray-300">
                        <x-icon name="exclamation-triangle" class="size-5 text-yellow-500 mr-2" />
                        Keluhan
                    </h5>
                    <div class="text-xs p-2 flex flex-col items-start bg-gray-200 rounded">
                        {{ optional($selectedService)->complaint ?? '' }}
                    </div>
                </div>
                <div class="space-y-3" >
                    <h5 class="text-lg font-medium flex flex-row items-center pb-2 border-b border-gray-300">
                        <x-icon name="exclamation-circle" class="size-5 text-green-500 mr-2" />
                        Hasil Diagnosa
                    </h5>
                    <div class="text-xs p-2 flex flex-col items-start bg-gray-200 rounded">
                        {{ optional($selectedService)->diagnosis ?? '' }}
                    </div>
                </div>
            </div>
            <h5 class="text-lg font-medium flex flex-row items-center pb-2 border-b border-gray-300">
                <x-icon name="document-text" class="size-5 text-blue-500 mr-2" />
                Peresepan
            </h5>
            <div class="border rounded-lg overflow-hidden border-gray-200">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Obat</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ferkuensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($prescriptions as $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $item->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->frequency }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                                    Tidak ada resep
                                </td>
                            </tr>
                        @endforelse
                        <!-- Add more rows as needed -->
                    </tbody>
                </table>
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-detail' })" >
                Tutup
            </x-button>
        </x-slot:footer>
    </x-modal>

    <x-modal id="manage-invoice" >
        <x-slot:title>Detail Pembayaran</x-slot:title>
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
            <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-invoice' })" >
                Tutup
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
