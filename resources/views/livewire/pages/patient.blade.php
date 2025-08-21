<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Data Pasien</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Kelola data pasien untuk klinik</p>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data pasien ..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Pasien</th>
                        <th scope="col" class="px-6 py-3" >Email/NIK</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Lahir</th>
                        <th scope="col" class="px-6 py-3" >Nomor Telepon</th>
                        <th scope="col" class="px-6 py-3" >Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                <span class="block" >{{ $item->fullname }}</span>
                                <span class="font-light text-green-400" >
                                    {{ reformatMedicalRecordNumber($item->medicalrecord) }}
                                </span>
                            </th>
                            <td class="px-6 py-4" >
                                <span class="block" >{{ $item->email }}</span>
                                <span class="font-light text-gray-400" >{{ $item->nik }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block" >{{ \Carbon\Carbon::parse($item->birthdate)->format('F j, Y') }}</span>
                                <span class="font-light text-gray-400" >
                                    {{ $item->gender == 'L' ? 'Laki Laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->phonenumber }}
                            </td>
                            <td class="px-6 py-4" >
                                <div class="flex flex-row gap-2">
                                    @if ($item->status == 0)
                                        <x-badge variant="danger" text="Tidak Aktif" />
                                    @elseif ($item->status == 1)
                                        <x-badge variant="success" text="Aktif" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center" >
                                <x-button variant="primary" size="sm" wire:click="doShowDetail('{{ $item->id }}')" >
                                    <x-icon name="eye" class="size-4" />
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

        {{ $patients->links() }}
    </div>

    <x-modal id="detail-patient" >
        <x-slot:title>
            <div class="flex flex-col">
                <span>{{ $selectedName }}</span>
                <span class="font-light text-sm text-gray-400" >
                    {{ reformatMedicalRecordNumber($selectedMRN) }}
                </span>
            </div>
        </x-slot:title>
        @if ($selectedId)
            <div class="p-4 space-y-6 max-h-[70vh] overflow-y-auto" >
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="space-y-4">
                        <h4 class="font-semibold text-gray-700 border-b pb-1">
                            Informasi Pasien
                        </h4>
                        <div class="flex items-center">
                            <x-icon name="calendar-days" class="w-5 h-5 text-gray-400 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Tanggal Lahir</p>
                                <p class="text-sm font-medium text-gray-800">
                                   {{ \Carbon\Carbon::parse($selectedItem->birthdate)->format('F j, Y') }} ({{ \Carbon\Carbon::parse($selectedItem->birthdate)->age }} tahun)
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <x-icon name="user" class="w-5 h-5 text-gray-400 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Jenis Kelamin</p>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $selectedItem->gender == 'L' ? 'Laki Laki' : 'Perempuan' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <x-icon name="phone" class="w-5 h-5 text-gray-400 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Nomor Telepon</p>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $selectedItem->phonenumber }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <x-icon name="envelope" class="w-5 h-5 text-gray-400 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $selectedItem->email }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h4 class="font-semibold text-gray-700 border-b pb-1">
                            Riwayat Rekam Medis
                        </h4>
                        <div class="flex items-center">
                            <x-icon name="book-open" class="w-5 h-5 text-gray-400 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Golongan Darah</p>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $selectedItem->bloodtype }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <x-icon name="exclamation-triangle" class="w-5 h-5 text-red-500 mr-3" />
                            <div>
                                <p class="text-xs text-gray-500">Alergi</p>
                                <span>-</span>
                                {{-- <div class="flex flex-row gap-1 flex-wrap" >
                                    <x-badge variant="danger" text="Penicillin" />
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6 pt-6">
                    <div class="space-y-2">
                        <h4 class="font-semibold text-gray-700 border-b pb-1">Alamat</h4>
                        <p class="text-sm text-gray-700">
                            {{ $selectedAddress->address }}
                        </p>
                    </div>
                    <div class="space-y-2">
                        <h4 class="font-semibold text-gray-700 border-b pb-1">Kontak Darurat</h4>
                        <div class="text-sm text-gray-700">
                            <span class="font-semibold">
                                {{ $selectedEmrgContact->name }}
                            </span> ({{ $selectedEmrgContact->relation }}) 
                            <br> {{ $selectedEmrgContact->phonenumber }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'detail-patient' })" >
                Tutup
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
