<?php

namespace App\Livewire\Pages;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ServiceReguler extends Component
{
    public $search = '';
    public $patient;
    public $lastMedical;

    public $registrationType;
    public $arrivalType;
    public $arrivalStatus;
    public $department;
    public $queueNumber;

    public $maincomplaint;
    public $currentIllness;
    public $pastIllness;
    public $familyDisease;
    public $socialIllness;
    public $allergies;

    public $sistoleBloodPress;
    public $diastoleBloodPress;
    public $pulse;
    public $breathing;
    public $bodyTemperature;
    public $oxygenSaturation;
    public $weight;
    public $height;
    public $bmi;
    public $painScale;
    public $consciousness;

    public $diagnosaType;
    public $diagnosaResult;
    public $diagnosaDetail;

    public $patients = [];
    public $registrationTypes = [];
    public $arrivalTypes = [];
    public $arrivalStatusArr = [];
    public $departments = [];

    public $diagnosaTypes = [];
    public $diagnosaResults = [];

    public function mount() {
        $this->registrationTypes = [
            ['label' => 'Baru', 'value' => 'Baru', 'disabled' => false],
            ['label' => 'Lama', 'value' => 'Lama', 'disabled' => false],
        ];
        $this->arrivalTypes = [
            ['label' => 'Rawat Jalan', 'value' => 'Rawat Jalan', 'disabled' => false],
            ['label' => 'Rawat Inap', 'value' => 'Rawat Inap', 'disabled' => false],
            ['label' => 'IGD', 'value' => 'IGD', 'disabled' => false],
            ['label' => 'Perawatan Satu Hari', 'value' => 'Perawatan Satu Hari', 'disabled' => false],
        ];
        $this->arrivalStatusArr = [
            ['label' => 'Terdaftar', 'value' => 'Terdaftar', 'disabled' => false],
            ['label' => 'Sedang Berjalan', 'value' => 'Sedang Berjalan', 'disabled' => false],
            ['label' => 'Selesai', 'value' => 'Selesai', 'disabled' => false],
            ['label' => 'Dibatalkan', 'value' => 'Dibatalkan', 'disabled' => false],
        ];
        $this->departments = DB::table('departements as dprt')
            ->select(
                'dprt.code', 'dprt.nama as name', 'dprt.status_aktif as status'
            )->get()->map(function($each) {
                $disabled = $each->status == 0 ? true : false;
                $value = "{$each->code}|{$each->name}";
                return ['label' => $each->name, 'value' => $value, 'disabled' => $disabled];
            })->toArray();
        $this->diagnosaTypes = [
            ['label' => 'Primer', 'value' => 'primer', 'disabled' => false],
            ['label' => 'Sekunder', 'value' => 'sekunder', 'disabled' => false],
            ['label' => 'Diferensial', 'value' => 'diferensial', 'disabled' => false],
        ];
        $this->diagnosaResults = [
            ['label' => 'Terkonfirmasi', 'value' => 'Terkonfirmasi', 'disabled' => false],
            ['label' => 'Diduga', 'value' => 'Diduga', 'disabled' => false],
            ['label' => 'Dipertimbangkan', 'value' => 'Dipertimbangkan', 'disabled' => false],
        ];
    }

    protected function rules() {
        return [
            'queueNumber' => 'required|max:20|min:2',
            'arrivalType' => 'required',
            'arrivalStatus' => 'required',
            'registrationType' => 'required',
            'department' => 'required',
            'maincomplaint' => 'required',
            'currentIllness' => 'required',
            'sistoleBloodPress' => 'required|integer',
            'diastoleBloodPress' => 'required|integer',
            'pulse' => 'required|integer',
            'breathing' => 'required|integer',
            'bodyTemperature' => 'required|decimal:2',
            'oxygenSaturation' => 'required|integer',
            'weight' => 'required|decimal:2',
            'height' => 'required|decimal:2',
            'bmi' => 'required|decimal:2',
            'painScale' => 'required|integer',
            'consciousness' => 'required|max:20',
            'diagnosaType' => 'required',
            'diagnosaResult' => 'required',
            'diagnosaDetail' => 'required',
        ];
    }

    public function updatedSearch() {
        if (strlen($this->search) > 4) {
            $insearch = strtoupper($this->search);
            $this->patients = DB::table('patients as ptn')
                ->where(function(Builder $query) use ($insearch) {
                    $query->whereRaw('UPPER(ptn.nomor_rekam_medis) LIKE ?', ["%{$insearch}%"])
                        ->orWhereRaw('UPPER(ptn.nama_lengkap) LIKE ?', ["%{$insearch}%"]);
                })->select(
                    'ptn.id', 'ptn.nama_lengkap as fullname',
                    'ptn.nomor_rekam_medis as mrn',
                )->limit(5)->get();
        } else {
            $this->patients = [];
        }
    }

    public function choosed($patientid) {
        $this->patient = DB::table('patients as ptn')
            ->where('ptn.id', '=', $patientid)
            ->select(
                'ptn.id', 'ptn.nama_lengkap as fullname', 'ptn.nomor_rekam_medis as mrn',
                'ptn.golongan_darah as bloodtype', 'ptn.jenis_kelamin as gender', 
                'ptn.nomor_telepon as phonenumber', 'ptn.nik',
            )->first();
        $this->lastMedical = DB::table('service_cares as srv')
            ->leftJoin('medical_history as mhs', 'mhs.service_id', '=', 'srv.id')
            ->where('srv.nomor_rekam_medis', '=', $this->patient->mrn)
            ->select(
                'mhs.riwayat_penyakit_sekarang as currentIllness', 
                'mhs.riwayat_penyakit_keluarga as familyDisease',
                'mhs.riwayat_alergi as allergies',
                'mhs.riwayat_penyakit_lampau as pastIllness',
                'mhs.riwayat_penyakit_sosial as socialIllness',
            )->orderBy('mhs.id', 'desc')->first();

        $this->currentIllness = optional($this->lastMedical)->currentIllness ?? '';
        $this->pastIllness = optional($this->lastMedical)->pastIllness ?? '';
        $this->familyDisease = optional($this->lastMedical)->familyDisease ?? '';
        $this->socialIllness = optional($this->lastMedical)->socialIllness ?? '';
        $this->allergies = optional($this->lastMedical)->allergies ?? '';
    }

    public function generate() {
        $this->validate();

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $now = Carbon::now();

            $serviceid = DB::table('service_cares')
                ->insertGetId([
                    'nomor_rekam_medis' => $this->patient->mrn,
                    'nik' => $this->patient->nik,
                    'nama_lengkap' => $this->patient->fullname,
                    'nomor_telepon' => $this->patient->phonenumber,
                    'id_staff' => $user->id,
                    'nama_staff' => session('fullname'),
                    'jenis_layanan' => 'Reguler'
                ]);

            $splitDepart = explode('|', $this->department);
            DB::table('patient_visits')
                ->insert([
                    'service_id' => $serviceid,
                    'nomor_kedatangan' => $this->queueNumber,
                    'tanggal_kedatangan' => $now->format('Y-m-d'),
                    'waktu_kedatangan' => $now->format('H:m'),
                    'jenis_kedatangan' => $this->arrivalType,
                    'status_kedatangan' => $this->arrivalStatus,
                    'jenis_registrasi' => $this->registrationType,
                    'jenis_pembayaran' => 'Tunai',
                    'kode_departemen' => $splitDepart[0],
                    'nama_departemen' => $splitDepart[1],
                    'nomor_kamar' => '-',
                    'nomor_kasur' => '-',
                    'tanggal_masuk' => $now->format('Y-m-d'),
                    'tanggal_keluar' => $now->format('Y-m-d'),
                ]);

            DB::table('medical_history')
                ->insert([
                    'service_id' => $serviceid,
                    'keluhan_utama' => $this->maincomplaint,
                    'riwayat_penyakit_sekarang' => $this->currentIllness,
                    'riwayat_penyakit_lampau' => $this->pastIllness,
                    'riwayat_penyakit_keluarga' => $this->familyDisease,
                    'riwayat_penyakit_sosial' => $this->socialIllness,
                    'riwayat_alergi' => $this->allergies,
                    'direkam_oleh' => session('fullname'),
                ]);
            DB::table('vital_signs')
                ->insert([
                    'service_id' => $serviceid,
                    'tanggal_pengukuran' => $now->format('Y-m-d'),
                    'tekanan_darah_sistole' => $this->sistoleBloodPress,
                    'tekanan_darah_diastole' => $this->diastoleBloodPress,
                    'nadi' => $this->pulse,
                    'pernapasan' => $this->breathing,
                    'suhu' => $this->bodyTemperature,
                    'saturasi_oksigen' => $this->oxygenSaturation,
                    'berat_badan' => $this->weight,
                    'tinggi_badan' => $this->height,
                    'bmi' => $this->bmi,
                    'skala_nyeri' => $this->painScale,
                    'tingkat_kesadaran' => $this->consciousness,
                    'direkam_oleh' => session('fullname'),
                ]);
            DB::table('diagnosis')
                ->insert([
                    'service_id' => $serviceid,
                    'jenis_diagnosa' => $this->diagnosaType,
                    'detil_diagnosa' => $this->diagnosaDetail,
                    'kepastian_diagnosa' => $this->diagnosaResult,
                    'sequence_number' => 0,
                    'diagnosa_oleh' => session('fullname')
                ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil membuat data!'
            ]);

            $this->resetForm();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage()
            ]);
        }
    }

    private function resetForm() {
        $this->patient = null;
        $this->lastMedical = null;

        $this->registrationType = '';
        $this->arrivalType = '';
        $this->arrivalStatus = '';
        $this->department = '';
        $this->queueNumber = '';

        $this->maincomplaint = '';
        $this->currentIllness = '';
        $this->pastIllness = '';
        $this->familyDisease = '';
        $this->socialIllness = '';
        $this->allergies = '';

        $this->sistoleBloodPress = '';
        $this->diastoleBloodPress = '';
        $this->pulse = '';
        $this->breathing = '';
        $this->bodyTemperature = '';
        $this->oxygenSaturation = '';
        $this->weight = '';
        $this->height = '';
        $this->bmi = '';
        $this->painScale = '';
        $this->consciousness = '';

        $this->diagnosaType = '';
        $this->diagnosaResult = '';
        $this->diagnosaDetail = '';
    }

    public function render() {
        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Layanan Reguler']]
        ];
        return view('livewire.pages.service-reguler', $data);
    }
}
