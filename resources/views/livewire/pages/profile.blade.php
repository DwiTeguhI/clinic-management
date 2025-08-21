<div>
    @php
        $phone = '-';
        $fullname = '-';
        $gender = '-';

        if ($profile) {
            if (in_array($profile->role, array('owner', 'dokter', 'perawat', 'admin'))) {
                $phone = $profile->staffphone;
                $fullname = $profile->staffname;
            } else {
                $phone = $profile->patientphone;
                $fullname = $profile->patientname;
                $gender = $profile->gender == 'L' ? 'Laki - Laki' : 'Perempuan';
            }
        }
    @endphp
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="grid grid-cols-3 gap-3 my-6" >
        <div>
            <div class="bg-white dark:bg-gray-800 p-3 rounded shadow" >
                <h6 class="uppercase font-medium text-lg border-b border-gray-300 pb-1" >
                    Data User
                </h6>
                <div class="space-y-2 mt-2">
                    <div class="flex flex-row items-center" >
                        <x-icon name="user" class="size-5 mr-3 text-gray-400" />
                        <div>
                            <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Username</h6>
                            <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->username ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="flex flex-row items-center" >
                        <x-icon name="envelope" class="size-5 mr-3 text-gray-400" />
                        <div>
                            <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Email</h6>
                            <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->email ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="flex flex-row items-center" >
                        <x-icon name="phone" class="size-5 mr-3 text-gray-400" />
                        <div>
                            <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nomor Telepon</h6>
                            <span class="text-sm font-medium text-gray-900" >{{ $phone }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-span-2">
            <div class="bg-white dark:bg-gray-800 p-3 rounded shadow" >
                <h6 class="uppercase font-medium text-lg border-b border-gray-300 pb-1" >
                    Data {{ optional($profile)->role }}
                </h6>
                <div class="space-y-2 mt-2">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-2" >
                            <div class="flex flex-row items-center" >
                                <x-icon name="user" class="size-5 mr-3 text-gray-400" />
                                <div>
                                    <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nama Lengkap</h6>
                                    <span class="text-sm font-medium text-gray-900" >{{ $fullname }}</span>
                                </div>
                            </div>
                            @if ($profile->role == 'pasien')
                                <div class="flex flex-row items-center" >
                                    <x-icon name="identification" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >NIK</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->nik ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="identification" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nomor Rekam Medis</h6>
                                        <div class="flex flex-row gap-2 pt-1">
                                            <x-badge variant="success" :text="optional($profile)->mrn ?? '000000000000000'" />
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="calendar-days" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Tanggal Lahir</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->birthdate ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="users" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Jenis Kelamin</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ $gender }}</span>
                                    </div>
                                </div>
                            @else 
                                <div class="flex flex-row items-center" >
                                    <x-icon name="identification" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nomor SIP</h6>
                                        <span class="text-sm font-medium text-gray-900" >
                                            {{ !$profile->sip || $profile->sip == '' ? '-' : $profile->sip }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="briefcase" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Spesialis/Jabatan/Departemen</h6>
                                        <div class="pt-1 flex flex-row flex-wrap gap-2">
                                            @if ($profile->specialist && $profile->specialist != '')
                                                <x-badge variant="primary" :text="$profile->specialist" />
                                            @endif
                                            @if ($profile->position && $profile->position != '')
                                                <x-badge variant="warning" :text="$profile->position" />
                                            @endif
                                            @if ($profile->department && $profile->department != '')
                                                <x-badge variant="success" :text="$profile->department" />
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2">
                            @if ($profile->role == 'pasien')
                                <div class="flex flex-row items-center" >
                                    <x-icon name="heart" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Agama</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->religion ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="academic-cap" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Tingkat Pendidikan</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->levelEducation ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="users" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Status Perkawinan</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->marital ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="beaker" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Golongan Darah</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($profile)->bloodtype ?? '-' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2">
                            @if ($profile->role == 'pasien')
                                <x-spacer note="Alamat Utama Pasien" />
                                <div class="flex flex-row items-center" >
                                    <x-icon name="map-pin" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Alamat Utama</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($selectedAdr)->address ?? '-' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2">
                            @if ($profile->role == 'pasien')
                                <x-spacer note="Kontak Darurat" />
                                <div class="flex flex-row items-center" >
                                    <x-icon name="user" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nama Kontak</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($selectedEmrg)->emrname ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="user" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Hubungan</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($selectedEmrg)->emrrelation ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-row items-center" >
                                    <x-icon name="phone" class="size-5 mr-3 text-gray-400" />
                                    <div>
                                        <h6 class="p-0 m-0 text-xs font-light text-gray-400" >Nomor Kontak</h6>
                                        <span class="text-sm font-medium text-gray-900" >{{ optional($selectedEmrg)->emrphone ?? '-' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-span-2 flex flex-row gap-2 justify-end items-center border-t border-gray-300 pt-2" >
                            @if ($profile->role == 'pasien')
                                <x-button size="sm" variant="success" wire:click="showAddress" >
                                    Alamat Pasien
                                </x-button>
                                <x-button size="sm" variant="danger" wire:click="showContact" >
                                    Kontak Darurat
                                </x-button>
                            @endif
                            <x-button size="sm" variant="warning" wire:click="$dispatch('open-modal', { id : 'change-password' })" >
                                Ubah Password
                            </x-button>
                            <x-button size="sm" variant="primary" wire:click="showProfile" >
                                Ubah Profil
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-modal id="manage-address" >
        <x-slot:title>Kelola Alamat</x-slot:title>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2">
                <x-textarea 
                    label="Alamat" id="address" name="address"
                    autocomplete="off" placeholder="Masukkan alamat"
                    wire:model="address"
                />
            </div>
            <div>
                <x-select 
                    label="Tipe Alamat" id="typeAdr" name="typeAdr"
                    placeholder="Pilih tipe alamat" :options="$typeAdrArr"
                    wire:model="typeAdr" :selected="$typeAdr"
                />
            </div>
            <div>
                <x-select 
                    label="Status Alamat" id="statusAdr" name="statusAdr"
                    placeholder="Pilih status alamat" :options="$statusAdrArr"
                    wire:model="statusAdr" :selected="$statusAdr" 
                />
            </div>
            <div class="col-span-2">
                <div class="border rounded-lg overflow-hidden border-gray-200">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipe Alamat
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($addresses as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $item->type }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $item->address }}
                                    </td>
                                    <td class="px-6 py-4 flex flex-row gap-2">
                                        @if ($item->status == '1')
                                            <x-badge variant="success" text="alamat utama" />
                                        @else
                                            <x-badge variant="danger" text="bukan alamat utama" />
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-row gap-1 flex-wrap" >
                                            <x-button variant="success" size="sm" wire:click="doEditAddress('{{ $item->id }}')" >
                                                <x-icon name="pencil-square" class="size-4" />
                                            </x-button>
                                            <x-button variant="danger" size="sm" wire:click="doDelete('{{ $item->id }}')" >
                                                <x-icon name="trash" class="size-4" />
                                            </x-button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                                        Tidak ada alamat
                                    </td>
                                </tr>
                            @endforelse
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-address' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="saveAddress" >
                Simpan
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="manage-contact" >
        <x-slot:title>Kelola Kontak Darurat</x-slot:title>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-input 
                    label="Nama Kontak" id="contactname" name="contactname"
                    type="text" placeholder="Masukkan nama kontak" 
                    autocomplete="off" wire:model="contactname"
                />
            </div>
            <div>
                <x-input 
                    label="Hubungan" id="contactrelation" name="contactrelation"
                    type="text" placeholder="Masukkan hubungan" 
                    autocomplete="off" wire:model="contactrelation"
                />
            </div>
            <div>
                <x-input 
                    label="Nomor Kontak" id="contactnumber" name="contactnumber"
                    type="text" placeholder="Masukkan nomor kontak" 
                    autocomplete="off" wire:model="contactnumber"
                />
            </div>
            <div>
                <x-select 
                    label="Status Kontak" id="contactstatus" name="contactstatus"
                    placeholder="Pilih status kontak" :options="$contactStatusArr"
                    wire:model="contactstatus" :selected="$contactstatus"
                />
            </div>
            <div class="col-span-2">
                <div class="border rounded-lg overflow-hidden border-gray-200">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nomor Telepon
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($contacts as $item)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $item->name }} ({{ $item->relation }})
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $item->phone }}
                                    </td>
                                    <td class="px-6 py-4 flex flex-row gap-2">
                                        @if ($item->status == '1')
                                            <x-badge variant="success" text="kontak utama" />
                                        @else
                                            <x-badge variant="danger" text="bukan kontak utama" />
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-row gap-1 flex-wrap" >
                                            <x-button variant="success" size="sm" wire:click="doEditContact('{{ $item->id }}')" >
                                                <x-icon name="pencil-square" class="size-4" />
                                            </x-button>
                                            <x-button variant="danger" size="sm" wire:click="doDeleteContact('{{ $item->id }}')" >
                                                <x-icon name="trash" class="size-4" />
                                            </x-button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                                        Tidak ada Kontak
                                    </td>
                                </tr>
                            @endforelse
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-contact' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="saveContact" >
                Simpan
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="manage-profile" >
        <x-slot:title>
            Kelola Profil
        </x-slot:title>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <x-input 
                    label="E-mail" id="email" name="email"
                    type="email" placeholder="Masukkan email" 
                    autocomplete="off" wire:model="email" :readonly="true"
                />
            </div>
            <div>
                <x-input 
                    label="Username" id="username" name="username"
                    type="text" placeholder="Masukkan username" 
                    autocomplete="off" wire:model="username"
                />
            </div>
            <div class="col-span-3">
                <x-spacer note="Data Profil" />
            </div>
            @if ($profile->role == 'pasien')    
                <div>
                    <x-input 
                        label="Nomor Rekam Medis" id="mrn" name="mrn"
                        type="text" placeholder="Masukkan nomor rekam medis" 
                        autocomplete="off" wire:model="mrn" :readonly="true"
                    />
                </div>
                <div>
                    <x-input 
                        label="NIK" id="nik" name="nik"
                        type="text" placeholder="Masukkan nik" 
                        autocomplete="off" wire:model="nik" :readonly="true"
                    />
                </div>
                <div>
                    <x-input 
                        label="Nama Lengkap" id="patientname" name="patientname"
                        type="text" placeholder="Masukkan nama lengkap" 
                        autocomplete="off" wire:model="patientname" 
                    />
                </div>
                <div>
                    <x-input 
                        label="Tanggal Lahir" id="birthdate" name="birthdate"
                        type="date" placeholder="Masukkan tanggal lahir" 
                        autocomplete="off" wire:model="birthdate" 
                    />
                </div>
                <div>
                    <x-select 
                        label="Status Gelar" id="title" name="title"
                        placeholder="Pilih status gelar" autocomplete="off"
                        :options="$titleArr" wire:model="title" :selected="$title"
                    />
                </div>
                <div>
                    <x-input 
                        label="Agama" id="religion" name="religion"
                        type="text" placeholder="Masukkan agama" 
                        autocomplete="off" wire:model="religion" 
                    />
                </div>
                <div>
                    <x-select 
                        label="Status Perkawinan" id="marital" name="marital"
                        placeholder="Pilih status perkawinan" autocomplete="off"
                        :options="$maritalArr" wire:model="marital" :selected="$marital"
                    />
                </div>
                <div>
                    <x-input 
                        label="Tingkat Pendidikan" id="levelEducation" name="levelEducation"
                        type="text" placeholder="Masukkan agama" 
                        autocomplete="off" wire:model="levelEducation" 
                    />
                </div>
                <div>
                    <x-select 
                        label="Jenis Kelamin" id="genderPatient" name="genderPatient"
                        placeholder="Pilih jenis kelamin" autocomplete="off"
                        :options="$genderArr" wire:model="genderPatient" :selected="$genderPatient"
                    />
                </div>
                <div>
                    <x-select 
                        label="Golongan Darah" id="bloodtype" name="bloodtype"
                        placeholder="Pilih jenis kelamin" autocomplete="off"
                        :options="$bloodtypeArr" wire:model="bloodtype" :selected="$bloodtype"
                    />
                </div>
                <div>
                    <x-input 
                        label="Nomor Telepon" id="patientphone" name="patientphone"
                        type="text" placeholder="Masukkan nomor telepon" 
                        autocomplete="off" wire:model="patientphone" 
                    />
                </div>
            @else
                <div>
                    <x-input 
                        label="Nama Lengkap" id="staffname" name="staffname"
                        type="text" placeholder="Masukkan nama lengkap" 
                        autocomplete="off" wire:model="staffname" 
                    />
                </div>
                <div>
                    <x-input 
                        label="Nomor Telepon" id="staffphone" name="staffphone"
                        type="text" placeholder="Masukkan nomor telepon" 
                        autocomplete="off" wire:model="staffphone" 
                    />
                </div>
                <div>
                    <x-input 
                        label="Nomor SIP" id="sip" name="sip"
                        type="text" placeholder="Masukkan spesialis" 
                        autocomplete="off" wire:model="sip" :readonly="true"
                    />
                </div>
                <div>
                    <x-input 
                        label="Spesialis" id="specialist" name="specialist"
                        type="text" placeholder="Masukkan spesialis" 
                        autocomplete="off" wire:model="specialist" :readonly="true"
                    />
                </div>
                <div>
                    <x-input 
                        label="Jabatan" id="position" name="position"
                        type="text" placeholder="Masukkan jabatan" 
                        autocomplete="off" wire:model="position" :readonly="true"
                    />
                </div>
                <div>
                    <x-input 
                        label="Departemen" id="department" name="department"
                        type="text" placeholder="Masukkan departemen" 
                        autocomplete="off" wire:model="department" :readonly="true"
                    />
                </div>
            @endif
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-profile' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="saveProfile" >
                Simpan
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="change-password" size="sm" >
        <x-slot:title>
            Ubah Password
        </x-slot:title>
        <div class="space-y-2">
            <div>
                <x-input 
                    type="password" id="password" name="password" 
                    autocomplete="off" wire:model="password" 
                    placeholder="Masukkan password baru"
                />
            </div>
            <div>
                <x-input 
                    type="password" id="password_confirmation" name="password_confirmation"
                    autocomplete="off" wire:model="password_confirmation" 
                    placeholder="Konfirmasi password baru"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'change-password' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="changePassword" >
                Simpan
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
