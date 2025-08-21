<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class VitalSign extends Component
{
    use WithPagination;

    public string $search = '';
    public $selectedId = null;
    public $selectedServices;
    public $selectedVital;

    public string $reason;
    public string $status;

    public $bodyTemperature;
    public $heartRate;
    public $weight;
    public $pulse;

    public array $statusArr;

    protected function rules() {
        return [
            'status' => 'required',
            'bodyTemperature' => 'required|decimal:2',
            'heartRate' => 'required|integer',
            'weight' => 'required|decimal:2',
            'pulse' => 'required|integer',
        ];
    }

    public function mount() {
        $this->statusArr = [
            ['label' => 'Menunggu', 'value' => 'Menunggu', 'disabled' => true],
            ['label' => 'Sedang Berjalan', 'value' => 'Sedang Berjalan', 'disabled' => false],
            ['label' => 'Selesai', 'value' => 'Selesai', 'disabled' => true],
            ['label' => 'Dibatalkan', 'value' => 'Dibatalkan', 'disabled' => false],
        ];
    }

    public function showVitalForm($serviceid) {
        $this->selectedId = $serviceid;
        $this->selectedServices = DB::table('service_cares as srv')
        ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
        ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
            ->where('srv.id', '=', $serviceid)
            ->select(
                'vst.alasan_kunjungan as reason',
                'vst.id as arrivalid', 'srv.jenis_layanan as service',
                'hvst.id as visitid',
            )->first();
        
        $this->reason = optional($this->selectedServices)->reason ?? '';

        $this->dispatch('open-modal', id: 'manage-vital');
    }

    public function showVitalDetail($vitalid) {
        $this->selectedId = $vitalid;
        $this->selectedVital = DB::table('service_cares as srv')
            ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('vital_signs as vsgn', 'vsgn.service_id', '=', 'srv.id')
            ->where('vsgn.id', '=', $vitalid)
            ->select(
                'vst.alasan_kunjungan as reason', 'vsgn.suhu as body_temperature',
                'vsgn.detak_jantung_bpm as heart_rate', 'vsgn.berat_badan as weight',
                'vsgn.nadi as pulse'
            )->first();

        $this->dispatch('open-modal', id: 'manage-detail');
    }

    public function save() {
        $this->validate();

        DB::beginTransaction();
        try {
            if ($this->selectedServices->service == 'Reguler') {
                DB::table('patient_visits')
                    ->where('id', '=', $this->selectedServices->arrivalid)
                    ->update([
                        'status' => $this->status,
                    ]);
            } else if ($this->selectedServices->service == 'Homecare') {
                DB::table('home_visits')
                    ->where('id', '=', $this->selectedServices->visitid)
                    ->update([
                        'status' => $this->status,
                    ]);
            }

            DB::table('vital_signs')
                ->insert([
                    'service_id' => $this->selectedId,
                    'suhu' => $this->bodyTemperature,
                    'detak_jantung_bpm' => $this->heartRate,
                    'nadi' => $this->pulse,
                    'berat_badan' => $this->weight,
                    'direkam_oleh' => session('fullname'),
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-vital');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil membuat data!'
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
        $this->selectedServices = null;
        $this->selectedVital = null;

        $this->status = '';

        $this->bodyTemperature = '';
        $this->heartRate = '';
        $this->weight = '';
        $this->pulse = '';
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
            })
            ->leftJoin('vital_signs as vsgn', 'vsgn.service_id', '=', 'srv.id')
            ->where(function(Builder $query) {
                $query->whereBetween('vst.tanggal_kedatangan', [
                    now()->subDays(30),
                    now(),
                ])->orWhereBetween('hvst.tanggal_kunjungan', [
                    now()->subDays(30),
                    now(),
                ]);
            })->orderBy('srv.created_at', 'desc')
            ->select(
                'srv.id', 'srv.nama_lengkap as fullname',  'srv.jenis_layanan as service', 
                'srv.nomor_rekam_medis as mrn', 'vst.nomor_kedatangan as visit_number',
                'vst.tanggal_kedatangan as arrival_date', 'vst.status as arrival_status',
                'vsgn.id as vital_id', 'hvst.tanggal_kunjungan as visit_date',
                'hvst.status as visit_status'
            )->paginate(10);

        $data = [
            "breadcrumbs" => [["name" => "Cek Tanda Vital Pasien", "url" => ""]],
            "services" => $services,
        ];
        return view('livewire.pages.vital-sign', $data);
    }
}
