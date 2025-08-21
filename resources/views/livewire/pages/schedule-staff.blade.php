<div>
    @php
        $user = Auth::user();
    @endphp
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="bg-white dark:bg-gray-800 p-4 sm:p-4 md:p-5 rounded shadow-md my-6" >
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-xl font-bold space-x-4 mt-4 sm:mt-0" >Kelola Jadwal</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" >Kelola jadwal staff</p>
            </div>
            @if (in_array($user->role, ['admin']))
                <div class="flex items-center space-x-4 mt-4 sm:mt-0" >
                    <x-button wire:click="$dispatch('open-modal', { id: 'manage-schedule' })" size="sm" >
                        Tambah data baru
                    </x-button>
                </div>
            @endif
        </div>

        <div class="mb-4 inline-block w-3/12">
            <x-input 
                leadingIcon="magnifying-glass" type="text" id="search" 
                name="search" placeholder="Pencarian data jadwal..." 
                autocomplete="off" wire:model.live.debounce.500ms="search"
            />
        </div>

        <div class="relative overflow-x-auto shadow-md sm:rounded mb-4" >
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" >
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400" >
                    <tr>
                        <th scope="col" class="px-6 py-3" >Nama Staff</th>
                        <th scope="col" class="px-6 py-3" >Jadwal</th>
                        <th scope="col" class="px-6 py-3" >Tipe Jadwal</th>
                        <th scope="col" class="px-6 py-3 text-center" >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $item)
                        <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                            <td class="px-6 py-4" >
                                <span class="block font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $item->fullname }}
                                </span>
                                <div class="flex flex-row gap-1.5" >
                                    <x-badge variant="primary" :text="$item->role" />
                                    @if ($item->position)
                                        <x-badge variant="success" :text="$item->position" />
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4" >
                                <span class="block font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $item->date }}
                                </span>
                                <span class="font-light">
                                    {{ $item->start }} - {{ $item->end }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex flex-row gap-2" >
                                @if ($item->type == 'Libur')
                                    <x-badge variant="danger" :text="$item->type" />
                                @else
                                    <x-badge variant="success" :text="$item->type" />
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center" >
                                @if (in_array($user->role, ['admin']))
                                    <x-button variant="success" size="sm" wire:click="doEdit('{{ $item->id }}')" >
                                        <x-icon name="pencil-square" class="size-4" />
                                    </x-button>
                                    <x-button variant="danger" size="sm" wire:click="doConfirmDelete('{{ $item->id }}')" >
                                        <x-icon name="trash" class="size-4" />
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
        {{ $schedules->links() }}
    </div>
    <x-modal id="manage-schedule" size="sm" >
        <x-slot:title>Kelola data jadwal</x-slot:title>
        <div class="grid grid-cols-2 gap-3">
            <div class="col-span-2" >
                <x-select 
                    label="Pilih Staff" id="staff" name="staff" 
                    placeholder="Pilih staff" :options="$staffArr"
                    wire:model="staff" :selected="$staff"
                />
            </div>
            <div>
                <x-select 
                    label="Pilih Jenis Jadwal" id="typeSchedule" name="typeSchedule"
                    placeholder="Pilih Jenis" :options="$typeArr"
                    wire:model="typeSchedule" :selected="$typeSchedule"
                />
            </div>
            <div>
                @php
                    $date = \Carbon\Carbon::now();
                    $current = $date->format('Y-m-d');
                    $future = $date->addDays(14)->format('Y-m-d');
                @endphp
                <x-input 
                    label="Tanggal" id="dateSchedule" name="dateSchedule"
                    type="date" placeholder="Pilih tanggal jadwal" 
                    autocomplete="off" wire:model="dateSchedule"
                    :min="$current" :max="$future"
                />
            </div>
            <div>
                <x-input 
                    label="Waktu Mulai" id="startSchedule" name="startSchedule"
                    type="time" placeholder="Masukkan waktu mulai"
                    autocomplete="off" wire:model="startSchedule"
                />
            </div>
            <div>
                <x-input 
                    label="Waktu Selesai" id="endSchedule" name="endSchedule"
                    type="time" placeholder="Masukkan waktu selesai"
                    autocomplete="off" wire:model="endSchedule"
                />
            </div>
            <div class="col-span-2">
                <x-textarea 
                    label="Catatan" id="note" name="note"
                    placeholder="Masukkan catatan jadwal" rows="2"
                    wire:model="note"
                />
            </div>
        </div>
        <x-slot:footer>
            <x-button size="sm" variant="danger" wire:click="$dispatch('close-modal', { id: 'manage-schedule' })" >
                Batalkan
            </x-button>
            <x-button size="sm" variant="success" wire:click="save" >
                Simpan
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