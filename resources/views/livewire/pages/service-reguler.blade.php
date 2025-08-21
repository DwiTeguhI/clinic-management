<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    @if (!$patient)    
        <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded my-6">
            <div class="mb-4 inline-block w-3/12">
                <x-input 
                    type="text" id="search" name="search" leadingIcon="magnifying-glass"
                    placeholder="Cari data pasien"
                    autocomplete="off" wire:model.live.debounce.500ms="search"
                />
            </div>
            <div class="relative overflow-x-auto shadow-md sm:rounded">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="w-10 px-6 py-3" >No</th>
                            <th scope="col" class="px-6 py-3" >Pasien</th>
                            <th scope="col" class="w-40 px-6 py-3" >Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients as $item)
                            <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-medium block" >{{ $item->fullname }}</span>
                                    <span class="font-light text-gray-400">{{ $item->mrn }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <x-button variant="success" size="sm" wire:click="choosed('{{ $item->id }}')" >
                                            Pilih Pasien
                                    </x-button>
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" >
                                <td colspan="3" class="px-6 py-4 text-center" >
                                    <h3 class="font-medium text-gray-900 mb-2">Data tidak ditemukan</h3>
                                    <p class="text-gray-500 text-sm">Data yang anda cari tidak ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    @if ($patient)
        <div class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded my-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div class="flex flex-col gap-3" >
                    <div class="w-full bg-white rounded shadow p-4">
                        <div class="inline-block mb-2" >
                            <x-badge variant="success" :text="reformatMedicalRecordNumber(optional($patient)->mrn ?? '000000')" />
                        </div>
                        <div class="flex items-center mb-2">
                            <x-icon name="user" class="w-4 h-4 text-gray-400 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block">
                                    Nama Lengkap
                                </span>
                                <span class="text-sm font-medium text-gray-800">
                                    {{ optional($patient)->fullname ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center mb-2">
                            <x-icon name="finger-print" class="w-4 h-4 text-gray-400 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block">
                                    Jenis Kelamin
                                </span>
                                <span class="text-sm font-medium text-gray-800">
                                    {{ (optional($patient)->gender ?? 'L') == 'L' ? 'Laki Laki' : 'Perempuan' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center mb-2">
                            <x-icon name="book-open" class="w-4 h-4 text-gray-400 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block">
                                    Golongan Darah
                                </span>
                                <span class="text-sm font-medium text-gray-800">
                                    {{ optional($patient)->bloodtype ?? 'O' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="w-full bg-white rounded shadow p-4 space-y-4">
                        <div class="flex items-start mb-2">
                            <x-icon name="exclamation-triangle" class="w-4 h-4 text-gray-400 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block">
                                    Riwayat Penyakit
                                </span>
                                <span class="text-sm font-medium text-gray-800">
                                    {{ optional($lastMedical)->currentIllness ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-start mb-2">
                            <x-icon name="exclamation-triangle" class="w-4 h-4 text-gray-400 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block">
                                    Riwayat Penyakit Keluarga
                                </span>
                                <span class="text-sm font-medium text-gray-800">
                                    {{ optional($lastMedical)->familyDisease ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-start mb-2">
                            <x-icon name="exclamation-triangle" class="w-4 h-4 text-red-300 mr-3" />
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">
                                    Alergi
                                </span>
                                <div class="flex flex-row flex-wrap gap-1" >
                                    @if ((optional($patient)->allergies ?? '') != '')
                                        <x-badge variant="danger" :text="$patient->allergies" />
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-3">
                    <h3 class="font-medium text-lg mb-2">Kunjungan</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-2">
                        <div>
                            <x-input 
                                label="Nomor Antrian" id="queueNumber" name="queueNumber" 
                                type="text" placeholder="Masukkan nomor antiran pasien" 
                                wire:model="queueNumber" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-select 
                                label="Jenis Registrasi" id="registrationType" name="registrationType"
                                placeholder="Pilih Jenis Registrasi"
                                wire:model="registrationType" :options="$registrationTypes"
                            />
                        </div>
                        <div>
                            <x-select 
                                label="Kedatangan" id="arrivalType" name="arrivalType"
                                placeholder="Pilih Kedatangan"
                                wire:model="arrivalType" :options="$arrivalTypes"
                            />
                        </div>
                        <div>
                            <x-select 
                                label="Status Kedatangan" id="arrivalStatus" name="arrivalStatus"
                                placeholder="Pilih Status Kedatangan"
                                wire:model="arrivalStatus" :options="$arrivalStatusArr"
                            />
                        </div>
                        <div>
                            <x-select 
                                label="Departemen" id="department" name="department"
                                placeholder="Pilih Departemen"
                                wire:model="department" :options="$departments"
                            />
                        </div>
                    </div>
                    <h3 class="font-medium text-lg mb-2">Riwayat Penyakit</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-2">
                        <div>
                            <x-textarea 
                                label="Keluhan Utama" id="maincomplaint" name="maincomplaint" placeholder="Masukkan keluhan utama pasien" rows="2"
                                wire:model="maincomplaint"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Riwayat Penyakit Sekarang" id="currentIllness" name="currentIllness" placeholder="Masukkan riwayat penyakit pasien" rows="2"
                                wire:model="currentIllness"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Riwayat Penyakit Dahulu" id="pastIllness" name="pastIllness" placeholder="Masukkan riwayat penyakit pasien" rows="2"
                                wire:model="pastIllness"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Riwayat Penyakit Keluarga" id="familyDisease" name="familyDisease" placeholder="Masukkan riwayat penyakit keluarga pasien" rows="2"
                                wire:model="familyDisease"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Riwayat Penyakit Sosial" id="socialIllness" name="socialIllness" placeholder="Masukkan riwayat penyakit sosial" rows="2"
                                wire:model="socialIllness"
                            />
                        </div>
                        <div>
                            <x-textarea 
                                label="Riwayat Alergi" id="allergies" name="allergies" placeholder="Masukkan riwayat alergi pasien" rows="2"
                                wire:model="allergies"
                            />
                        </div>
                    </div>
                    <h3 class="font-medium text-lg mb-2">Tanda Vital</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-2">
                        <div>
                            <x-input 
                                label="Tekanan Darah Sistole" type="number" 
                                id="sistoleBloodPress" name="sistoleBloodPress" 
                                placeholder="Masukkan tekanan darah sistole"
                                wire:model="sistoleBloodPress" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Tekanan Darah Diastole" type="number" 
                                id="diastoleBloodPress" name="diastoleBloodPress" 
                                placeholder="Masukkan tekanan darah diastole"
                                wire:model="diastoleBloodPress" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Nadi" type="number" 
                                id="pulse" name="pulse" 
                                placeholder="Masukkan nadi"
                                wire:model="pulse" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Pernapasan" type="number" 
                                id="breathing" name="breathing" 
                                placeholder="Masukkan pernapasan"
                                wire:model="breathing" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Suhu Badan" type="number" 
                                id="bodyTemperature" name="bodyTemperature" 
                                placeholder="Masukkan suhu badan"
                                wire:model="bodyTemperature" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Saturasi Oksigen" type="number" 
                                id="oxygenSaturation" name="oxygenSaturation" 
                                placeholder="Masukkan saturasi oksigen"
                                wire:model="oxygenSaturation" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Berat Badan" type="number" 
                                id="weight" name="weight" 
                                placeholder="Masukkan berat badan"
                                wire:model="weight" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Tinggi Badan" type="number" 
                                id="height" name="height" 
                                placeholder="Masukkan tekanan darah sistole"
                                wire:model="height" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="BMI" type="number" 
                                id="bmi" name="bmi" 
                                placeholder="Masukkan bmi"
                                wire:model="bmi" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Skala Nyeri" type="number" 
                                id="painScale" name="painScale" 
                                placeholder="Masukkan skala nyeri"
                                wire:model="painScale" autocomplete="off"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Tingkat Kesadaran" type="text" 
                                id="consciousness" name="consciousness" 
                                placeholder="Masukkan tekanan darah sistole"
                                wire:model="consciousness" autocomplete="off"
                            />
                        </div>
                    </div>
                    <h3 class="font-medium text-lg mb-2">Diagnosa</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-2">
                        <div>
                            <x-select 
                                label="Jenis Diagnosa" id="diagnosaType" name="diagnosaType"
                                placeholder="Pilih Jenis Diagnosa"
                                wire:model="diagnosaType" :options="$diagnosaTypes"
                            />
                        </div>
                        <div>
                            <x-select 
                                label="Hasil Diagnosa" id="diagnosaResult" name="diagnosaResult"
                                placeholder="Pilih Hasil Diagnosa"
                                wire:model="diagnosaResult" :options="$diagnosaResults"
                            />
                        </div>
                        <div class="md:col-span-3">
                            <x-textarea 
                                label="Detil Diagnosa" id="diagnosaDetail" name="diagnosaDetail"
                                placeholder="Masukkan detail hasil diagnosa" 
                                wire:model="diagnosaDetail"
                            />
                        </div>
                    </div>
                    <div class="flex flex-row justify-end">
                        <x-button variant="danger" size="sm" wire:click="generate" >
                            Buat Hasil
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
