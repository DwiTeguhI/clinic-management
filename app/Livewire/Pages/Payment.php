<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Payment extends Component
{
    use WithPagination;

    public $selectedId;
    public $selectedService;
    public $summaryService;

    public string $search = '';

    public $procedures = [];
    public $procedureNames = [];
    public $procedureCosts = [];

    public $labs = [];
    public $labNames = [];
    public $labCosts = [];

    public $medicines = [];
    public $medicineNames = [];
    public $medicineCosts = [];

    public $billingDetail = [];
    public $billtotal = 0;

    public $summary;
    public $typePayment;

    public function showPaymentForm($serviceid) {
        $queryProcedure = DB::table('procedures as proc')
            ->where('proc.service_id', '=', $serviceid)
            ->select(
                'proc.id', 'proc.nama_prosedur as name',
                DB::raw('0 as price')
            );

        $queryLabs = DB::table('lab_results as lrs')
            ->leftJoin('lab_orders as lod', 'lod.id', '=', 'lrs.order_id')
            ->where('lod.service_id', '=', $serviceid)
            ->select(
                'lrs.id', DB::raw("CONCAT(lrs.sampel_type, '|', lrs.tes_nama) as name, 0 as price")
            );

        $queryMedicines = DB::table('prescriptions as prc')
            ->leftJoin('inventory as inv', 'inv.nomor_batch', '=', 'prc.nomor_batch')
            ->where('prc.service_id', '=', $serviceid)
            ->select(
                'prc.id', 'prc.nama_obat as name',
                DB::raw('(inv.harga_unit * prc.kuantitas) as price'),
            );

        $this->selectedId = $serviceid;
        $this->selectedService = DB::table('service_cares as srv')
            ->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
            ->where('srv.id', '=', $serviceid)
            ->select(
                'vst.id as arrivalid', 'vst.catatan_konsultasi as arrival_consultation',
                'hvst.id as visitid', 'hvst.catatan_konsultasi as visit_consultation',
                'srv.jenis_layanan as service',
            )->first();

        $this->procedures = $queryProcedure->get();
        $this->procedureNames = $queryProcedure->pluck('name', 'id')->all();
        $this->procedureCosts = $queryProcedure->pluck('price', 'id')->all();

        $this->labs = $queryLabs->get();
        $this->labNames = $queryLabs->pluck('name', 'id')->all();
        $this->labCosts = $queryLabs->pluck('price', 'id')->all();

        $this->medicines = $queryMedicines->get();
        $this->medicineNames = $queryMedicines->pluck('name', 'id')->all();
        $this->medicineCosts = $queryMedicines->pluck('price', 'id')->all();

        $this->dispatch('open-modal', id: 'manage-payment');
    }

    public function showDetail($serviceid) {
        $this->selectedId = $serviceid;

        $this->summaryService = DB::table('service_cares as srv')
            ->leftJoin('patients as ptn', 'ptn.nomor_rekam_medis', '=', 'srv.nomor_rekam_medis')
            ->leftJoin('patient_addresses as adr', function(JoinClause $join){
                $join->on('adr.patient_id', '=', 'ptn.id')
                    ->orderBy('adr.alamat_utama', 'desc')
                    ->orderBy('adr.created_at', 'desc')->limit(1);
            })->leftJoin('patient_visits as vst', 'vst.service_id', '=', 'srv.id')
            ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
            ->leftJoin('discharge_summary as smr', 'smr.service_id', '=', 'srv.id')
            ->where('srv.id', '=', $serviceid)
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

        $this->dispatch('open-modal', id: 'manage-detail');
    }

    public function save() {
        $isvalidation = false;
        $validationArr = [
            'summary' => 'required',
            'typePayment' => 'required',
        ];

        if (count($this->procedures) > 0) {
            $validationArr["procedureCosts.*"] = "required|numeric";
            $isvalidation = true;
        }
        if (count($this->labs) > 0) {
            $validationArr["labCosts.*"] = "required|numeric";
            $isvalidation = true;
        }

        if ($isvalidation) {
            $this->validate($validationArr);
        }

        DB::beginTransaction();
        try {
            $totalProcedure = array_reduce(array_map(function($each){
                return (int) $each;
            }, array_values($this->procedureCosts)), function($carry, $item){
                $carry += $item;
                return $item;
            }, 0);

            $totalLab = array_reduce(array_map(function($each){
                return (int) $each;
            }, array_values($this->labCosts)), function($carry, $item){
                $carry += $item;
                return $item;
            }, 0);

            $totalMedicine = array_reduce(array_map(function($each){
                return (int) $each;
            }, array_values($this->medicineCosts)), function($carry, $item){
                $carry += $item;
                return $item;
            }, 0);

            $totalBilling = $totalProcedure + $totalLab + $totalMedicine;

            $billingid = DB::table('billing_info')
                ->insertGetId([
                    'service_id' => $this->selectedId,
                    'total_tagihan' => $totalBilling,
                    'jenis_pembayaran' => $this->typePayment,
                    'status_pembayaran' => 'Terbayar',
                ]);
            
            foreach ($this->procedureNames as $id => $value) {
                DB::table('billing_details')
                    ->insert([
                        'billing_id' => $billingid,
                        'product_name' => $value,
                        'cost' => $this->procedureCosts[$id],
                    ]);
            }

            foreach ($this->labNames as $id => $value) {
                DB::table('billing_details')
                    ->insert([
                        'billing_id' => $billingid,
                        'product_name' => $value,
                        'cost' => $this->labCosts[$id],
                    ]);
            }

            foreach ($this->medicineNames as $id => $value) {
                DB::table('billing_details')
                    ->insert([
                        'billing_id' => $billingid,
                        'product_name' => $value,
                        'cost' => $this->medicineCosts[$id],
                    ]);
            }
            
            $typeService = $this->selectedService->service;
            $consultation = $typeService == 'Reguler'
                ? $this->selectedService->arrival_consultation
                : $this->selectedService->visit_consultation;

            DB::table('discharge_summary')
                ->insert([
                    'service_id' => $this->selectedId,
                    'diagnosa_awal' => $consultation,
                    'diagnosa_akhir' => $this->summary,
                ]);

            if ($typeService == 'Reguler') {
                DB::table('patient_visits as vst')
                    ->where('vst.id', '=', $this->selectedService->arrivalid)
                    ->update([
                        'status' => 'Selesai',
                    ]);
            } else if ($typeService == 'Homecare') {
                DB::table('home_visits as hvst')
                    ->where('hvst.id', '=', $this->selectedService->visitid)
                    ->update([
                        'status' => 'Selesai',
                    ]);
            }

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-payment');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil melakukan finalisasi data!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function downloadPDF($serviceid) {
        $this->dispatch('generate-pdf', id: $serviceid);
    }

    #[On('close-table')]
    public function doResetForm() {
        $this->resetForm();
    }

    private function resetForm() {
        $this->selectedId = null;
        $this->selectedService = null;
        $this->summaryService = null;

        $this->procedures = [];
        $this->procedureNames = [];
        $this->procedureCosts = [];

        $this->labs = [];
        $this->labNames = [];
        $this->labCosts = [];

        $this->medicines = [];
        $this->medicineNames = [];
        $this->medicineCosts = [];
        $this->billingDetail = [];

        $this->billtotal = 0;
        $this->summary = '';
        $this->typePayment = '';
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
            "breadcrumbs" => [["name" => "Rencana Perawatan", "url" => ""]],
            "services" => $services,
        ];

        return view('livewire.pages.payment', $data);
    }
}
