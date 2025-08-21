<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Patient extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedId = null;

    public $selectedItem;
    public $selectedAddress;
    public $selectedEmrgContact;

    public string $selectedName = '';
    public string $selectedMRN = '';

    public function doShowDetail($patientid) {
        $this->selectedId = $patientid;

        $this->selectedItem = DB::table('patients as usr')
            ->where('id', '=', $this->selectedId)
            ->select(
                'usr.nomor_rekam_medis as medicalrecord',
                'usr.nama_lengkap as fullname', 'usr.tanggal_lahir as birthdate',
                'usr.jenis_kelamin as gender', 'usr.nomor_telepon as phonenumber',
                'usr.email', 'usr.golongan_darah as bloodtype'
            )->first();

        $this->selectedAddress = DB::table('patient_addresses as addr')
                ->where('patient_id', '=', $this->selectedId)
                ->orderBy('alamat_utama', 'asc')->orderBy('created_at', 'desc')
                ->select('addr.alamat as address')->first();

        $this->selectedEmrgContact = DB::table('emergency_contacts as emr')
                ->where('patient_id', '=', $this->selectedId)
                ->orderBy('kontak_utama', 'asc')->orderBy('created_at', 'desc')
                ->select(
                    'emr.nama_kontak as name', 'emr.hubungan as relation',
                    'emr.nomor_telepon as phonenumber'
                )->first();

        $this->selectedName = $this->selectedItem->fullname;
        $this->selectedMRN = $this->selectedItem->medicalrecord;

        $this->dispatch('open-modal', id: 'detail-patient');
    }

    #[On('close-modal')]
    public function doResetForm() {
        $this->resetForm();
    }

    private function resetForm() {
        $this->selectedId = null;

        $this->selectedItem = null;
        $this->selectedAddress = null;
        $this->selectedEmrgContact = null;
        $this->selectedName = '';
        $this->selectedMRN = '';
    }

    public function render() {
        $patients = DB::table('patients as usr');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $patients = $patients->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(usr.nama_lengkap) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(usr.nomor_rekam_medis) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(usr.email) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(usr.nomor_telepon) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(usr.nik) LIKE ?', ["%$insearch%"]);
            });
        }

        $patients = $patients->select(
                'usr.id', 'usr.nomor_rekam_medis as medicalrecord', 'usr.nik',
                'usr.nama_lengkap as fullname', 'usr.tanggal_lahir as birthdate',
                'usr.jenis_kelamin as gender', 'usr.nomor_telepon as phonenumber',
                'usr.email', 'usr.status_aktif as status'
            )->paginate(5);

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Data Pasien']],
            'patients' => $patients,
        ];

        return view('livewire.pages.patient' , $data);
    }
}
