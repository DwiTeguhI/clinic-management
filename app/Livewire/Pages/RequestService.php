<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class RequestService extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedId;
    public $selectedService;

    public $reject;
    public $staffname;
    public $timeStart;
    public $timeEnd;
    public $note;

    public function showReject($serviceid) {
        $this->selectedId = $serviceid;

        $this->dispatch('open-modal', id: 'manage-reject');
    }

    public function showConfirm($serviceid) {
        $this->selectedId = $serviceid;
        $queryService = DB::table('service_cares as srv')
            ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
            ->where('srv.id', '=', $serviceid)
            ->select(
                'srv.nama_staff as staffname', 'srv.id_staff as staffid',
                'hvst.tanggal_kunjungan as visitdate',
            )->first();

        $this->staffname = $queryService->staffname;
        $this->selectedService = $queryService;

        $this->dispatch('open-modal', id: 'manage-confirm');
    }

    public function doReject() {
        $this->validate([
            'reject' => 'required',
        ]);

        try {
            DB::table('home_visits')
                ->where('service_id', '=', $this->selectedId)
                ->update([
                    'status' => 'Ditolak',
                    'catatan_status' => $this->reject,
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-reject');
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Berhasil menolak pengajuan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        }
    }

    public function doConfirm() {
        $this->validate([
            'timeStart' => 'required',
            'timeEnd' => 'required',
        ]);

        $scheduleStaff = DB::table('staff_shifts')
            ->where('staff_id', '=', $this->selectedService->staffid)
            ->where('tanggal_shift', '=', $this->selectedService->visitdate)
            ->where('jenis_shift', '=', 'Kunjungan Rumah')
            ->select('id')->first();

        if (!$scheduleStaff) {
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Terjadi kesalahan saat mengambil data jadwal',
            ]);
            return;
        }

        try {
            $scheduleid = DB::table('shift_schedules')
                ->insertGetId([
                    'shift_id' => $scheduleStaff->id,
                    'waktu_mulai' => $this->timeStart,
                    'waktu_selesai' => $this->timeEnd,
                    'catatan' => $this->note,
                ]);

            DB::table('home_visits')
                ->where('service_id', '=', $this->selectedId)
                ->update([
                    'schedule_id' => $scheduleid,
                    'status' => 'Dikonfirmasi',
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-confirm');
            $this->dispatch('show-toast', [
                'type' => 'warning',
                'message' => 'Berhasil mengkonfirmasi data!'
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
    public function resetData() {
        $this->selectedId = null;
        $this->selectedService = null;

        $this->reject = '';
        $this->staffname = '';
        $this->timeStart = '';
        $this->timeEnd = '';
        $this->note = '';
    }

    public function render() {
        $services = DB::table('service_cares as srv')
            ->leftJoin('home_visits as hvst', 'hvst.service_id', '=', 'srv.id')
            ->where('srv.jenis_layanan', '=', 'Homecare')
            ->whereIn('hvst.status', ['Pengajuan', 'Ditolak']);

        if(strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $services = $services->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(srv.nomor_rekam_medis) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(srv.nama_lengkap) LIKE ?', ["%$insearch%"]);
            });
        }

        $services = $services->orderBy('hvst.updated_at', 'desc')
            ->select(
                'srv.id', 'srv.nomor_rekam_medis as mrn', 'srv.nama_lengkap as fullname',
                'srv.nomor_telepon as phone', 'srv.nama_staff as staffname',
                'hvst.tanggal_kunjungan as visitdate', 'hvst.status',
                'hvst.catatan_status as status_note',
            )->paginate(5);

        $data = [
            "breadcrumbs" => [["name" => "Pengajuan Kunjungan", "url" => ""]],
            "services" => $services,
        ];

        return view('livewire.pages.request-service', $data);
    }
}
