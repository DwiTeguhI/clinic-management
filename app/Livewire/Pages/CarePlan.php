<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class CarePlan extends Component
{
    use WithPagination;

    public string $search = '';

    public $selectedId;
    public $selectedLab;
    public $selectedService;

    public $procedureName;
    public $procedureDetail;

    public $sampleType;
    public $codeTest;
    public $nameTest;
    public $valueTest;
    public $unit;
    public $referenceRange;

    public $medicine;
    public $frequency;
    public $quantity;
    public $usage;
    public $instruction;

    public $procedures = [];
    public $laborders = [];
    public $medicines = [];
    public $prescriptions = [];

    public function showProcedure($serviceid) {
        $this->selectedId = $serviceid;
        $this->procedures = DB::table('procedures as pro')
            ->where('pro.service_id', '=', $serviceid)
            ->select(
                'pro.nama_prosedur as name', 
                'pro.detil_prosedur as detail',
            )->get();

        $this->dispatch('open-modal', id: 'manage-procedures');
    }

    public function showLaborders($serviceid) {
        $this->selectedId = $serviceid;
        $this->selectedLab = DB::table('lab_orders as lab')
            ->where('lab.service_id', '=', $serviceid)
            ->select(
                'lab.id as labid'
            )->first();
        $this->selectedService = DB::table('service_cares as srv')
                ->where('srv.id', '=', $serviceid)
                ->select(
                    'srv.nomor_rekam_medis as mrn', 'srv.nama_lengkap as fullname',
                )->first();

        if ($this->selectedLab) {
            $this->laborders = DB::table('lab_results as lab')
                ->where('lab.order_id', '=', $this->selectedLab->labid)
                ->select(
                    'lab.tes_kode as code', 'lab.tes_nama as name',
                    'lab.nilai as value', 'lab.unit as unit',
                )->get();
        }

        $this->dispatch('open-modal', id: 'manage-laborders');
    }

    public function showPrescription($serviceid) {
        $this->selectedId = $serviceid;

        $this->prescriptions = DB::table('prescriptions as prc')
            ->where('prc.service_id', '=', $serviceid)
            ->select(
                'prc.nama_obat as name', 'prc.ferkuensi as frequency',
                'prc.kuantitas as quantity'
            )->get();

        $this->medicines = DB::table('medicines as mdc')
                ->select(
                    'mdc.id', 'mdc.nama as name'
                )->get()->map(function($each){
                    return [
                        'label' => $each->name, 'value' => $each->id,
                        'disabled' => false,
                    ];
                })->toArray();

        $this->dispatch('open-modal', id: 'manage-prescription');
    }

    public function showDetail($serviceid) {
        $this->selectedId = $serviceid;
        $this->procedures = DB::table('procedures as pro')
            ->where('pro.service_id', '=', $serviceid)
            ->select(
                'pro.nama_prosedur as name', 
                'pro.detil_prosedur as detail',
            )->get();

        $this->selectedLab = DB::table('lab_orders as lab')
            ->where('lab.service_id', '=', $serviceid)
            ->select(
                'lab.id as labid'
            )->first();
        $this->selectedService = DB::table('service_cares as srv')
                ->where('srv.id', '=', $serviceid)
                ->select(
                    'srv.nomor_rekam_medis as mrn', 'srv.nama_lengkap as fullname',
                )->first();

        if ($this->selectedLab) {
            $this->laborders = DB::table('lab_results as lab')
                ->where('lab.order_id', '=', $this->selectedLab->labid)
                ->select(
                    'lab.tes_kode as code', 'lab.tes_nama as name',
                    'lab.nilai as value', 'lab.unit as unit',
                )->get();
        }

        $this->prescriptions = DB::table('prescriptions as prc')
            ->where('prc.service_id', '=', $serviceid)
            ->select(
                'prc.nama_obat as name', 'prc.ferkuensi as frequency',
                'prc.kuantitas as quantity'
            )->get();

        $this->dispatch('open-modal', id: 'manage-detail');
    }

    public function saveProcedure() {
        $this->validate([
            'procedureName' => 'required|max:255',
            'procedureDetail' => 'required',
        ]);

        DB::beginTransaction();
        try {
            DB::table('procedures')
                ->insert([
                    'service_id' => $this->selectedId,
                    'nama_prosedur' => $this->procedureName,
                    'detil_prosedur' => $this->procedureDetail,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-procedures');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambah data',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function saveLaborder() {
        $this->validate([
            'sampleType' => 'required|max:100',
            'codeTest' => 'required|max:50',
            'nameTest' => 'required|max:255',
            'valueTest' => 'required|max:255',
            'unit' => 'required|max:50',
            'referenceRange' => 'required|max:100',
        ]);

        DB::beginTransaction();
        try {
            $labid = 0;
            if (!$this->selectedLab) {
                $now = Carbon::now();
                // insert lab orders
                $labid = DB::table('lab_orders')
                    ->insertGetId([
                        'service_id' => $this->selectedId,
                        'nomor_rekam_medis' => $this->selectedService->mrn,
                        'nama_pasien' => $this->selectedService->fullname,
                        'nama_dokter' => session('fullname'),
                        'tanggal_order' => $now,
                        'status_order' => 'Selesai',
                    ]);
            } else {
                $labid = $this->selectedLab->labid;
            }
            DB::table('lab_results')
                ->insert([
                    'order_id' => $labid,
                    'sampel_type' => $this->sampleType,
                    'tes_kode' => $this->codeTest,
                    'tes_nama' => $this->nameTest,
                    'nilai' => $this->valueTest,
                    'unit' => $this->unit,
                    'rentang_referensi' => $this->referenceRange,
                    'status' => 'Final',
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-laborders');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambah data',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function savePrescription() {
        $this->validate([
            'medicine' => 'required',
            'frequency' => 'required|max:50',
            'quantity' => 'required|integer',
            'usage' => 'required|integer',
        ]);

        $dataMedicine = DB::table('medicines as mdc')
            ->leftJoin('inventory as inv', 'inv.medicine_id', '=', 'mdc.id')
            ->where('mdc.id', '=', $this->medicine)
            ->select(
                'mdc.nama as name', 'mdc.bentuk_dosis as dosage',
                'mdc.kekuatan_dosis as strong_dosage', 'inv.jumlah_stok as stock',
                'inv.minimal_stok as minimal', 'inv.nomor_batch as batchnumber'
            )->first();

        // Jika gagal mendapatkan data obat
        if (!$dataMedicine) {
            $this->dispatch('close-modal', id: 'manage-prescription');
            $this->dispatch('show-toast', [
                "type" => "error",
                "message" => "Data obat tidak ditemukan!",
            ]);
            return;
        }

        $newInventoryStock = (int) $dataMedicine->stock - $this->quantity;
        $minimalStock = (int) $dataMedicine->minimal;

        if ($newInventoryStock <= $minimalStock) {
            $this->dispatch('close-modal', id: 'manage-prescription');
            $this->dispatch('show-toast', [
                "type" => "warning",
                "message" => "Data obat mencapai batas minimal stok!",
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('prescriptions')
                ->insert([
                    'service_id' => $this->selectedId,
                    'nomor_batch' => $dataMedicine->batchnumber,
                    'nama_obat' => $dataMedicine->name,
                    'kekuatan_dosis' => $dataMedicine->strong_dosage,
                    'bentuk_dosis' => $dataMedicine->dosage,
                    'ferkuensi' => $this->frequency,
                    'kuantitas' => $this->quantity,
                    'waktu_pemakaian' => $this->usage,
                    'intruksi_khusus' => $this->instruction,
                ]);

            $inventoryId = DB::table('inventory as inv')
                ->where('inv.medicine_id', '=', $this->medicine)
                ->select('inv.id')->first()->id;

            DB::table('inventory as inv')
                ->where('inv.id', '=', $inventoryId)
                ->update([
                    'jumlah_stok' => $newInventoryStock,
                ]);
            
            DB::table('stock_adjusments')
                ->insert([
                    'inventory_id' => $inventoryId,
                    'jenis_penyesuaian' => 'Kurang',
                    'jumlah_penyesuaian' => $this->quantity,
                    'catatan' => 'penjualan',
                    'disesuaikan_oleh' => 'SYSTEM'
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-prescription');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambah data',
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
        $this->selectedLab = null;
        $this->selectedService = null;

        $this->procedureName = '';
        $this->procedureDetail = '';

        $this->sampleType = '';
        $this->codeTest = '';
        $this->nameTest = '';
        $this->valueTest = '';
        $this->unit = '';
        $this->referenceRange = '';

        $this->medicine = '';
        $this->frequency = '';
        $this->quantity = '';
        $this->usage = '';
        $this->instruction = '';

        $this->procedures = [];
        $this->medicines = [];
        $this->prescriptions = [];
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

        return view('livewire.pages.care-plan', $data);
    }
}
