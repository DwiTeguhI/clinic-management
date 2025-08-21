<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Rencana Perawatan</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Rencana perawatan pasien</p>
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
                                    <x-button variant="success" size="sm" wire:click="showProcedure('{{ $item->id }}')" >
                                        <x-icon name="document-plus" class="size-4" />
                                    </x-button>
                                    <x-button variant="warning" size="sm" wire:click="showLaborders('{{ $item->id }}')" >
                                        <x-icon name="beaker" class="size-4" />
                                    </x-button>
                                    <x-button variant="danger" size="sm" wire:click="showPrescription('{{ $item->id }}')" >
                                        <x-icon name="heart" class="size-4" />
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

        <x-modal id="manage-procedures" >
            <x-slot:title>Kelola Data Prosedur</x-slot:title>
            <div class="space-y-4">
                <div>
                    <x-input 
                        label="Nama Prosedur" id="procedureName" name="procedureName" type="text"
                        placeholder="Masukkan nama prosedur" autocomplete="off"
                        wire:model="procedureName"
                    />
                </div>
                <div>
                    <x-textarea 
                        label="Detail Prosedur" id="procedureDetail" name="procedureDetail" 
                        placeholder="Masukkan detail prosedur" rows="2"
                        wire:model="procedureDetail"
                    />
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Nama Prosedur</th>
                                <th scope="col" class="px-6 py-3" >Detail Prosedur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($procedures as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4" >
                                        {{ $item->name }}
                                    </td>
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->detail }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="2" class="px-6 py-4 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Prosedur belum ada</h3>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <x-slot:footer>
                <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-procedures' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="saveProcedure" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-laborders" >
            <x-slot:title>Kelola Data Lab Order</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2" >
                        <x-input 
                            label="Tipe Sampel" id="sampleType" name="sampleType" type="text"
                            placeholder="Masukkan tipe sampel" autocomplete="off"
                            wire:model="sampleType"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Tes Kode" id="codeTest" name="codeTest" type="text"
                            placeholder="Masukkan tes kode" autocomplete="off"
                            wire:model="codeTest"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Tes Nama" id="nameTest" name="nameTest" type="text"
                            placeholder="Masukkan tes nama" autocomplete="off"
                            wire:model="nameTest"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Nilai" id="valueTest" name="valueTest" type="text"
                            placeholder="Masukkan nilai" autocomplete="off"
                            wire:model="valueTest"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Unit" id="unit" name="unit" type="text"
                            placeholder="Masukkan unit" autocomplete="off"
                            wire:model="unit"
                        />
                    </div>
                    <div class="col-span-2">
                        <x-textarea 
                            label="Rentang Referensi" id="referenceRange" name="referenceRange" 
                            placeholder="Masukkan rentang referensi" rows="2"
                            wire:model="referenceRange"
                        />
                    </div>
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Kode</th>
                                <th scope="col" class="px-6 py-3" >Nama</th>
                                <th scope="col" class="px-6 py-3" >Nilai</th>
                                <th scope="col" class="px-6 py-3" >Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laborders as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->code }}
                                    </td>
                                    <td class="px-6 py-4" >
                                        {{ $item->name }}
                                    </td>
                                    <td class="px-6 py-4" >
                                        {{ $item->value }}
                                    </td>
                                    <td class="px-6 py-4" >
                                        {{ $item->unit }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="4" class="px-6 py-4 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Lab order belum ada</h3>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <x-slot:footer>
                <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-laborders' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="saveLaborder" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-prescription" >
            <x-slot:title>Kelola Data Resep</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <x-select 
                            label="Pilih Obat" id="medicine" name="medicine"
                            placeholder="Pilih Obat" wire:model="medicine" 
                            :options="$medicines"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Ferkuensi" id="frequency" name="frequency" type="text"
                            placeholder="Masukkan ferkuensi" autocomplete="off"
                            wire:model="frequency"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Kuantitas" id="quantity" name="quantity" type="number"
                            placeholder="Masukkan kuantitas" autocomplete="off"
                            wire:model="quantity"
                        />
                    </div>
                    <div>
                        <x-input 
                            label="Waktu Pemakaian" id="usage" name="usage" type="text"
                            placeholder="Masukkan waktu pemakaian" autocomplete="off"
                            wire:model="usage"
                        />
                    </div>
                    <div class="col-span-2">
                        <x-textarea 
                            label="Intruksi Khusus" id="instruction" name="instruction" 
                            placeholder="Masukkan rentang referensi" rows="2"
                            wire:model="instruction"
                        />
                    </div>
                </div>
                <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                            <tr>
                                <th scope="col" class="px-6 py-3" >Nama</th>
                                <th scope="col" class="px-6 py-3" >Ferkuensi</th>
                                <th scope="col" class="px-6 py-3" >Kuantitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($prescriptions as $item)
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 font-medium" >
                                        {{ $item->name }}
                                    </td>
                                    <td class="px-6 py-4" >
                                        {{ $item->frequency }}
                                    </td>
                                    <td class="px-6 py-4" >
                                        {{ $item->quantity }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td colspan="3" class="px-6 py-4 text-center" >
                                        <h3 class="font-medium text-gray-900 mb-2">Resep belum ada</h3>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <x-slot:footer>
                <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-prescription' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="savePrescription" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-detail" >
            <x-slot:title>Detail Rencana Perawatan</x-slot:title>
            <div class="space-y-3" >
                <div>
                    <h3 class="text-lg font-medium pb-2 mb-2 border-b border-gray-200">
                        Prosedur Perawatan
                    </h3>
                    <div class="relative overflow-x-auto sm:rounded mb-4" >
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                                <tr>
                                    <th scope="col" class="px-6 py-3" >Nama Prosedur</th>
                                    <th scope="col" class="px-6 py-3" >Detail Prosedur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($procedures as $item)
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4" >
                                            {{ $item->name }}
                                        </td>
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->detail }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td colspan="2" class="px-6 py-4 text-center" >
                                            <h3 class="font-medium text-gray-900 mb-2">Prosedur belum ada</h3>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <h3 class="text-lg font-medium pb-2 mb-2 border-b border-gray-200">
                        Hasil Lab Order
                    </h3>
                    <div class="relative overflow-x-auto sm:rounded mb-4" >
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                                <tr>
                                    <th scope="col" class="px-6 py-3" >Kode</th>
                                    <th scope="col" class="px-6 py-3" >Nama</th>
                                    <th scope="col" class="px-6 py-3" >Nilai</th>
                                    <th scope="col" class="px-6 py-3" >Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laborders as $item)
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->code }}
                                        </td>
                                        <td class="px-6 py-4" >
                                            {{ $item->name }}
                                        </td>
                                        <td class="px-6 py-4" >
                                            {{ $item->value }}
                                        </td>
                                        <td class="px-6 py-4" >
                                            {{ $item->unit }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td colspan="4" class="px-6 py-4 text-center" >
                                            <h3 class="font-medium text-gray-900 mb-2">Lab order belum ada</h3>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <h3 class="text-lg font-medium pb-2 mb-2 border-b border-gray-200">
                        Data Resep Obat
                    </h3>
                    <div class="relative overflow-x-auto sm:rounded mb-4" >
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                                <tr>
                                    <th scope="col" class="px-6 py-3" >Nama</th>
                                    <th scope="col" class="px-6 py-3" >Ferkuensi</th>
                                    <th scope="col" class="px-6 py-3" >Kuantitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($prescriptions as $item)
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4 font-medium" >
                                            {{ $item->name }}
                                        </td>
                                        <td class="px-6 py-4" >
                                            {{ $item->frequency }}
                                        </td>
                                        <td class="px-6 py-4" >
                                            {{ $item->quantity }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td colspan="3" class="px-6 py-4 text-center" >
                                            <h3 class="font-medium text-gray-900 mb-2">Resep belum ada</h3>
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
