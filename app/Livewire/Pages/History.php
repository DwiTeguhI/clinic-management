<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class History extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedId;
    public $selectedService;
    public $summaryService;

    public $prescriptions = [];
    public $billingDetail = [];
    public $billtotal = 0;

    public function showDetail($serviceid) {
        $this->selectedId = $serviceid;

        $this->selectedService = DB::table('service_cares as srv')
            ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('home_visits as hme', 'hme.service_id', '=', 'srv.id')
            ->leftJoin('vital_signs as vtl', 'vtl.service_id', '=', 'srv.id')
            ->leftJoin('discharge_summary as smr', 'smr.service_id', '=', 'srv.id')
            ->where('srv.id', '=', $serviceid)
            ->select(
                'srv.nama_lengkap as fullname', 'srv.nomor_rekam_medis as mrn',
                'srv.jenis_layanan as service', 'vst.tanggal_kedatangan as arrival_date', 'hme.tanggal_kunjungan as visit_date',
                'vtl.suhu as temperature', 'vtl.detak_jantung_bpm as heart_rate',
                'vtl.berat_badan as weight', 'vtl.nadi as pulse',
                'smr.diagnosa_awal as complaint', 'smr.diagnosa_akhir as diagnosis'
            )->first();

        $this->prescriptions = DB::table('prescriptions as prc')
                ->where('prc.service_id', '=', $serviceid)
                ->select(
                    'prc.nama_obat as name', 'prc.ferkuensi as frequency'
                )->get();

        $this->dispatch('open-modal', id: 'manage-detail');
    }

    public function showInvoice($serviceid) {
        $this->selectedId = $serviceid;

        $this->summaryService = DB::table('service_cares as srv')
            ->leftJoin('patients as ptn', 'ptn.nomor_rekam_medis', '=', 'srv.nomor_rekam_medis')
            ->leftJoin('patient_addresses as adr', function(JoinClause $join){
                $join->on('adr.patient_id', '=', 'ptn.id')
                    ->orderBy('adr.alamat_utama', 'desc')
                    ->orderBy('adr.created_at', 'desc')->limit(1);
            })->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('discharge_summary as smr', 'smr.service_id', '=', 'srv.id')
            ->select(
                'srv.nama_lengkap as fullname', 'srv.nomor_rekam_medis as mrn',
                'srv.nomor_telepon as phone', 'adr.alamat as address',
                'vst.nomor_kedatangan as visit_number',
                'smr.created_at as service_date', 'smr.diagnosa_awal as initial',
                'smr.diagnosa_akhir as final',
            )->first();

        $queryBilling = DB::table('billing_details as dtl')
            ->leftJoin('billing_info as bill', 'dtl.billing_id', '=', 'bill.id')
            ->where('bill.service_id', '=', $serviceid)
            ->select(
                'dtl.id', 'dtl.product_name as name',
                'dtl.cost as price',
            );

        $this->billingDetail = $queryBilling->get();
        $this->billtotal = array_reduce(array_map(function($each){
            return (int) $each;
        }, array_values($queryBilling->pluck('price', 'id')->all())), function($carry, $val){
            $carry += $val;
            return $carry;
        }, 0);

        $this->dispatch('open-modal', id: 'manage-invoice');
    }

    public function downloadPDF($serviceid) {
        $this->dispatch('generate-pdf', id: $serviceid);
    }

    #[On('close-modal')]
    public function resetData() {
        $this->selectedId = null;
        $this->selectedService = null;
        $this->summaryService = null;

        $this->prescriptions = [];
        $this->billingDetail = [];
        $this->billtotal = 0;
    }

    public function render() {
        $medicalNumber = session('mrn');
        $history = DB::table('service_cares as srv')
            ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('home_visits as hmo', 'hmo.service_id', '=', 'srv.id')
            ->where('srv.nomor_rekam_medis', '=', $medicalNumber);

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $history = $history->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(srv.jenis_layanan) LIKE ?', ["%$insearch%"]);
            });
        }
        
        $history = $history->orderBy('srv.created_at', 'desc')
            ->select(
                'srv.id', 'srv.jenis_layanan as service', 
                'srv.nama_lengkap as fullname', 'srv.nomor_rekam_medis as mrn',
                'vst.tanggal_kedatangan as arrival_date', 'vst.status as arrival_status',
                'hmo.tanggal_kunjungan as visit_date', 'hmo.status as visit_status',
                'hmo.catatan_status as status_note',
            )->paginate(5);

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Riwayat Pemeriksaan']],
            'history' => $history,
        ];

        return view('livewire.pages.history', $data);
    }
}
