<?php

namespace App\Livewire\Pages;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RegisterPatient extends Component
{
    use WithPagination;

    public string $search = '';
    public $selectedId = null;
    public $selectedPatient;

    public string $medicalrecords;
    public string $nik;
    public string $fullname;
    public string $birthdate;
    public string $title;
    public string $religion;
    public string $maritalStatus;
    public string $levelOfEducation;
    public string $gender;
    public string $bloodType;
    public string $phonenumber;
    public string $email;

    public string $typeAddress;
    public string $address;
    public string $village;
    public string $district;
    public string $city;
    public string $province;
    public string $poscode;
    public string $isPrimaryAdr = '0';

    public string $contactName;
    public string $relation;
    public string $phonenumberUrgent;
    public string $isPrimaryCnt = '0';

    public string $statusVisit;
    public string $reason;

    public array $titleArr;
    public array $maritalArr;
    public array $bloodTypeArr;
    public array $genderArr;
    public array $statusArr;

    public array $typeAdrArr;
    public array $primaryAdrArr;
    public array $primaryCntArr;

    public array $statusVisitArr;

    protected function rules() {
        return [
            'fullname' => 'required|min:5|max:100',
            'nik' => 'required|numeric|min_digits:16|max_digits:16',
            'birthdate' => 'required',
            'title' => 'required',
            'religion' => 'required|min:4|max:50',
            'maritalStatus' => 'required',
            'levelOfEducation' => 'required',
            'gender' => 'required',
            'bloodType' => 'required',
            'phonenumber' => 'required|numeric|digits_between:12,15',
            'email' => 'required|email|min:8|max:100',
            'typeAddress' => 'required',
            'address' => 'required',
            'contactName' => 'required|min:3|max:100',
            'relation' => 'required|min:4|max:50',
            'phonenumberUrgent' => 'required|numeric|digits_between:12,15',
        ];
    }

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

        $this->statusArr = [
            ['label' => 'Aktif', 'value' => '1', 'disabled' => false],
            ['label' => 'Tidak Aktif', 'value' => '0', 'disabled' => false],
        ];

        $this->typeAdrArr = [
            ['label' => 'KTP', 'value' => 'KTP', 'disabled' => false],
            ['label' => 'Domisili', 'value' => 'Domisili', 'disabled' => false],
            ['label' => 'Kerja', 'value' => 'Kerja', 'disabled' => false],
        ];

        $this->primaryAdrArr = [
            ['label' => 'Alamat Utama', 'value' => '1', 'disabled' => false],
            ['label' => 'Bukan Alamat Utama', 'value' => '0', 'disabled' => false],
        ];

        $this->primaryCntArr = [
            ['label' => 'Kontak Utama', 'value' => '1', 'disabled' => false],
            ['label' => 'Bukan Kontak Utama', 'value' => '0', 'disabled' => false],
        ];

        $this->statusVisitArr = [
            ['label' => 'Menunggu', 'value' => 'Menunggu', 'disabled' => false],
            ['label' => 'Sedang Berjalan', 'value' => 'Sedang Berjalan', 'disabled' => true],
            ['label' => 'Selesai', 'value' => 'Selesai', 'disabled' => true],
            ['label' => 'Dibatalkan', 'value' => 'Dibatalkan', 'disabled' => true],
        ];
    }

    public function save() {
        $this->validate();

        DB::beginTransaction();
        try {
            $patientid = DB::table('patients')
                ->insertGetId([
                    'nomor_rekam_medis' => generateMedicalRecordNumber(),
                    'nik' => $this->nik,
                    'nama_lengkap' => $this->fullname,
                    'tanggal_lahir' => $this->birthdate,
                    'gelar' => $this->title,
                    'agama' => $this->religion,
                    'status_perkawinan' => $this->maritalStatus,
                    'tingkat_pendidikan' => $this->levelOfEducation,
                    'jenis_kelamin' => $this->gender,
                    'golongan_darah' => $this->bloodType,
                    'nomor_telepon' => $this->phonenumber,
                    'email' => $this->email,
                ]);

            DB::table('patient_addresses')
                ->insert([
                    'patient_id' => $patientid,
                    'jenis_alamat' => $this->typeAddress,
                    'alamat' => $this->address,
                    'kelurahan' => '-',
                    'kecamatan' => '-',
                    'kota' => '-',
                    'propinsi' => '-',
                    'kodepos' => '-',
                    'alamat_utama' => $this->isPrimaryAdr,
                ]);

            DB::table('emergency_contacts')
                ->insert([
                    'patient_id' => $patientid,
                    'nama_kontak' => $this->contactName,
                    'hubungan' => $this->relation,
                    'nomor_telepon' => $this->phonenumberUrgent,
                    'kontak_utama' => $this->isPrimaryCnt,
                ]);
            
            DB::commit();
            $this->dispatch('close-modal', id: 'manage-patient');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Pasien berhasil didaftarkan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function showService($patientid) {
        $this->selectedId = $patientid;
        $this->selectedPatient = DB::table('patients as ptn')
            ->where('ptn.id', '=', $patientid)
            ->select(
                'ptn.nomor_rekam_medis as mrn', 'ptn.nama_lengkap as fullname',
                'ptn.nik', 'ptn.nomor_telepon as phonenumber',
            )->first();

        $this->dispatch('open-modal', id: 'manage-services');
    }

    public function doService() {
        $this->validate([
            "statusVisit" => "required",
            "reason" => "required",
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $now = Carbon::now();

            $serviceid = DB::table('service_cares')
                ->insertGetId([
                    'nomor_rekam_medis' => $this->selectedPatient->mrn,
                    'nik' => $this->selectedPatient->nik,
                    'nama_lengkap' => $this->selectedPatient->fullname,
                    'nomor_telepon' => $this->selectedPatient->phonenumber,
                    'id_staff' => $user->id,
                    'nama_staff' => session('fullname'),
                    'jenis_layanan' => 'Reguler',
                ]);

            DB::table('patient_visits')
                ->insert([
                    'service_id' => $serviceid,
                    'nomor_kedatangan' => generateVisitNumber(),
                    'tanggal_kedatangan' => $now,
                    'alasan_kunjungan' => $this->reason,
                    'status' => $this->statusVisit,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-services');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Kunjungan berhasil dibuat'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }
    
    #[On('close-modal')]
    public function doResetForm() {
        $this->resetForm();
    }

    private function resetForm() {
        $this->selectedId = null;
        $this->selectedPatient = null;

        $this->reason = '';
        $this->statusVisit = '';

        $this->medicalrecords = '';
        $this->nik = '';
        $this->fullname = '';
        $this->birthdate = '';
        $this->title = '';
        $this->religion = '';
        $this->maritalStatus = '';
        $this->levelOfEducation = '';
        $this->gender = '';
        $this->bloodType = '';
        $this->phonenumber = '';
        $this->email = '';

        $this->typeAddress = '';
        $this->address = '';
        $this->village = '';
        $this->district = '';
        $this->city = '';
        $this->province = '';
        $this->poscode = '';
        $this->isPrimaryAdr = '0';

        $this->contactName = '';
        $this->relation = '';
        $this->phonenumberUrgent = '';
        $this->isPrimaryCnt = '0';
    }

    public function render() {
        $patients = DB::table('patients as ptn');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $patients = $patients->where(function(Builder $query) use ($insearch){
                $query->whereRaw('UPPER(ptn.nomor_rekam_medis) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(ptn.nama_lengkap) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(ptn.nik) LIKE ?', ["%$insearch%"]);
            });
        }

        $patients = $patients->orderBy('created_at', 'desc')
            ->orderBy('ptn.nama_lengkap', 'asc')
            ->select(
                'ptn.id', 'ptn.nama_lengkap as fullname',
                'ptn.nomor_rekam_medis as mrn', 'ptn.tanggal_lahir as birthdate',
                'ptn.jenis_kelamin as gender', 'ptn.nik', 'ptn.status_perkawinan as marital', 'ptn.nomor_telepon as phonenumber', 'ptn.email'
            )->paginate(10);

        $data = [
            "breadcrumbs" => [['name' => 'Registrasi Pasien', 'url' => '']],
            "patients" => $patients,
        ];
        return view('livewire.pages.register-patient', $data);
    }
}
