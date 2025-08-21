<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\On;
use Livewire\Component;

class Profile extends Component
{
    public $selectedUser;
    public $selectedId;
    public $selectedAdr;
    public $selectedEmrg;

    public $address;
    public $statusAdr;
    public $typeAdr;

    public $contactname;
    public $contactrelation;
    public $contactnumber;
    public $contactstatus;

    public $email;
    public $username;
    public $mrn;
    public $nik;
    public $patientname;
    public $birthdate;
    public $title;
    public $religion;
    public $marital;
    public $levelEducation;
    public $genderPatient;
    public $bloodtype;
    public $patientphone;

    public $staffname;
    public $staffphone;
    public $sip;
    public $specialist;
    public $position;
    public $department;

    public $password;
    public $password_confirmation;

    public array $statusAdrArr = [];
    public array $typeAdrArr = [];
    public array $contactStatusArr = [];

    public array $titleArr = [];
    public array $maritalArr = [];
    public array $genderArr = [];
    public array $bloodtypeArr = [];

    public $addresses = [];
    public $contacts = [];

    public function mount() {
        $auth = Auth::user();
        $this->selectedUser = DB::table('users as usr')
            ->leftJoin('patients as ptn', 'ptn.userid', '=', 'usr.id')
            ->leftJoin('staff as stf', 'stf.userid', '=', 'usr.id')
            ->where('usr.id', '=', $auth->id)
            ->select(
                'ptn.id as patientid', 'usr.id as userid',
                'stf.id as staffid',
            )->first();
    }

    public function showAddress() {
        $auth = Auth::user();
        $this->statusAdrArr = [
            ['label' => 'Alamat Utama', 'value' => '1', 'disabled' => false],
            ['label' => 'Bukan Alamat Utama', 'value' => '0', 'disabled' => false],
        ];
        $this->typeAdrArr = [
            ['label' => 'KTP', 'value' => 'KTP', 'disabled' => false],
            ['label' => 'Domisili', 'value' => 'Domisili', 'disabled' => false],
            ['label' => 'Kerja', 'value' => 'Kerja', 'disabled' => false],
        ];

        $this->addresses = DB::table('patient_addresses as adr')
            ->leftJoin('patients as ptn', 'adr.patient_id', '=', 'ptn.id')
            ->leftJoin('users as usr', 'ptn.userid', '=', 'usr.id')
            ->where('usr.id', '=', $auth->id)
            ->select(
                'adr.jenis_alamat as type', 'adr.alamat as address', 
                'adr.id', 'adr.alamat_utama as status'
            )->get();

        $this->dispatch('open-modal', id: 'manage-address');
    }

    public function showContact() {
        $this->contactStatusArr = [
            ['label' => 'Kontak Utama', 'value' => '1', 'disabled' => false],
            ['label' => 'Bukan Kontak Utama', 'value' => '0', 'disabled' => false],
        ];

        $this->contacts = DB::table('emergency_contacts as emr')
            ->where('emr.patient_id', '=', $this->selectedUser->patientid)
            ->select(
                'emr.id', 'emr.nama_kontak as name', 'emr.hubungan as relation',
                'emr.nomor_telepon as phone', 'emr.kontak_utama as status',
            )->get();

        $this->dispatch('open-modal', id: 'manage-contact');
    }

    public function showProfile() {
        $auth = Auth::user();

        $queryProfile = DB::table('users as usr')
            ->leftJoin('patients as ptn', 'ptn.userid', '=', 'usr.id')
            ->leftJoin('staff as stf', 'stf.userid', '=', 'usr.id')
            ->where('usr.id', '=', $auth->id)
            ->select(
                'usr.id', 'usr.email', 'usr.email', 'usr.username',
                'ptn.nomor_rekam_medis as mrn', 'ptn.nama_lengkap as patientname',
                'ptn.tanggal_lahir as birthdate', 'ptn.gelar as title', 'ptn.nik',
                'ptn.agama as religion', 'ptn.status_perkawinan as marital',
                'ptn.tingkat_pendidikan as levelEducation', 'ptn.jenis_kelamin as gender',
                'ptn.golongan_darah as bloodtype', 'ptn.nomor_telepon as patientphone',
                'stf.nama_lengkap as staffname', 'stf.nomor_telepon as staffphone',
                'stf.nomor_sip as sip', 'stf.spesialis as specialist', 
                'stf.jabatan as position', 'stf.departemen as department',
            )->first();

        $this->email = $queryProfile->email;
        $this->username = $queryProfile->username;
        $this->mrn = reformatMedicalRecordNumber(optional($queryProfile)->mrn ?? '000000000000000');
        $this->nik = optional($queryProfile)->nik ?? '';
        $this->patientname = optional($queryProfile)->patientname ?? '';
        $this->birthdate = optional($queryProfile)->birthdate ?? '';
        $this->title = optional($queryProfile)->title ?? '';
        $this->religion = optional($queryProfile)->religion ?? '';
        $this->marital = optional($queryProfile)->marital ?? '';
        $this->levelEducation = optional($queryProfile)->levelEducation ?? '';
        $this->genderPatient = optional($queryProfile)->gender ?? '';
        $this->bloodtype = optional($queryProfile)->bloodtype ?? '';
        $this->patientphone = optional($queryProfile)->patientphone ?? '';

        $this->staffname = ($queryProfile->staffname && $queryProfile->staffname != '') ? $queryProfile->staffname : '';
        $this->staffphone = ($queryProfile->staffphone && $queryProfile->staffphone != '') ? $queryProfile->staffphone : '';
        $this->sip = ($queryProfile->sip && $queryProfile->sip != '') ? $queryProfile->sip : '-';
        $this->specialist = ($queryProfile->specialist && $queryProfile->specialist != '') ? $queryProfile->specialist : '-';
        $this->position = ($queryProfile->position && $queryProfile->position != '') ? $queryProfile->position : '-';
        $this->department = ($queryProfile->department && $queryProfile->department != '') ? $queryProfile->department : '';

        $this->titleArr = [
            ['label' => 'Tuan', 'value' => 'Tn', 'disabled' => false],
            ['label' => 'Nyonya', 'value' => 'Ny', 'disabled' => false],
            ['label' => 'Nona', 'value' => 'Nn', 'disabled' => false],
        ];
        $this->maritalArr = [
            ['label' => 'Belum Menikah', 'value' => 'Belum Menikah', 'disabled' => false],
            ['label' => 'Menikah', 'value' => 'Menikah', 'disabled' => false],
            ['label' => 'Cerai Hidup', 'value' => 'Cerai Hidup', 'disabled' => false],
            ['label' => 'Cerai Mati', 'value' => 'Cerai Mati', 'disabled' => false],
        ];
        $this->genderArr = [
            ['label' => 'Laki Laki', 'value' => 'L', 'disabled' => false],
            ['label' => 'Perempuan', 'value' => 'P', 'disabled' => false],
        ];
        $this->bloodtypeArr = [
            ['label' => 'A', 'value' => 'A', 'disabled' => false],
            ['label' => 'B', 'value' => 'B', 'disabled' => false],
            ['label' => 'AB', 'value' => 'AB', 'disabled' => false],
            ['label' => 'O', 'value' => 'O', 'disabled' => false],
            ['label' => 'Tidak diketahui', 'value' => 'Tidak diketahui', 'disabled' => false],
        ];

        $this->dispatch('open-modal', id: 'manage-profile');
    }

    public function doEditAddress($addressid) {
        $this->selectedId = $addressid;
        
        $queryAddress = DB::table('patient_addresses as adr')
            ->where('adr.id', '=', $addressid)
            ->select(
                'adr.jenis_alamat as type', 'adr.alamat as address',
                'adr.alamat_utama as status',
            )->first();

        $this->address = $queryAddress->address;
        $this->typeAdr = $queryAddress->type;
        $this->statusAdr = $queryAddress->status;
    }

    public function doEditContact($contactid) {
        $this->selectedId = $contactid;
        
        $queryContact = DB::table('emergency_contacts as emr')
            ->where('emr.id', '=', $contactid)
            ->select(
                'emr.nama_kontak as name', 'emr.hubungan as relation',
                'emr.nomor_telepon as phone', 'emr.kontak_utama as status',
            )->first();

        $this->contactname = $queryContact->name;
        $this->contactrelation = $queryContact->relation;
        $this->contactnumber = $queryContact->phone;
        $this->contactstatus = $queryContact->status;
    }

    public function saveAddress() {
        $this->validate([
            'address' => 'required',
            'statusAdr' => 'required',
            'typeAdr' => 'required',
        ]);

        if ($this->selectedId) {
            $this->updateAddress();
        } else {
            $this->storeAddress();
        }
    }

    public function saveContact() {
        $this->validate([
            'contactname' => 'required',
            'contactrelation' => 'required',
            'contactnumber' => 'required|numeric|digits_between:12,15',
            'contactstatus' => 'required'
        ]);

        if ($this->selectedId) {
            $this->updateContact();
        } else {
            $this->storeContact();
        }
    }

    private function storeAddress() {
        $queryAddress = DB::table('patient_addresses as adr')
            ->where('adr.patient_id', '=', $this->selectedUser->patientid)
            ->get()->count();

        if($queryAddress >= 3) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Data alamat Anda sudah mencapai batas, maksimal 3 alamat'
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('patient_addresses')
                ->insert([
                    'patient_id' => $this->selectedUser->patientid,
                    'jenis_alamat' => $this->typeAdr,
                    'alamat' => $this->address,
                    'kelurahan' => '-',
                    'kecamatan' => '-',
                    'kota' => '-',
                    'propinsi' => '-',
                    'kodepos' => '-',
                    'alamat_utama' => $this->statusAdr,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-address');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    private function storeContact() {
        $queryContact = DB::table('emergency_contacts as emr')
            ->where('emr.patient_id', '=', $this->selectedUser->patientid)
            ->get()->count();

        if($queryContact >= 3) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Data kontak Anda sudah mencapai batas, maksimal 3 kontak darurat'
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('emergency_contacts')
                ->insert([
                    'patient_id' => $this->selectedUser->patientid,
                    'nama_kontak' => $this->contactname,
                    'hubungan' => $this->contactrelation,
                    'nomor_telepon' => $this->contactnumber,
                    'kontak_utama' => $this->contactstatus,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-contact');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    private function updateAddress() {
        DB::beginTransaction();
        try {
            DB::table('patient_addresses')
                ->where('id', '=', $this->selectedId)
                ->update([
                    'jenis_alamat' => $this->typeAdr,
                    'alamat' => $this->address,
                    'alamat_utama' => $this->statusAdr,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-address');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah data'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    private function updateContact() {
        DB::beginTransaction();
        try {
            DB::table('emergency_contacts')
                ->where('id', '=', $this->selectedId)
                ->update([
                    'nama_kontak' => $this->contactname,
                    'hubungan' => $this->contactrelation,
                    'nomor_telepon' => $this->contactnumber,
                    'kontak_utama' => $this->contactstatus,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-contact');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah data'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function doDelete($addressid) {
        $queryAddress = DB::table('patient_addresses as adr')
            ->where('adr.patient_id', '=', $this->selectedUser->patientid)
            ->get()->count();

        if ($queryAddress <= 1) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Data alamat Anda hanya 1, minimal memiliki data alamat 1',
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('patient_addresses')
                ->where('id', '=', $addressid)
                ->delete();

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-address');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menghapus data alamat',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function doDeleteContact($contactid) {
        $queryContact = DB::table('emergency_contacts as emr')
            ->where('emr.patient_id', '=', $this->selectedUser->patientid)
            ->get()->count();

        if ($queryContact <= 1) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Data kontak darurat Anda hanya 1, minimal memiliki data kontak darurat 1',
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('emergency_contacts')
                ->where('id', '=', $contactid)
                ->delete();

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-contact');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menghapus data kontak',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function saveProfile() {
        $auth = Auth::user();
        $validation = $auth->role == 'pasien'
            ? [
                'patientname' => 'required|min:5|max:100',
                'birthdate' => 'required',
                'title' => 'required',
                'religion' => 'required|min:4|max:50',
                'marital' => 'required',
                'levelEducation' => 'required',
                'genderPatient' => 'required',
                'bloodtype' => 'required',
                'patientphone' => 'required|numeric|digits_between:12,15',
            ]
            : [
                'staffname' => 'required|min:5|max:100',
                'staffphone' => 'required|numeric|digits_between:12,15',
            ];

        $this->validate($validation);

        DB::beginTransaction();
        try {
            DB::table('users')
                ->where('id', '=', $this->selectedUser->userid)
                ->update([
                    'username' => $this->username,
                ]);

            if ($auth->role == 'pasien') {
                // pasien
                DB::table('patients')
                    ->where('id', '=', $this->selectedUser->patientid)
                    ->update([
                        'nama_lengkap' => $this->patientname,
                        'tanggal_lahir' => $this->birthdate,
                        'gelar' => $this->title,
                        'agama' => $this->religion,
                        'status_perkawinan' => $this->marital,
                        'tingkat_pendidikan' => $this->levelEducation,
                        'jenis_kelamin' => $this->genderPatient,
                        'golongan_darah' => $this->bloodtype,
                        'nomor_telepon' => $this->patientphone,
                    ]);
            } else {
                // staff
                DB::table('staff')
                    ->where('id', '=', $this->selectedUser->userid)
                    ->update([
                        'nama_lengkap' => $this->staffname,
                        'nomor_telepon' => $this->staffphone,
                    ]);
            }

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-profile');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah data!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function changePassword() {
        $this->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        DB::beginTransaction();
        try {
            DB::table('users')
                ->where('id', '=', $this->selectedUser->userid)
                ->update([
                    'password' => Hash::make($this->password),
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'change-password');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah password!'
            ]);

            sleep(3);
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            return redirect('/login');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    #[On('close-modal')]
    public function resetForm() {
        $this->selectedId = null;

        $this->address = '';
        $this->statusAdr = '';
        $this->typeAdr = '';

        $this->contactname = '';
        $this->contactrelation = '';
        $this->contactnumber = '';
        $this->contactstatus = '';

        $this->email = '';
        $this->username = '';
        $this->mrn = '';
        $this->patientname = '';
        $this->birthdate = '';
        $this->title = '';
        $this->religion = '';
        $this->marital = '';
        $this->levelEducation = '';
        $this->genderPatient = '';
        $this->bloodtype = '';
        $this->patientphone = '';

        $this->staffname = '';
        $this->staffphone = '';
        $this->sip = '';
        $this->specialist = '';
        $this->position = '';
        $this->department = '';

        $this->password = '';
        $this->password_confirmation = '';

        $this->statusAdrArr = [];
        $this->typeAdrArr = [];
        $this->contactStatusArr = [];

        $this->titleArr = [];
        $this->maritalArr = [];
        $this->genderArr = [];
        $this->bloodtypeArr = [];

        $this->addresses = [];
        $this->contacts = [];
    }

    public function render() {
        $auth = Auth::user();

        if ($this->selectedUser->patientid) {
            $this->selectedAdr = DB::table('patient_addresses')
                ->where('patient_id', '=', $this->selectedUser->patientid)
                ->orderBy('alamat_utama', 'desc')->orderBy('updated_at', 'desc')
                ->select(
                    'alamat as address'
                )->first();

            $this->selectedEmrg = DB::table('emergency_contacts')
                    ->where('patient_id', '=', $this->selectedUser->patientid)
                    ->orderBy('kontak_utama', 'desc')->orderBy('updated_at', 'desc')
                    ->select(
                        'nama_kontak as emrname', 'hubungan as emrrelation',
                        'nomor_telepon as emrphone',
                    )->first();
        }

        $profile = DB::table('users as usr')
            ->leftJoin('staff as stf', 'stf.userid', '=', 'usr.id')
            ->leftJoin('patients as ptn', 'ptn.userid', '=', 'usr.id')
            ->where('usr.id', '=', $auth->id)
            ->select(
                'usr.id', 'stf.id as staffid', 'ptn.id as patientid',
                'usr.username', 'usr.email', 'usr.role',
                'stf.nama_lengkap as staffname', 'stf.nomor_sip as sip', 
                'stf.spesialis as specialist', 'stf.jabatan as position',
                'stf.departemen as department', 'stf.nomor_telepon as staffphone',
                'stf.status_aktif as staffstatus',
                'ptn.nomor_rekam_medis as mrn', 'ptn.nik', 'ptn.nama_lengkap as patientname',
                'ptn.tanggal_lahir as birthdate', 'ptn.gelar as title',
                'ptn.agama as religion', 'ptn.status_perkawinan as marital',
                'ptn.tingkat_pendidikan as levelEducation', 'ptn.jenis_kelamin as gender',
                'ptn.golongan_darah as bloodtype', 'ptn.nomor_telepon as patientphone',
                'ptn.status_aktif as patientstatus',
            )->first();

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Profil']],
            'profile' => $profile,
        ];

        return view('livewire.pages.profile', $data);
    }
}
