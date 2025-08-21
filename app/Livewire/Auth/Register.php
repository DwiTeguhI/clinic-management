<?php

namespace App\Livewire\Auth;

use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{

    public $selectedPatient;

    public $mrn;
    public $username;
    public $email;
    public $password;
    public $confirmPassword;

    public $nik;
    public $fullname;
    public $birthdate;
    public $title;
    public $gender;
    public $religion;
    public $levelOfEducation;
    public $marital;
    public $bloodType;
    public $phone;
    public $address;

    public $titleArr = [];
    public $genderArr = [];
    public $maritalArr = [];
    public $bloodTypeArr = [];

    public function mount() {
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

        $this->bloodTypeArr = [
            ['label' => 'A', 'value' => 'A', 'disabled' => false],
            ['label' => 'B', 'value' => 'B', 'disabled' => false],
            ['label' => 'AB', 'value' => 'AB', 'disabled' => false],
            ['label' => 'O', 'value' => 'O', 'disabled' => false],
            ['label' => 'Tidak diketahui', 'value' => 'Tidak diketahui', 'disabled' => false],
        ];
    }

    public function checkPatient() {
        $this->validate([
            'mrn' => 'required|string'
        ]);

        $queryPatient = DB::table('patients as ptn')
            ->leftJoin('patient_addresses as adr', function(JoinClause $join) {
                $join->on('adr.patient_id', '=', 'ptn.id')
                    ->orderBy('adr.alamat_utama', 'desc')
                    ->orderBy('adr.created_at', 'desc')
                    ->limit(1);
            })->where('ptn.nomor_rekam_medis', '=', $this->mrn)
            ->select(
                'ptn.id', 'ptn.nomor_rekam_medis as mrn', 'ptn.nik', 'ptn.nama_lengkap as fullname',
                'ptn.tanggal_lahir as birthdate', 'ptn.gelar as title', 'ptn.agama as religion',
                'ptn.status_perkawinan as marital', 'ptn.tingkat_pendidikan as level', 
                'ptn.jenis_kelamin as gender', 'ptn.golongan_darah as bloodtype', 'ptn.nomor_telepon as phonenumber', 'ptn.email', 'ptn.userid', 'adr.alamat as address',
                'adr.id as addressid',
            )->first();

        if (!$queryPatient) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Data dengan nomor rekam medis tidak ditemukan',
            ]);
            return;
        }

        if ($queryPatient->userid != NULL || $queryPatient->userid != '') {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Data dengan nomor rekam medis sudah memiliki akun',
            ]);
        }

        $this->selectedPatient = $queryPatient;

        $this->email = $queryPatient->email;
        $this->nik = $queryPatient->nik;
        $this->fullname = $queryPatient->fullname;
        $this->birthdate = $queryPatient->birthdate;
        $this->title = $queryPatient->title;
        $this->gender = $queryPatient->gender;
        $this->religion = $queryPatient->religion;
        $this->levelOfEducation = $queryPatient->level;
        $this->marital = $queryPatient->marital;
        $this->bloodType = $queryPatient->bloodtype;
        $this->phone = $queryPatient->phonenumber;
        $this->address = $queryPatient->address;

        $this->dispatch('show-toast', [
            'type' => 'success',
            'message' => 'Data berhasil ditemukan',
        ]);
    }

    public function save() {
        $this->validate([
            'username' => 'required|min:3|max:50',
            'email' => 'required|email|min:8|max:100',
            'password' => 'required|min:6|confirmed:confirmPassword',
            'fullname' => 'required|min:5|max:100',
            'nik' => 'required|numeric|min_digits:16|max_digits:16',
            'birthdate' => 'required',
            'title' => 'required',
            'religion' => 'required|min:4|max:50',
            'marital' => 'required',
            'levelOfEducation' => 'required',
            'gender' => 'required',
            'bloodType' => 'required',
            'phone' => 'required|numeric|digits_between:12,15',
            'address' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $userid = DB::table('users')
                ->insertGetId([
                    'username' => $this->username,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'role' => 'pasien',
                ]);

            if ($this->selectedPatient) {
                // update
                DB::table('patients')
                    ->where('id', '=', $this->selectedPatient->id)
                    ->update([
                        'userid' => $userid,
                        'nik' => $this->nik,
                        'nama_lengkap' => $this->fullname,
                        'tanggal_lahir' => $this->birthdate,
                        'gelar' => $this->title,
                        'agama' => $this->religion,
                        'status_perkawinan' => $this->marital,
                        'tingkat_pendidikan' => $this->levelOfEducation,
                        'jenis_kelamin' => $this->gender,
                        'golongan_darah' => $this->bloodType,
                        'nomor_telepon' => $this->phone,
                        'email' => $this->email,
                    ]);

                DB::table('patient_addresses')
                    ->where('id', '=', $this->selectedPatient->addressid)
                    ->update([
                        'alamat' => $this->address,
                    ]);
            } else {
                // insert
                $patientid = DB::table('patients')
                    ->insertGetId([
                        'userid' => $userid,
                        'nomor_rekam_medis' => generateMedicalRecordNumber(),
                        'nik' => $this->nik,
                        'nama_lengkap' => $this->fullname,
                        'tanggal_lahir' => $this->birthdate,
                        'gelar' => $this->title,
                        'agama' => $this->religion,
                        'status_perkawinan' => $this->marital,
                        'tingkat_pendidikan' => $this->levelOfEducation,
                        'jenis_kelamin' => $this->gender,
                        'golongan_darah' => $this->bloodType,
                        'nomor_telepon' => $this->phone,
                        'email' => $this->email,
                    ]);
                
                DB::table('patient_addresses')
                    ->insert([
                        'patient_id' => $patientid,
                        'jenis_alamat' => 'KTP',
                        'alamat' => $this->address,
                        'kelurahan' => '-',
                        'kecamatan' => '-',
                        'kota' => '-',
                        'propinsi' => '-',
                        'kodepos' => '-',
                        'alamat_utama' => true,
                    ]);
            }
            DB::commit();
            $this->resetForm();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mendaftarkan data',
            ]);
            return redirect()->to('/login');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    private function resetForm() {
        $this->selectedPatient = null;

        $this->mrn = '';
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->confirmPassword = '';

        $this->nik = '';
        $this->fullname = '';
        $this->birthdate = '';
        $this->title = '';
        $this->gender = '';
        $this->religion = '';
        $this->levelOfEducation = '';
        $this->marital = '';
        $this->bloodType = '';
        $this->phone = '';
        $this->address = '';
    }

    public function render() {
        return view('livewire.auth.register');
    }
}
