<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Consultation extends Component
{
    use WithPagination;

    public string $search = '';

    public $selectedMrn;
    public $selectedId;

    public $selectedService;
    public $medical = [];
    public $diagnosis = [];

    public $reason = '';
    public $complaint;
    public $medicalHistory;
    public $pastMedicalHistory;
    public $allergies;
    public $consultation;

    public $detail;
    public $certainty;

    public array $statusArr;

    public function mount() {
        $this->statusArr = [
            ["label" => "Terkonfirmasi", "value" => "Terkonfirmasi", "disabled" => false],
            ["label" => "Diduga", "value" => "Diduga", "disabled" => false],
            ["label" => "Dipertimbangkan", "value" => "Dipertimbangkan", "disabled" => false],
        ];
    }

    public function showMedicalHistory($mrn, $serviceid) {
        $this->selectedMrn = $mrn;
        $this->selectedId = $serviceid;
        $this->medical = DB::table('medical_history as hst')
            ->leftJoin('service_cares as srv', 'hst.service_id', '=', 'srv.id')
            ->where('srv.nomor_rekam_medis', '=', $mrn)
            ->select(
                'hst.riwayat_penyakit_sekarang as medical_history',
                'hst.riwayat_penyakit_lampau as past_medical_history',
                'hst.riwayat_alergi as allergies',
            )->orderBy('hst.direkam_tanggal', 'desc')->limit(3)->get();

        $this->selectedService = DB::table('service_cares as srv')
                ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
                ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
                ->where('srv.id', '=', $serviceid)
                ->select(
                    'vst.alasan_kunjungan as reason', 'srv.jenis_layanan as service',
                    'srv.id as service_id', 'vst.id as arrival_id',
                    'hvst.id as visit_id',
                )->first();
            
        $this->reason = optional($this->selectedService)->reason ?? '';
        $this->dispatch('open-modal', id: 'manage-medical');
    }

    public function showDiagnosis($serviceid) {
        $this->selectedId = $serviceid;
        $this->diagnosis = DB::table('diagnosis as dgn')
            ->where('dgn.service_id', '=', $serviceid)
            ->select(
                'dgn.detil_diagnosa as detail', 'dgn.kepastian_diagnosa as certainty',
            )->get();

        $this->selectedService = DB::table('service_cares as srv')
                ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
                ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
                ->where('srv.id', '=', $serviceid)
                ->select(
                    'vst.alasan_kunjungan as reason', 'srv.jenis_layanan as service',
                    'srv.id as service_id', 'vst.id as arrival_id',
                    'hvst.id as visit_id',
                )->first();
            
        $this->reason = $this->reason = optional($this->selectedService)->reason ?? '';
        $this->dispatch('open-modal', id: 'manage-diagnosis');
    }

    public function showDetail($serviceid) {
        $this->selectedId = $serviceid;
        $this->medical = DB::table('medical_history as mdc')
            ->where('mdc.service_id', '=', $serviceid)
            ->select(
                'mdc.keluhan_utama as complaint', 
                'mdc.riwayat_alergi as allergies',
                'mdc.riwayat_penyakit_sekarang as medical_history',
                'mdc.riwayat_penyakit_lampau as past_medical_history',
            )->get();

        $this->diagnosis = DB::table('diagnosis as dgn')
            ->where('dgn.service_id', '=', $serviceid)
            ->select(
                'dgn.detil_diagnosa as detail', 'dgn.kepastian_diagnosa as certainty',
            )->get();

        $this->dispatch('open-modal', id: 'manage-detail');
    }

    public function save() {
        $this->validate([
            'complaint' => 'required',
            'medicalHistory' => 'required',
            'allergies' => 'required',
            'consultation' => 'required',
        ]);

        DB::beginTransaction();
        try {

            if ($this->selectedService->service == 'Reguler') {
                DB::table('patient_visits')
                    ->where('id', '=', $this->selectedService->arrival_id)
                    ->update([
                        'catatan_konsultasi' => $this->consultation,
                    ]);
            } else if ($this->selectedService->service == 'Homecare') {
                DB::table('home_visits')
                    ->where('id', '=', $this->selectedService->visit_id)
                    ->update([
                        'catatan_konsultasi' => $this->consultation,
                    ]);
            }

            DB::table('medical_history')
                ->insert([
                    'service_id' => $this->selectedService->service_id,
                    'keluhan_utama' => $this->complaint,
                    'riwayat_penyakit_sekarang' => $this->medicalHistory,
                    'riwayat_penyakit_lampau' => $this->pastMedicalHistory,
                    'riwayat_alergi' => $this->allergies,
                    'direkam_oleh' => session('fullname'),
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-medical');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function saveDiagnosis() {
        $this->validate([
            'detail' => 'required',
            'certainty' => 'required',
        ]);

        DB::beginTransaction();
        try {

            DB::table('diagnosis')
                ->insert([
                    'service_id' => $this->selectedService->service_id,
                    'detil_diagnosa' => $this->detail,
                    'kepastian_diagnosa' => $this->certainty,
                    'diagnosa_oleh' => session('fullname'),
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-diagnosis');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data',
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

    public function resetForm() {
        $this->selectedMrn = null;
        $this->selectedId = null;

        $this->medical = [];
        $this->diagnosis = [];

        $this->reason = '';
        $this->complaint = '';
        $this->medicalHistory = '';
        $this->pastMedicalHistory = '';
        $this->allergies = '';
        $this->consultation = '';

        $this->detail = '';
        $this->certainty = '';
    }

    public function render() {
        $services = DB::table('service_cares as srv');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $services = $services->where(function(Builder $query) use ($insearch){
                $query->whereRaw('UPPER(srv.nomor_rekam_medis) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(vst.nomor_kedatangan) LIKE ?', ["%$insearch%"]);
            });
        }

        $services = $services->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('home_visits as hvst', function(JoinClause $join) {
                $join->on('hvst.service_id', '=', 'srv.id')
                    ->whereNotIn('hvst.status', ['Pengajuan', 'Ditolak', 'Dibatalkan']);
            })->where(function(Builder $query) {
                $query->whereBetween('vst.tanggal_kedatangan', [
                    now()->subDays(30),
                    now(),
                ])->orWhereBetween('hvst.tanggal_kunjungan', [
                    now()->subDays(30),
                    now(),
                ]);
            })->orderBy('srv.created_at', 'desc')
            ->select(
                'srv.id', 'srv.nama_lengkap as fullname', 'srv.jenis_layanan as service',
                'srv.nomor_rekam_medis as mrn', 'vst.nomor_kedatangan as visit_number',
                'vst.tanggal_kedatangan as arrival_date', 'vst.status as arrival_status',
                'hvst.tanggal_kunjungan as visit_date', 'hvst.status as visit_status',
            )->paginate(10);

        $data = [
            "breadcrumbs" => [["name" => "Konsultasi Pasien", "url" => ""]],
            "services" => $services,
        ];

        return view('livewire.pages.consultation', $data);
    }
}
