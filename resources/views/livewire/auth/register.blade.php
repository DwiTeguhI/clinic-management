<div class="flex flex-col items-center justify-center px-6 py-8 mx-auto">
    <a href="javascript:void(0)" class="flex items-center gap-2 mb-6 text-2xl font-semibold text-gray-900 dark:text-white" >
        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600">
            <x-icon name="heart" class="w-6 h-6 text-white" />
        </div>
        Clinic & Homecare
    </a>
    <div class="w-full bg-white rounded-lg shadow-lg dark:border md:mt-0 sm:max-w-2xl xl:p-0 dark:bg-gray-800 dark:border-gray-700" >
        <div class="p-6 space-y-4 sm:p-8" >
            <div>
                <h1 class="text-lg font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white" >
                    Registrasi Data
                </h1>
                <span class="text-sm font-light text-gray-400 md:text-md">
                    Daftarkan data Anda untuk menikmati layanan Homecare
                </span>
            </div>
            <form class="grid grid-cols-4 gap-3" wire:submit="save">
                <div class="col-span-3" >
                    <x-input 
                        label="Nomor Rekam Medis" id="mrn" name="mrn"
                        type="text" placeholder="Masukkan nomor rekam medis"
                        autocomplete="off" wire:model="mrn" helpText="*jika sudah memiliki nomor rekam medis dari clinic bisa ditambahkan"
                    />
                </div>
                <div class="col-span-4 flex flex-col" >
                    <x-button type="button" size="sm" wire:click="checkPatient" >
                        Cek Nomor Rekam Medis
                    </x-button>
                </div>
                <div class="col-span-4">
                    <x-spacer note="atau mendaftar dari awal" />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Username" id="username" name="username"
                        type="text" placeholder="Masukkan username"
                        autocomplete="off" wire:model="username"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="E-Mail" id="email" name="email"
                        type="email" placeholder="Masukkan email"
                        autocomplete="off" wire:model="email"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Password" id="password" name="password"
                        type="password" placeholder="Masukkan password"
                        autocomplete="off" wire:model="password"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Konfirmasi Password" id="confirmPassword" name="confirmPassword"
                        type="password" placeholder="Masukkan konfirmasi password"
                        autocomplete="off" wire:model="confirmPassword"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="NIK" id="nik" name="nik"
                        type="text" placeholder="Masukkan nik"
                        autocomplete="off" wire:model="nik"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Nama Lengkap" id="fullname" name="fullname"
                        type="text" placeholder="Masukkan nama"
                        autocomplete="off" wire:model="fullname"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Tanggal Lahir" id="birthdate" name="birthdate"
                        type="date" placeholder="Masukkan tanggal lahir"
                        autocomplete="off" wire:model="birthdate"
                    />
                </div>
                <div class="col-span-2" >
                    <x-select 
                        label="Gelar" id="title" name="title"
                        placeholder="Pilih satus gelar" :options="$titleArr"
                        wire:model="title"
                    />
                </div>
                <div class="col-span-2" >
                    <x-select 
                        label="Jenis Kelamin" id="gender" name="gender"
                        placeholder="Pilih jenis kelamin" :options="$genderArr"
                        wire:model="gender"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Agama" id="religion" name="religion"
                        type="text" placeholder="Masukkan agama"
                        autocomplete="off" wire:model="religion"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Tingkat Pendidikan" id="levelOfEducation" name="levelOfEducation"
                        type="text" placeholder="Masukkan tingkat pendidikan"
                        autocomplete="off" wire:model="levelOfEducation"
                    />
                </div>
                <div class="col-span-2" >
                    <x-select 
                        label="Status Perkawinan" id="marital" name="marital"
                        placeholder="Pilih satus" :options="$maritalArr"
                        wire:model="marital"
                    />
                </div>
                <div class="col-span-2" >
                    <x-select 
                        label="Golongan Darah" id="bloodType" name="bloodType"
                        placeholder="Pilih golongan darah" :options="$bloodTypeArr"
                        wire:model="bloodType"
                    />
                </div>
                <div class="col-span-2" >
                    <x-input 
                        label="Nomor Telepon" id="phone" name="phone"
                        type="text" placeholder="Masukkan nomor telepon"
                        autocomplete="off" wire:model="phone"
                    />
                </div>
                <div class="col-span-4" >
                    <x-textarea
                        label="Alamat Lengkap" id="address" name="address"
                        placeholder="Masukkan alamat lengkap" row="3"
                        autocomplete="off" wire:model="address"
                    />
                </div>
                <div class="col-span-4 flex flex-col" >
                    <x-button type="submit" size="sm" >
                        Daftarkan
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>
