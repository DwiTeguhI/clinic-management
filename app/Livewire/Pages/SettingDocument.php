<?php

namespace App\Livewire\Pages;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SettingDocument extends Component
{
    public $selectedSetting;

    public $clinic;
    public $contact;
    public $email;
    public $address;

    public function save() {
        $this->validate([
            'clinic' => 'required|max:50',
            'contact' => 'required|numeric|digits_between:12,15',
            'email' => 'required|email|max:50',
            'address' => 'required|max:100',
        ]);

        DB::beginTransaction();
        try {
            if ($this->selectedSetting) {
                DB::table('setting_document')
                    ->where('id', '=', $this->selectedSetting->id)
                    ->update([
                        'doc_info1' => $this->clinic,
                        'doc_info2' => $this->contact,
                        'doc_info3' => $this->email,
                        'doc_info4' => $this->address,
                    ]);
            } else {
                DB::table('setting_document')
                    ->insert([
                        'type' => 'medical-history',
                        'doc_info1' => $this->clinic,
                        'doc_info2' => $this->contact,
                        'doc_info3' => $this->email,
                        'doc_info4' => $this->address
                    ]);
            }

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menyimpan pengaturan dokumen rekam medis',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function render() {
        $querySetting = DB::table('setting_document')
            ->where('type', '=', 'medical-history')
            ->select(
                'id', 'doc_info1 as clinic',
                'doc_info2 as contact', 'doc_info3 as email',
                'doc_info4 as address',
            )->first();

        $this->clinic = optional($querySetting)->clinic ?? '';
        $this->contact = optional($querySetting)->contact ?? '';
        $this->email = optional($querySetting)->email ?? '';
        $this->address = optional($querySetting)->address ?? '';

        $this->selectedSetting = $querySetting;

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Pengaturan Dokumen Rekam Medis']],
        ];

        return view('livewire.pages.setting-document', $data);
    }
}
