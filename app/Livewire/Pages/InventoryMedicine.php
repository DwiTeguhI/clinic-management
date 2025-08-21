<?php

namespace App\Livewire\Pages;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryMedicine extends Component
{
    use WithPagination;

    public $selectedMedicine;
    public $lastAdjustmentData = [];
    public string $search = '';
    public ?string $selectedId = null;
    public ?string $invId = null;

    public ?string $dosageForm;
    public array $dosageFormArr;

    public ?string $isRecipe;
    public array $isRecipeArr;

    public ?string $typeAdjustment;
    public array $typeAdjustmentArr;

    public string $name;
    public string $genericName;
    public string $brand;
    public string $dosageStrength;
    public string $unit;
    public string $description;
    public string $sideEffects;
    public string $contraindications;
    public string $storageCondition;

    public string $batchnumber;
    public string $dateOfManufacture;
    public string $expired;
    public ?int $stockAmount;
    public ?int $stockMinimal;
    public ?int $stockAdjustment;
    public string $noteAdjustment;
    public string $purchasePrice;
    public string $sellingPrice;

    protected function rules() {
        return [
            'name' => 'required|min:3|max:200',
            'genericName' => 'required|min:3|max:200',
            'brand' => 'required|min:3|max:200',
            'dosageForm' => 'required',
            'dosageStrength' => 'required|max:50',
            'unit' => 'required|max:20',
            'description' => 'required',
            'sideEffects' => 'required',
            'storageCondition' => 'required',
            'isRecipe' => 'required',
            'batchnumber' => 'required',
            'dateOfManufacture' => 'required',
            'expired' => 'required',
            'purchasePrice' => 'required',
            'sellingPrice' => 'required',
        ];
    }

    public function mount() {
        $this->dosageFormArr = [
            ['label' => 'Tablet', 'value' => 'Tablet', 'disabled' => false],
            ['label' => 'Kapsul', 'value' => 'Kapsul', 'disabled' => false],
            ['label' => 'Sirup', 'value' => 'Sirup', 'disabled' => false],
            ['label' => 'Suntik', 'value' => 'Suntik', 'disabled' => false],
            ['label' => 'Krim', 'value' => 'Krim', 'disabled' => false],
            ['label' => 'Salep', 'value' => 'Salep', 'disabled' => false],
            ['label' => 'Inhaler', 'value' => 'Inhaler', 'disabled' => false],
            ['label' => 'Lain', 'value' => 'Lain', 'disabled' => false],
        ];

        $this->isRecipeArr = [
            ['label' => 'Menggunakan', 'value' => '1', 'disabled' => false],
            ['label' => 'Tidak Menggunakan', 'value' => '0', 'disabled' => false],
        ];

        $this->typeAdjustmentArr = [
            ['label' => 'Tambah', 'value' => 'Tambah', 'disabled' => false],
            ['label' => 'Kurang', 'value' => 'Kurang', 'disabled' => false],
            ['label' => 'Kadaluarsa', 'value' => 'Kadaluarsa', 'disabled' => false],
        ];
    }

    public function save() {
        if ($this->selectedId) {
            $this->doUpdate();
        } else {
            $this->doInsert();
        }
    }

    public function doEdit($id) {
        $this->selectedId = $id;
        $medicine = DB::table('medicines as mdc')
            ->leftJoin('inventory as inv', 'inv.medicine_id', '=', 'mdc.id')
            ->where('mdc.id', '=', $this->selectedId)
            ->select(
                'mdc.nama', 'mdc.nama_generik', 'mdc.nama_brand', 'mdc.bentuk_dosis',
                'mdc.kekuatan_dosis', 'mdc.unit', 'mdc.deskripsi', 'mdc.efek_samping',
                'mdc.kontraindikasi', 'mdc.kondisi_penyimpanan', 'mdc.menggunakan_resep',
                'inv.nomor_batch', 'inv.tanggal_pembuatan', 'inv.kadaluarsa', 'inv.jumlah_stok',
                'inv.minimal_stok', 'inv.harga_beli', 'inv.harga_unit', 'inv.id as inventory_id'
            )->limit(1)->first();

        $this->invId = $medicine->inventory_id;
        $this->name = $medicine->nama;
        $this->genericName = $medicine->nama_generik;
        $this->brand = $medicine->nama_brand;
        $this->dosageForm = $medicine->bentuk_dosis;
        $this->dosageStrength = $medicine->kekuatan_dosis;
        $this->unit = $medicine->unit;
        $this->description = $medicine->deskripsi;
        $this->sideEffects = $medicine->efek_samping;
        $this->contraindications = $medicine->kontraindikasi;
        $this->storageCondition = $medicine->kondisi_penyimpanan;
        $this->isRecipe = $medicine->menggunakan_resep;
        $this->batchnumber = $medicine->nomor_batch;
        $this->dateOfManufacture = $medicine->tanggal_pembuatan;
        $this->expired = $medicine->kadaluarsa;
        $this->stockAmount = $medicine->jumlah_stok;
        $this->stockMinimal = $medicine->minimal_stok;
        $this->purchasePrice = $medicine->harga_beli;
        $this->sellingPrice = $medicine->harga_unit;

        $this->dispatch('open-modal', id: 'manage-data');
    }

    private function doInsert() {
        $this->validate();

        DB::beginTransaction();
        try {
            $medicineId = DB::table('medicines')->insertGetId([
                'nama' => $this->name,
                'nama_generik' => $this->genericName,
                'nama_brand' => $this->brand,
                'bentuk_dosis' => $this->dosageForm,
                'kekuatan_dosis' => $this->dosageStrength,
                'unit' => $this->unit,
                'deskripsi' => $this->description,
                'efek_samping' => $this->sideEffects,
                'kontraindikasi' => $this->contraindications,
                'kondisi_penyimpanan' => $this->storageCondition,
                'menggunakan_resep' => $this->isRecipe,
            ]);

            $inventoryId = DB::table('inventory')->insertGetId([
                'medicine_id' => $medicineId,
                'nomor_batch' => $this->batchnumber,
                'tanggal_pembuatan' => $this->dateOfManufacture,
                'kadaluarsa' => $this->expired,
                'jumlah_stok' => $this->stockAmount,
                'minimal_stok' => $this->stockMinimal,
                'harga_beli' => $this->purchasePrice,
                'harga_unit' => $this->sellingPrice,
                'tanggal_pembelian' => Carbon::now(),
            ]);

            DB::table('stock_adjusments')->insert([
                'inventory_id' => $inventoryId,
                'jenis_penyesuaian' => 'Tambah',
                'jumlah_penyesuaian' => $this->stockAmount,
                'catatan' => 'stok awal',
                'disesuaikan_oleh' => Auth::user()->username,
            ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'manage-data');
        }
    }

    private function doUpdate() {
        $this->validate();

        DB::beginTransaction();
        try {
            DB::table('medicines')
                ->where('id', $this->selectedId)
                ->update([
                    'nama' => $this->name,
                    'nama_generik' => $this->genericName,
                    'nama_brand' => $this->brand,
                    'bentuk_dosis' => $this->dosageForm,
                    'kekuatan_dosis' => $this->dosageStrength,
                    'unit' => $this->unit,
                    'deskripsi' => $this->description,
                    'efek_samping' => $this->sideEffects,
                    'kontraindikasi' => $this->contraindications,
                    'kondisi_penyimpanan' => $this->storageCondition,
                    'menggunakan_resep' => $this->isRecipe,
                ]);
            
            DB::table('inventory')
                ->where('id', $this->invId)
                ->update([
                    'nomor_batch' => $this->batchnumber,
                    'tanggal_pembuatan' => $this->dateOfManufacture,
                    'kadaluarsa' => $this->expired,
                    'jumlah_stok' => $this->stockAmount,
                    'minimal_stok' => $this->stockMinimal,
                    'harga_beli' => $this->purchasePrice,
                    'harga_unit' => $this->sellingPrice,
                ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah data!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'manage-data');
        }
    }

    public function doConfirmDelete($id) {
        $this->selectedId = $id;
        $this->dispatch('open-modal', id: 'confirm-delete');
    }

    public function doDestroy() {
        try {
            if ($this->selectedId) {
                DB::table('medicines')->where('id', '=', $this->selectedId)
                    ->delete();

                $this->dispatch('show-toast', [
                    'type' => 'success',
                    'message' => 'Berhasil menghapus data!'
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage()
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'confirm-delete');
        }
    }

    public function doShowDetail($id) {
        $this->selectedId = $id;
        $this->selectedMedicine = DB::table('medicines as mdc')
            ->leftJoin('inventory as inv', 'inv.medicine_id', '=', 'mdc.id')
            ->where('mdc.id', '=', $this->selectedId)
            ->select(
                'mdc.nama', 'mdc.nama_generik', 'mdc.nama_brand', 'mdc.bentuk_dosis',
                'mdc.kekuatan_dosis', 'mdc.unit', 'mdc.deskripsi', 'mdc.efek_samping',
                'mdc.kontraindikasi', 'mdc.kondisi_penyimpanan', 'mdc.menggunakan_resep',
                'inv.nomor_batch', 'inv.tanggal_pembuatan', 'inv.kadaluarsa', 'inv.jumlah_stok',
                'inv.minimal_stok', 'inv.harga_beli', 'inv.harga_unit', 'inv.id as inventory_id'
            )->limit(1)->first();
        $this->dispatch('open-modal', id: 'detail-data');
    }

    /**
     * @param id is inventory id
     */
    public function doShowStock($id) {
        $this->invId = $id;
        $this->lastAdjustmentData = DB::table('stock_adjusments as st')
            ->where('inventory_id', '=', $this->invId)
            ->select(
                'st.jenis_penyesuaian as type', 'st.jumlah_penyesuaian as adjustment', 
                'st.catatan as note', 'st.disesuaikan_oleh as user', 'st.disesuaikan_tanggal as date'
            )->orderBy('id', 'desc')->limit(3)->get();

        $inventoryData = DB::table('inventory as inv')
                ->where('inv.id', '=', $this->invId)
                ->select('inv.jumlah_stok as amount', 'inv.minimal_stok as minimal')
                ->first();
        
        $this->stockAmount = $inventoryData->amount;
        $this->stockMinimal = $inventoryData->minimal;

        $this->dispatch('open-modal', id: 'manage-stock');
    }

    public function doAdjustmentStock() {
        $this->validate([
            'stockAmount' => 'required|numeric',
            'stockMinimal' => 'required|numeric',
            'stockAdjustment' => 'required|numeric',
            'typeAdjustment' => 'required',
            'noteAdjustment' => 'required',
        ]);

        $minimal = (int) $this->stockMinimal;
        $current = (int) $this->stockAmount;
        $adjust = (int) $this->stockAdjustment;

        $amount = 0;
        if (in_array(Str::upper($this->typeAdjustment),['KURANG', 'KADALUARSA'])) {
            $amount = ($current - $adjust) < 0 
                ? 0 
                : ($current - $adjust);
        } else {
            $amount = ($current + $adjust);
        }

        if ($amount < $minimal) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Total penyesuaian stok tidak boleh kurang dari minimal stok'
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('stock_adjusments')->insert([
                'inventory_id' => $this->invId,
                'jenis_penyesuaian' => $this->typeAdjustment,
                'jumlah_penyesuaian' => $adjust,
                'catatan' => $this->noteAdjustment,
                'disesuaikan_oleh' => Auth::user()->username,
            ]);
    
            DB::table('inventory')
                ->where('id', '=', $this->invId)
                ->update([
                    'jumlah_stok' => $amount,
                ]);
            
            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menyesuaikan stok data!'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Gagal : ' . $e->getMessage(),
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'manage-stock');
        }

    }

    #[On('close-modal')]
    public function doResetForm() {
        $this->doReset();
    }

    private function doReset() {
        $this->selectedId = null;
        $this->invId = null;
        $this->selectedMedicine = null;
        $this->typeAdjustment = null;
        $this->lastAdjustmentData = [];

        $this->name = '';
        $this->genericName = '';
        $this->brand = '';
        $this->dosageForm = '';
        $this->dosageStrength = '';
        $this->unit = '';
        $this->description = '';
        $this->sideEffects = '';
        $this->contraindications = '';
        $this->storageCondition = '';
        $this->isRecipe = '';
        $this->batchnumber = '';
        $this->dateOfManufacture = '';
        $this->expired = '';
        $this->stockAmount = null;
        $this->stockMinimal = null;
        $this->stockAdjustment = null;
        $this->noteAdjustment = '';
        $this->purchasePrice = '';
        $this->sellingPrice = '';
    }

    public function render() {
        $medicines = DB::table('medicines as mdc')
            ->leftJoin('inventory as inv', 'inv.medicine_id', '=', 'mdc.id');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $medicines = $medicines->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(mdc.nama_generik) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(inv.nomor_batch) LIKE ?', ["%$insearch%"]);
            });
        }
        
        $medicines = $medicines->select(
            'mdc.id', 'mdc.nama as name', 'mdc.nama_generik as generic_name', 
            'inv.nomor_batch as batchnumber',
            'inv.kadaluarsa as expired', 'inv.jumlah_stok as stock',
            'inv.harga_unit AS price', 'inv.id as inventory_id'
        )->paginate(5);

         $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Penyimpanan Obat']],
            'medicines' => $medicines,
        ];
        return view('livewire.pages.inventory-medicine', $data);
    }
}
