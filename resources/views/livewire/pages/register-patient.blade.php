<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Registrasi Pasien</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Daftarkan pasien klinik Anda</p>
            </div>
            <div class="flex items-center space-x-4 mt-4 sm:mt-0">
                <x-button size="sm" wire:click="$dispatch('open-modal', { id: 'manage-patient' })" >
                    Registrasi Pasien
                </x-button>
            </div>
        </div>

        <div class="mb-4 inline-block w-3/12">
            {{-- Pencarian berdasarkan nama, nomor rekam medis, nik --}}
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search"
                name="search" placeholder="Pencarian data pasien ..."
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Pasien</th>
                        <th scope="col" class="px-6 py-3" >Tanggal Lahir</th>
                        <th scope="col" class="px-6 py-3" >Jenis Kelamin</th>
                        <th scope="col" class="px-6 py-3" >Kontak</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $item)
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
                                <span class="block font-medium">
                                    {{ \Carbon\Carbon::parse($item->birthdate)->format('F j, Y') }}
                                </span>
                                <span class="font-light" >
                                    {{ $item->nik }}
                                </span>
                            </td>
                            <td class="px-6 py-4" >
                                <span class="block font-medium">
                                    {{ $item->gender === 'L' ? 'Laki - Laki' : 'Perempuan' }}
                                </span>
                                <span class="font-light" >
                                    {{ $item->marital }}
                                </span>
                            </td>
                            <td class="px-6 py-4" >
                                <span class="block font-medium">
                                    {{ $item->phonenumber }}
                                </span>
                                <span class="font-light" >
                                    {{ $item->email }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <x-button variant="success" size="sm" wire:click="showService('{{ $item->id }}')" >
                                    <x-icon name="document-plus" class="size-4" />
                                </x-button>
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

            {{ $patients->links() }}
        </div>

        <x-modal id="manage-patient" size="6xl" >
            <x-slot:title>Kelola data pasien</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pb-4 border-b border-gray-300">
                    <div>
                        <x-input 
                            type="text" id="fullname" name="fullname"
                            label="Nama Lengkap" placeholder="Masukkan nama lengkap pasien"
                            autocomplete="off" wire:model="fullname"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="nik" name="nik"
                            label="NIK" placeholder="Masukkan NIK pasien"
                            autocomplete="off" wire:model="nik"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="date" id="birthdate" name="birthdate"
                            label="Tanggal Lahir" placeholder="Masukkan tanggal lahir pasien"
                            autocomplete="off" wire:model="birthdate"
                        />
                    </div>
                    <div>
                        <x-select 
                            id="title" name="title" label="Gelar" 
                            placeholder="Pilih Gelar"
                            :options="$titleArr" wire:model="title"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="religion" name="religion"
                            label="Agama" placeholder="Masukkan agama pasien"
                            autocomplete="off" wire:model="religion"
                        />
                    </div>
                    <div>
                        <x-select 
                            id="maritalStatus" name="maritalStatus" label="Status Pernikahan" 
                            placeholder="Pilih status pernikahan"
                            :options="$maritalArr" wire:model="maritalStatus"
                        />
                    </div>
                    <div>
                        <x-select 
                            id="gender" name="gender" label="Jenis Kelamin" 
                            placeholder="Pilih jenis kelamin"
                            :options="$genderArr" wire:model="gender"
                        />
                    </div>
                    <div>
                        <x-select 
                            id="bloodType" name="bloodType" label="Golongan Darah" 
                            placeholder="Pilih golongan darah"
                            :options="$bloodTypeArr" wire:model="bloodType"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="levelOfEducation" name="levelOfEducation"
                            label="Tingkat Pendidikan" placeholder="Masukkan tingkat pendidikan pasien"
                            autocomplete="off" wire:model="levelOfEducation"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="phonenumber" name="phonenumber"
                            label="Nomor Telepon" placeholder="Masukkan nomor telepon pasien"
                            autocomplete="off" wire:model="phonenumber"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="email" id="email" name="email"
                            label="Email" placeholder="Masukkan email pasien"
                            autocomplete="off" wire:model="email"
                        />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pb-4 border-b border-gray-300">
                    <div>
                        <x-select 
                            id="typeAddress" name="typeAddress" label="Jenis Alamat" 
                            placeholder="Pilih jenis alamat"
                            :options="$typeAdrArr" wire:model="typeAddress"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="address" name="address"
                            label="Alamat Lengkap" placeholder="Masukkan alamat lengkap"
                            autocomplete="off" wire:model="address" 
                        />
                    </div>
                    <div>
                        <x-select 
                            id="isPrimaryAdr" name="isPrimaryAdr" label="Gunakan Alamat Utama" 
                            placeholder="Pilih status alamat"
                            :selected="$typeAddress" :options="$primaryAdrArr" wire:model="isPrimaryAdr"
                        />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pb-4 border-b border-gray-300">
                    <div>
                        <x-input 
                            type="text" id="contactName" name="contactName"
                            label="Nama Kontak Darurat" placeholder="Masukkan nama kontak darurat"
                            autocomplete="off" wire:model="contactName"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="relation" name="relation"
                            label="Hubungan dengan pasien" placeholder="keluarga/kerabat/teman"
                            autocomplete="off" wire:model="relation"
                        />
                    </div>
                    <div>
                        <x-input 
                            type="text" id="phonenumberUrgent" name="phonenumberUrgent"
                            label="Nomor Telepon" placeholder="Masukkan nomor telepon"
                            autocomplete="off" wire:model="phonenumberUrgent"
                        />
                    </div>
                    <div>
                        <x-select 
                            id="isPrimaryCnt" name="isPrimaryCnt" label="Gunakan Kontak Darurat Utama" 
                            placeholder="Pilih status kontak"
                            :selected="$isPrimaryCnt" :options="$primaryCntArr" wire:model="isPrimaryCnt"
                        />
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-patient' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="save" >
                    Simpan
                </x-button>
            </x-slot:footer>
        </x-modal>

        <x-modal id="manage-services" size="sm" >
            <x-slot:title>Kunjungan Pasien</x-slot:title>
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <div>
                            <x-select 
                                id="statusVisit" name="statusVisit" label="Status" 
                                placeholder="Pilih Status"
                                :options="$statusVisitArr" wire:model="statusVisit"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Alasan Kunjungan" id="reason" name="reason"
                                rows="3" wire:model="reason"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <x-slot:footer>
                <x-button variant="danger" size="sm" wire:click="$dispatch('close-modal', { id: 'manage-services' })" >
                    Batalkan
                </x-button>
                <x-button size="sm" variant="success" wire:click="doService" >
                    Buat Daftar Kunjungan
                </x-button>
            </x-slot:footer>
        </x-modal>
    </div>
</div>
