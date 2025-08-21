<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6" >
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Kelola Data Obat</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Kelola data Obat untuk klinik</p>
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
                name="search" placeholder="Pencarian data bedasarkan nama dan nomor batch" 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Generik</th>
                        <th scope="col" class="px-6 py-3" >Nomor Batch</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Kadaluarsa</th>
                        <th scope="col" class="px-6 py-3" >Jumlah Stok</th>
                        <th scope="col" class="px-6 py-3" >Harga Jual</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicines as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                {{ $item->generic_name }}
                            </th>
                            <td class="px-6 py-4" >
                                {{ $item->batchnumber }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ \Carbon\Carbon::parse($item->expired)->format('F j, Y') }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ $item->stock }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ currency($item->price) }}
                            </td>
                            <td class="px-6 py-4 text-center" >
                                <x-button variant="primary" size="sm" wire:click="doShowDetail('{{ $item->id }}')" >
                                    <x-icon name="eye" class="size-4" />
                                </x-button>
                                <x-button variant="success" size="sm" wire:click="doEdit('{{ $item->id }}')" >
                                    <x-icon name="pencil-square" class="size-4" />
                                </x-button>
                                <x-button variant="danger" size="sm" wire:click="doConfirmDelete('{{ $item->id }}')" >
                                    <x-icon name="trash" class="size-4" />
                                </x-button>
                                <x-button variant="warning" size="sm" wire:click="doShowStock('{{ $item->inventory_id }}')" >
                                    <x-icon name="circle-stack" class="size-4" />
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td colspan="6" class="px-6 py-4 text-center" >
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $medicines->links() }}
    </div>
    <x-modal id="manage-data" size="lg">
        <x-slot:title>Kelola Data Obat</x-slot:title>
        <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input 
                    id="name" name="name" type="text"
                    autocomplete="off"
                    placeholder="Masukkan nama obat"
                    wire:model="name" 
                />
            </div>
            <div>
                <x-input 
                    id="genericName" name="genericName" type="text" 
                    autocomplete="off"
                    placeholder="Masukkan nama generik obat" 
                    wire:model="genericName"
                />
            </div>
            <div>
                <x-input 
                    id="brand" name="brand" type="text" 
                    autocomplete="off"
                    placeholder="Masukkan nama brand"
                    wire:model="brand"
                />
            </div>
            <div>
                <x-select 
                    id="dosageForm" name="dosageForm"
                    placeholder="Pilih Bentuk Dosis" :options="$dosageFormArr"
                    :selected="$dosageForm" wire:model="dosageForm"
                />
            </div>
            <div>
                <x-input 
                    id="dosageStrength" name="dosageStrength" type="text"
                    autocomplete="off"
                    placeholder="Masukkan kekuatan dosis"
                    wire:model="dosageStrength"
                />
            </div>
            <div>
                <x-input 
                    id="unit" name="unit" type="text" 
                    autocomplete="off"
                    placeholder="Masukkan unit obat"
                    wire:model="unit"
                />
            </div>
            <div class="col-span-2" >
                <x-textarea 
                    id="description" name="description" rows="2"
                    placeholder="Masukkan deskripsi obat"
                    wire:model="description"
                />
            </div>
            <div class="col-span-2" >
                <x-textarea 
                    id="sideEffects" name="sideEffects" rows="2"
                    placeholder="Masukkan efek samping obat"
                    wire:model="sideEffects"
                />
            </div>
            <div class="col-span-2" >
                <x-textarea 
                    id="contraindications" name="contraindications" rows="2"
                    placeholder="Masukkan kontraindikasi"
                    wire:model="contraindications"
                />
            </div>
            <div>
                <x-input 
                    id="storageCondition" name="storageCondition" type="text"
                    autocomplete="off"
                    placeholder="Masukkan kondisi penyimpanan"
                    wire:model="storageCondition"
                />
            </div>
            <div>
                <x-select 
                    id="isRecipe" name="isRecipe"
                    placeholder="Pilih Penggunaan Resep" :options="$isRecipeArr"
                    :selected="$isRecipe" wire:model="isRecipe"
                />
            </div>
            <div class="col-span-2">
                <x-input 
                    id="batchnumber" name="batchnumber" type="text" 
                    autocomplete="off"
                    placeholder="masukkan nomor batch" 
                    wire:model="batchnumber" 
                    :disabled="$selectedId != null"
                />
            </div>
            <div>
                <x-input 
                    id="dateOfManufacture" name="dateOfManufacture" type="date"
                    helpText="*tanggal pembuatan"
                    wire:model="dateOfManufacture"
                />
            </div>
            <div>
                <x-input 
                    id="expired" name="expired" type="date"
                    helpText="*tanggal kadaluarsa"
                    wire:model="expired"
                />
            </div>
            <div>
                <x-input 
                    id="stockAmount" name="stockAmount" type="number"
                    placeholder="Masukkan jumlah stok"
                    wire:model="stockAmount"
                    :disabled="$selectedId != null"
                />
            </div>
            <div>
                <x-input 
                    id="stockMinimal" name="stockMinimal" type="number"
                    placeholder="Masukkan minimal stok"
                    wire:model="stockMinimal"
                />
            </div>
            <div>
                <x-input 
                    id="purchasePrice" name="purchasePrice" type="number"
                    placeholder="Masukkan harga beli"
                    wire:model="purchasePrice" 
                />
            </div>
            <div>
                <x-input 
                    id="sellingPrice" name="sellingPrice" type="number"
                    placeholder="Masukkan harga jual"
                    wire:model="sellingPrice" 
                />
            </div>
        </form>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-data' })" >Batalkan</x-button>
            <x-button wire:click="save" size="sm" variant="success" >Simpan</x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="confirm-delete" size="sm" >
        <x-slot:title>Konfirmasi</x-slot:title>
        <div class="space-y-3" >
            <p class="w-full text-center text-sm text-gray-800 dark:text-white" >Apakah Anda yakin untuk menghapus data ini ? setelah melakukannya Anda mungkin kehilangan sejumlah data dan akan berpengaruh pada laporan Anda</p>
        </div>
        <x-slot:footer>
            <x-button wire:click="doDestroy" size="sm" variant="danger" >Lanjutkan</x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="detail-data" >
        <x-slot:title>Detail Data</x-slot:title>
        @if ($selectedMedicine)
            <div class="grid grid-cols-2 gap-3">
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Nama : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->nama }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Nama Generik: </h6>
                    <span class="text-sm" >{{ $selectedMedicine->nama_generik }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Nama Brand: </h6>
                    <span class="text-sm" >{{ $selectedMedicine->nama_brand }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Bentuk Dosis : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->bentuk_dosis }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Dosis : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->kekuatan_dosis }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Deskripsi : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->deskripsi }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Efek Samping : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->efek_samping }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Kontraindikasi : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->kontraindikasi }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Kondisi Penyimpanan : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->kondisi_penyimpanan }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Menggunakan Resep : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->menggunakan_resep == 1 ? 'Ya' : 'Tidak' }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Nomor Batch : </h6>
                    <span class="text-sm" >{{ $selectedMedicine->nomor_batch }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Pembuatan/Kadaluarsa : </h6>
                    <span class="text-sm" >{{ \Carbon\Carbon::parse($selectedMedicine->tanggal_pembuatan)->format('dmY') }} / {{ \Carbon\Carbon::parse($selectedMedicine->kadaluarsa)->format('dmY') }}</span>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Stok : </h6>
                    <div class="flex flex-row gap-2">
                        <x-badge variant="danger" text="{{ 'min : ' . $selectedMedicine->minimal_stok }}" />
                        <x-badge variant="primary" text="{{ 'sekarang : ' . $selectedMedicine->jumlah_stok }}" />
                    </div>
                </div>
                <div class="flex flex-col gap-0" >
                    <h6 class="font-semibold" >Harga Beli/Jual : </h6>
                    <span class="text-sm" > {{ currency($selectedMedicine->harga_beli) }} / {{ currency($selectedMedicine->harga_unit) }} </span>
                </div>
            </div>
        @else
            <div class="grid gird-cols-1">
                <span class="block font-semibold text-center">
                    Data tidak ada
                </span>
            </div>
        @endif
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'detail-data' })" >Tutup</x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="manage-stock" size="6xl" >
        <x-slot:title>Kelola Stok Data</x-slot:title>
        <form wire:submit="doAdjustmentStock" class="grid grid-cols-3 gap-3 mb-3">
            <div>
                <x-input  
                    label="Minimal Stok" id="stockMinimal" name="stockMinimal"
                    type="number" wire:model="stockMinimal" disabled 
                />
            </div>
            <div>
                <x-input 
                    label="Stok Sekarang" id="stockAmount" name="stockAmount"
                    type="number" wire:model="stockAmount" disabled 
                />
            </div>
            <div>
                <x-input 
                    label="Jumlah Penyesuaian" id="stockAdjustment" name="stockAdjustment"
                    type="number" wire:model="stockAdjustment"
                />
            </div>
            <div>
                <x-select 
                    label="Tipe Penyesuaian" id="typeAdjustment" name="typeAdjustment"
                    placeholder="Pilih tipe penyesuaian" wire:model="typeAdjustment" 
                    :options="$typeAdjustmentArr"
                />
            </div>
            <div>
                <x-input 
                    label="Catatan" id="noteAdjustment" name="noteAdjustment" 
                    placeholder="catatan penyesuaian" wire:model="noteAdjustment"
                    type="text" autocomplete="off"
                />
            </div>
            <div class="col-span-3 flex flex-row justify-end" >
                <x-button type="submit" variant="success" size="sm" >
                    Sesuaikan
                </x-button>
            </div>
        </form>
        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Tipe Penyesuaian</th>
                        <th scope="col" class="px-6 py-3" >Jumlah Penyesuaian</th>
                        <th scope="col" class="px-6 py-3" >Catatan</th>
                        <th scope="col" class="px-6 py-3" >User</th>
                        <th scope="col" class="px-6 py-3" >Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lastAdjustmentData as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 flex flex-row" >
                                <div>
                                    @if (\Str::upper($item->type) === 'TAMBAH')
                                        <x-badge variant="success" text="penambahan" />
                                    @elseif (in_array(\Str::upper($item->type), ['KURANG', 'KADALUARSA']))
                                        <x-badge variant="danger" text="pengurangan" />
                                    @endif
                                </div>
                            </th>
                            <td class="px-6 py-4" >
                                {{ $item->adjustment }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ $item->note }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ $item->user }}
                            </td>
                            <td class="px-6 py-4" >
                                {{ \Carbon\Carbon::parse($item->date)->format('F j, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td colspan="6" class="px-6 py-4 text-center" >
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-stock' })">Tutup</x-button>
        </x-slot:footer>
    </x-modal>
</div>
