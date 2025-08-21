<div>
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="grid grid-cols-2 gap-2 my-6">
        <div>
            <div class="bg-white p-3 rounded shadow">
                <h6 class="font-medium text-lg border-b border-gray-300 pb-1" >
                    Dokumen Header
                </h6>
                <div class="space-y-2 mt-2">
                    <div class="grid grid-cols-2 gap-2">
                        <div class="col-span-2" >
                            <x-input 
                                label="Nama Klinik" name="clinic" id="clinic"
                                type="text" placeholder="Masukkan nama klinik" 
                                autocomplete="off" wire:model="clinic"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Kontak Klinik" name="contact" id="contact"
                                type="text" placeholder="Masukkan kontak klinik" 
                                autocomplete="off" wire:model="contact"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="E-mail Klinik" name="email" id="email"
                                type="email" placeholder="Masukkan email klinik" 
                                autocomplete="off" wire:model="email"
                            />
                        </div>
                        <div class="col-span-2">
                            <x-textarea 
                                label="Alamat Klinik" name="address" id="address"
                                placeholder="Masukkan alamat klinik" rows="2"
                                autocomplete="off" wire:model="address"
                            />
                        </div>
                    </div>
                    <div class="flex flex-row justify-end gap-2 border-t border-gray-300 pt-2">
                        <x-button size="sm" wire:click="save" >
                            Simpan
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
