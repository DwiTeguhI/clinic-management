<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Department extends Component
{
    use WithPagination;

    public $search = '';

    public ?string $selectedId = null;
    public string $departCode;
    public string $departName;

    public ?string $departStatus = "1";
    public array $statusOptions;

    protected function rules() {
        return [
            'departCode' => 'required|min:3|max:10',
            'departName' => 'required|min:3|max:50',
            'departStatus' => 'required'
        ];
    }

    public function mount() {
        $this->statusOptions = [
            ["label" => "Aktif", "value" => "1", "disabled" => false],
            ["label" => "Tidak Aktif", "value" => "0", "disabled" => false],
        ];
    }

    public function doEdit($departid) {
        $this->selectedId = $departid;
        $department = DB::table('departements')
            ->where('code', '=', $this->selectedId)
            ->select('*')->limit(1)->first();

        $this->departCode = $department->code;
        $this->departName = $department->nama;
        $this->departStatus = $department->status_aktif;

        $this->dispatch('open-modal', id: 'manage-data');
    }

    public function save() {
        if ($this->selectedId) {
            // do update
            $this->doUpdate();
        } else {
            // do insert
            $this->doInsert();
        }
    }

    private function doInsert() {
        $this->validate();

        $queryDepartment = DB::table('departements')
            ->where('code', '=', $this->departCode)
            ->first();

        if ($queryDepartment) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Kode departemen sudah ada, silahkan gunakan kode lain!'
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            DB::table('departements')->insert([
                'code' => $this->departCode,
                'nama' => $this->departName,
                'status_aktif' => $this->departStatus,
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
                'message' => 'Error : ' . $e->getMessage()
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'manage-data');
        }
    }

    private function doUpdate() {
        $this->validate();

        DB::beginTransaction();
        try {
            DB::table('departements')
                ->where('code', $this->selectedId)
                ->update([
                    'nama' => $this->departName,
                    'status_aktif' => $this->departStatus,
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
                'message' => 'Error : ' . $e->getMessage()
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'manage-data');
        }
    }

    public function doConfirmDelete($departid) {
        $this->selectedId = $departid;
        $this->dispatch('open-modal', id: 'confirm-delete');
    }

    public function doDestroy() {
        try {
            if ($this->selectedId) {
                DB::table('departements')->where('code', '=', $this->selectedId)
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

    /**
     * This will listen for close-modal
     */
    #[On('close-modal')]
    public function doResetForm() {
        $this->doReset();
    }

    private function doReset() {
        $this->selectedId = null;
        $this->departStatus = '1';
        $this->departName = '';
        $this->departCode = '';
    }

    public function render() {
        $departments = DB::table('departements');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $departments = $departments->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(departements.code) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(departements.nama) LIKE ?', ["%$insearch%"]);
            });
        }

        $departments = $departments->orderBy('nama', 'asc')
            ->orderBy('created_at', 'desc')
            ->select('*')->paginate(5);

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Departemen']],
            'departments' => $departments,
        ];
        
        return view('livewire.pages.department', $data);
    }
}
