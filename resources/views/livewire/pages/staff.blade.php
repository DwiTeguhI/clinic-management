<div>
    @php
        $user = Auth::user();
    @endphp
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Kelola Data Staff</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Kelola data staff untuk klinik</p>
            </div>
            @if (in_array($user->role, ['owner']))
                <div class="flex items-center space-x-4 mt-4 sm:mt-0" >
                    <x-button wire:click="$dispatch('open-modal', { id: 'manage-data' })" size="sm" >
                        Tambah data baru
                    </x-button>
                </div>
            @endif
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data staff ..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Staff</th>
                        <th scope="col" class="px-6 py-3" >Email/Username</th>
                        <th scope="col" class="px-6 py-3" >Nomor Telepon</th>
                        <th scope="col" class="px-6 py-3" >Jabatan/Spesialis</th>
                        <th scope="col" class="px-6 py-3" >Status</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white" >
                                <span class="block" >{{ $item->nama_lengkap }}</span>
                                <span class="font-light text-gray-300" >{{ $item->nomor_sip }}</span>
                            </th>
                            <td class="px-6 py-4" >
                                <span class="block" >{{ $item->email }}</span>
                                <span class="font-light text-gray-400" >{{ $item->username }}</span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $item->nomor_telepon }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-row gap-1">
                                    <x-badge variant="success" :text="$item->role" />
                                    @if ($item->departemen)
                                        <x-badge variant="warning" :text="$item->departemen" />
                                    @endif
                                    @if ($item->spesialis)
                                        <x-badge variant="primary" :text="$item->spesialis" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                <div class="flex flex-row gap-2">
                                    @if ($item->status_aktif == 0)
                                        <x-badge variant="danger" text="Tidak Aktif" />
                                    @elseif ($item->status_aktif == 1)
                                        <x-badge variant="success" text="Aktif" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center" >
                                @if (in_array($user->role, ['owner']))
                                    <x-button variant="success" size="sm" wire:click="doEdit('{{ $item->id }}')" >
                                        <x-icon name="pencil-square" class="size-4" />
                                    </x-button>
                                    <x-button variant="danger" size="sm" wire:click="doConfirmDelete('{{ $item->id }}')" >
                                        <x-icon name="trash" class="size-4" />
                                    </x-button>
                                    <x-button variant="warning" size="sm" wire:click="doShowChangePassword('{{ $item->id }}')" >
                                        <x-icon name="lock" class="size-4" />
                                    </x-button>
                                @endif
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

        {{ $users->links() }}
    </div>

    <x-modal id="manage-data" >
        <x-slot:title>Kelola data staff</x-slot:title>
        <div class="grid grid-cols-3 gap-3 pb-3 mb-3 border-b border-gray-200">
            <div>
                <x-input 
                    label="Username" type="text" id="username" name="username" 
                    placeholder="Masukkan username staff" autocomplete="off"
                    wire:model="username"
                />
            </div>
            <div>
                <x-input 
                    label="Email" type="email" id="email" name="email" 
                    placeholder="Masukkan email staff" autocomplete="off"
                    wire:model="email" :disabled="$selectedId != null"
                />
            </div>
            @if ($selectedId == null)
                <div>
                    <x-input 
                        label="Password" type="password" id="password" name="password" 
                        placeholder="Masukkan password staff" autocomplete="off"
                        wire:model="password"
                    />
                </div>
            @endif
        </div>
        <div class="grid grid-cols-3 gap-3 pb-3 mb-3 border-b border-gray-200">
            <div>
                <x-input 
                    label="Nama Lengkap" type="text" id="fullname" name="fullname" 
                    placeholder="Masukkan nama lengkap staff" autocomplete="off"
                    wire:model="fullname"
                />
            </div>
            <div>
                <x-input 
                    label="Nomor Telepon" type="string" id="phonenumber" name="phonenumber" 
                    placeholder="Masukkan nomor telepon staff" autocomplete="off"
                    wire:model="phonenumber"
                />
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3 pb-3 mb-3 border-b border-gray-200">
            <div>
                <x-input 
                    label="Nomor SIP" type="text" id="sipNumber" name="sipNumber" 
                    placeholder="Masukkan nomor SIP staff" autocomplete="off"
                    wire:model="sipNumber"
                />
            </div>
            <div>
                <x-input 
                    label="Spesialis" type="text" id="specialist" name="specialist" 
                    placeholder="Masukkan spesialis staff" autocomplete="off"
                    wire:model="specialist"
                />
            </div>
            <div>
                <x-input 
                    label="Jabatan" type="text" id="position" name="position" 
                    placeholder="Masukkan jabatan staff" autocomplete="off"
                    wire:model="position"
                />
            </div>
            <div>
                <x-select 
                    label="Departemen" id="department" name="department" placeholder="Pilih Departemen"
                    :selected="$department" wire:model="department" :options="$departments"
                />
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <x-select 
                    label="Role Staff" id="role" name="role" placeholder="Pilih Role"
                    :selected="$role" wire:model="role" :options="$roleArr"
                />
            </div>
            <div>
                <x-select 
                    label="Status User" id="isActive" name="isActive" placeholder="Pilih Status"
                    :selected="$isActive" wire:model="isActive" :options="$statusArr"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-data' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="save" >
                Simpan
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="change-password" size="sm">
        <x-slot:title>Ubah Password</x-slot:title>
        <div class="space-y-2" >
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
            <x-button size="sm" variant="success" wire:click="doUpdatePassword" >
                Ubah Password
            </x-button>
        </x-slot:footer>
    </x-modal>
    <x-modal id="confirm-delete" size="sm" >
        <x-slot:title>Konfirmasi</x-slot:title>
        <div class="space-y-3" >
            <p class="w-full text-center text-sm text-gray-800 dark:text-white" >Apakah Anda yakin untuk menghapus data ini ?</p>
        </div>
        <x-slot:footer>
            <x-button wire:click="doDestroy" size="sm" variant="danger" >Lanjutkan</x-button>
        </x-slot:footer>
    </x-modal>
</div>
