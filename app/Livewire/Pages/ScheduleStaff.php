<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ScheduleStaff extends Component
{
    use WithPagination;

    public string $search = '';

    public $selectedId;

    public $staff;
    public $typeSchedule;
    public $dateSchedule;
    public $startSchedule;
    public $endSchedule;
    public $note;

    public array $staffArr = [];
    public array $typeArr = [];

    public function mount() {
        $this->staffArr = DB::table('staff as stf')
            ->leftJoin('users as usr', 'stf.userid', '=', 'usr.id')
            ->whereNotIn('usr.role', ['owner', 'pasien'])
            ->select(
                'stf.id', 'stf.nama_lengkap as fullname',
                'usr.role'
            )->get()->map(function($each) {
                $label = $each->fullname . "( " . $each->role . " )";
                return ["label" => $label, "value" => $each->id, "disabled" => false];
            })->toArray();

        $this->typeArr = [
            ["label" => "Hanya Klinik", "value" => "Hanya Klinik", "disabled" => false],
            ["label" => "Kunjungan Rumah", "value" => "Kunjungan Rumah", "disabled" => false],
            ["label" => "Libur", "value" => "Libur", "disabled" => false],
        ];
    }

    public function save() {
        if ($this->selectedId) {
            $this->update();
        } else {
            $this->store();
        }
    }

    public function doEdit($scheduleid) {
        $this->selectedId = $scheduleid;
        
        $querySchedule = DB::table('staff_shifts as stf')
            ->where('stf.id', '=', $scheduleid)
            ->select(
                'stf.tanggal_shift as date', 'stf.waktu_mulai as start',
                'stf.waktu_selesai as end', 'stf.jenis_shift as type',
                'stf.catatan as note', 'stf.staff_id as staffid',
            )->first();

        $this->staff = $querySchedule->staffid;
        $this->dateSchedule = $querySchedule->date;
        $this->startSchedule = $querySchedule->start;
        $this->endSchedule = $querySchedule->end;
        $this->typeSchedule = $querySchedule->type;
        $this->note = $querySchedule->note;

        $this->dispatch('open-modal', id: 'manage-schedule');
    }

    private function store() {
        $this->validate([
            'dateSchedule' => 'required|date',
            'typeSchedule' => 'required',
            'staff' => 'required'
        ]);

        DB::beginTransaction();
        try {
            DB::table('staff_shifts')
                ->insert([
                    'staff_id' => $this->staff,
                    'tanggal_shift' => $this->dateSchedule,
                    'waktu_mulai' => $this->startSchedule,
                    'waktu_selesai' => $this->endSchedule,
                    'jenis_shift' => $this->typeSchedule,
                    'catatan' => $this->note,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-schedule');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Jadwal berhasil dibuat',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    private function update() {
        $this->validate([
            'dateSchedule' => 'required|date',
            'typeSchedule' => 'required',
            'staff' => 'required'
        ]);

        DB::beginTransaction();
        try {
            DB::table('staff_shifts as stf')
                ->where('stf.id', '=', $this->selectedId)
                ->update([
                    'tanggal_shift' => $this->dateSchedule,
                    'waktu_mulai' => $this->startSchedule,
                    'waktu_selesai' => $this->endSchedule,
                    'jenis_shift' => $this->typeSchedule,
                    'catatan' => $this->note,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-schedule');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah jadwal'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function doConfirmDelete($scheduleid) {
        $this->selectedId = $scheduleid;
        $this->dispatch('open-modal', id: 'confirm-delete');
    }

    public function doDestroy() {
        DB::beginTransaction();
        try {
            DB::table('staff_shifts')
                ->where('id', '=', $this->selectedId)
                ->delete();

            DB::commit();
            $this->dispatch('close-modal', id: 'confirm-delete');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menghapus jadwal',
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

        $this->staff = '';
        $this->typeSchedule = '';
        $this->dateSchedule = '';
        $this->startSchedule = '';
        $this->endSchedule = '';
        $this->note = '';
    }

    public function render() {
        $schedules = DB::table('staff_shifts as shft');

        if (strlen($this->search)) {
            $insearch = $this->search;
            $schedules = $schedules->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(stf.nama_lengkap) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(stf.jabatan) LIKE ?', ["%$insearch%"]);
            });
        }

        $schedules = $schedules
            ->leftJoin('staff as stf', 'shft.staff_id', '=', 'stf.id')
            ->leftJoin('users as usr', 'stf.userid', '=', 'usr.id')
            ->orderBy('shft.tanggal_shift', 'desc')
            ->select(
                'shft.id', 'shft.tanggal_shift as date', 'shft.waktu_mulai as start',
                'shft.waktu_selesai as end', 'shft.jenis_shift as type',
                'stf.nama_lengkap as fullname', 'stf.jabatan as position', 
                'usr.role', 'stf.id as staffid', 'usr.id as userid',
            )->paginate(5);

        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Jadwal Staff']],
            'schedules' => $schedules,
        ];

        return view('livewire.pages.schedule-staff', $data);
    }
}
