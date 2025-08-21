<?php

namespace App\Livewire\Pages;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Orders extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedId;
    public $selectedShift;

    public $staffname;
    public $requestDate;
    public $address;

    public function showOrder($orderid) {
        $user = Auth::user();
        $this->selectedId = $orderid;

        $queryShift = DB::table('staff_shifts as shf')
            ->leftJoin('staff as stf', 'shf.staff_id', '=', 'stf.id')
            ->where('shf.id', '=', $orderid)
            ->select(
                'stf.id as staffid', 'stf.nama_lengkap as staffname',
                'shf.tanggal_shift as visitdate',
            )->first();

        $queryPatient = DB::table('patients as ptn')
            ->leftJoin('users as usr', 'ptn.userid', '=', 'usr.id')
            ->leftJoin('patient_addresses as adr', function(JoinClause $join){
                $join->on('adr.patient_id', '=', 'ptn.id')
                    ->orderBy('adr.alamat_utama', 'desc')
                    ->orderBy('adr.created_at', 'desc')
                    ->limit(1);
            })->where('usr.id', '=', $user->id)
            ->select(
                'adr.alamat as address',
            )->first();

        $this->staffname = $queryShift->staffname;
        $this->requestDate = $queryShift->visitdate;
        $this->address = $queryPatient->address;
        $this->selectedShift = $queryShift;

        $this->dispatch('open-modal', id: 'manage-order');
    }

    public function doOrder() {
        try {
            $user = Auth::user();
            $patient = DB::table('patients as ptn')
                ->where('ptn.userid', '=', $user->id)
                ->select(
                    'ptn.nomor_rekam_medis as mrn', 'ptn.nik',
                    'ptn.nama_lengkap as fullname', 'ptn.nomor_telepon as phone',
                )->first();


            $serviceid = DB::table('service_cares')
                ->insertGetId([
                    'nomor_rekam_medis' => $patient->mrn,
                    'nik' => $patient->nik,
                    'nama_lengkap' => $patient->fullname,
                    'nomor_telepon' => $patient->phone,
                    'id_staff' => $this->selectedShift->staffid,
                    'nama_staff' => $this->selectedShift->staffname,
                    'jenis_layanan' => 'Homecare',
                ]);

            DB::table('home_visits')
                ->insert([
                    'service_id' => $serviceid,
                    'tanggal_kunjungan' => $this->selectedShift->visitdate,
                    'status' => 'Pengajuan',
                ]);

            DB::commit();
            $this->dispatch('close-modal', id: 'manage-order');
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengajukan jadwal pemeriksaan! Silahkan cek di menu riwayat'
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
        $this->selectedShift = null;

        $this->staffname = '';
        $this->requestDate = '';
        $this->address = '';
    }

    public function render() {
        $schedules = DB::table('staff_shifts as shf')
            ->leftJoin('staff as stf', 'shf.staff_id', '=', 'stf.id')
            ->leftJoin('users as usr', 'stf.userid', '=', 'usr.id')
            ->where(function(Builder $query) {
                $query->whereDate('shf.tanggal_shift', '>', Carbon::today())
                    ->orWhere(function(Builder $subquery) {
                        $subquery->whereDate('shf.tanggal_shift', '=', Carbon::today())
                            ->whereTime('shf.waktu_selesai', '>=', Carbon::now()->toTimeString());
                    });
            })
            ->whereIn('usr.role', ['dokter', 'perawat'])
            ->where('shf.jenis_shift', '=', 'Kunjungan Rumah');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $schedules = $schedules->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(stf.nama_lengkap) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(stf.spesialis) LIKE ?', ["%$insearch%"]);
            });
        }

        $schedules = $schedules->orderBy('shf.created_at', 'desc')
            ->select(
                'shf.id', 'stf.id as staffid', 'shf.tanggal_shift as date',
                'shf.waktu_mulai as start', 'shf.waktu_selesai as end',
                'shf.status_aktif as status', 'stf.nama_lengkap as doktername',
                'usr.role', 'stf.spesialis as specialist',
            )->paginate(5);

        $data = [
            "breadcrumbs" => [['name' => 'Registrasi Pasien', 'url' => '']],
            "schedules" => $schedules,
        ];

        return view('livewire.pages.orders', $data);
    }
}
