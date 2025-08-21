<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Staff extends Component
{
    use WithPagination;

    public string $search = '';

    public ?string $selectedId = null;

    public string $username;
    public string $email;
    public string $password;
    public string $role;

    public string $password_confirmation;

    public string $fullname;
    public ?string $sipNumber = '';
    public ?string $specialist = '';
    public ?string $position = '';
    public ?string $department = '';
    public string $phonenumber;
    public string $isActive;

    public array $roleArr;
    public array $statusArr;
    public $departments;

    public function rules() {
        return [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email|min:8|max:100',
            'password' => 'required|min:6',
            'role' => 'required',
            'fullname' => 'required|min:4|max:100',
            'sipNumber' => 'max:30',
            'specialist' => 'max:50',
            'position' => 'max:50',
            'department' => 'max:50',
            'phonenumber' => 'required|numeric|digits_between:12,15',
            'isActive' => 'required',
        ];
    }

    public function mount() {
        $this->roleArr = [
            ['label' => 'owner', 'value' => 'owner', 'disabled' => false],
            ['label' => 'admin', 'value' => 'admin', 'disabled' => false],
            ['label' => 'dokter', 'value' => 'dokter', 'disabled' => false],
            ['label' => 'perawat', 'value' => 'perawat', 'disabled' => false],
            ['label' => 'pasien', 'value' => 'pasien', 'disabled' => false],
        ];

        $this->statusArr = [
            ['label' => 'Aktif', 'value' => '1', 'disabled' => false],
            ['label' => 'Tidak Aktif', 'value' => '0', 'disabled' => false],
        ];

        $this->departments = DB::table('departements as dprt')
            ->where('status_aktif', '=', 1)
            ->select('dprt.nama')->get()->map(function($item) {
                return ['label' => $item->nama, 'value' => $item->nama, 'disabled' => false];
            })->toArray();
    }

    public function save() {
        if ($this->selectedId) {
            $this->doUpdate();
        } else {
            $this->doInsert();
        }
    }

    private function doInsert() {
        $this->validate();

        DB::beginTransaction();
        try {
            $userid = DB::table('users')
                ->insertGetId([
                    'username' => $this->username,
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    'role' => $this->role,
                ]);

            DB::table('staff')->insert([
                'userid' => $userid,
                'nama_lengkap' => $this->fullname,
                'nomor_sip' => $this->sipNumber,
                'spesialis' => $this->specialist,
                'jabatan' => $this->position,
                'departemen' => $this->department,
                'nomor_telepon' => $this->phonenumber,
                'status_aktif' => $this->isActive,
            ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil menambahkan data!',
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

    public function doEdit($userid) {
        $this->selectedId = $userid;
        $user = DB::table('users as usr')
            ->leftJoin('staff as stf', 'stf.userid', '=', 'usr.id')
            ->where('usr.id', '=', $this->selectedId)
            ->select(
                'usr.username', 'usr.password', 'usr.email', 'usr.role',
                'stf.nama_lengkap', 'stf.nomor_sip', 'stf.spesialis', 
                'stf.jabatan', 'stf.departemen', 'stf.nomor_telepon', 
                'stf.status_aktif'
            )->limit(1)->first();

        $this->username = $user->username;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->fullname = $user->nama_lengkap;
        $this->sipNumber = $user->nomor_sip;
        $this->specialist = $user->spesialis;
        $this->position = $user->jabatan;
        $this->department = $user->departemen;
        $this->phonenumber = $user->nomor_telepon;
        $this->isActive = $user->status_aktif;

        $this->dispatch('open-modal', id: 'manage-data');
    }

    private function doUpdate() {
        $this->validate(array_filter($this->rules(), function($key) {
                return $key !== 'password';
        }, ARRAY_FILTER_USE_KEY));

        DB::beginTransaction();
        try {
            DB::table('users')
                ->where('id', '=', $this->selectedId)
                ->update([
                    'username' => $this->username,
                    'email' => $this->email,
                    'role' => $this->role
                ]);

            DB::table('staff')
                ->where('userid', '=', $this->selectedId)
                ->update([
                    'nama_lengkap' => $this->fullname,
                    'nomor_sip' => $this->sipNumber,
                    'spesialis' => $this->specialist,
                    'jabatan' => $this->position,
                    'departemen' => $this->department,
                    'nomor_telepon' => $this->phonenumber,
                    'status_aktif' => $this->isActive,
                ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah data!',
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

    public function doShowChangePassword($userid) {
        $this->selectedId = $userid;
        $this->dispatch('open-modal', id: 'change-password');
    }

    public function doUpdatePassword() {
        $this->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        DB::beginTransaction();
        try {
            
            DB::table('users')
                ->where('id', '=', $this->selectedId)
                ->update([
                    'password' => Hash::make($this->password),
                ]);

            DB::commit();
            $this->dispatch('show-toast', [
                'type' => 'success',
                'message' => 'Berhasil mengubah password user! pastikan user menyimpan password dengan baik',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', [
                'type' => 'error',
                'message' => 'Error : ' . $e->getMessage(),
            ]);
        } finally {
            $this->dispatch('close-modal', id: 'change-password');
        }
    }

    public function doConfirmDelete($userid) {
        $this->selectedId = $userid;
        $this->dispatch('open-modal', id: 'confirm-delete');
    }

    public function doDestroy() {
        try {
            if ($this->selectedId) {
                // relation on staff table is onDelete cascade
                DB::table('users')->where('id', '=', $this->selectedId)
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

    #[On('close-modal')]
    public function doResetForm() {
        $this->doReset();
    }

    private function doReset() {
        $this->selectedId = null;

        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->role = '';

        $this->password_confirmation = '';

        $this->fullname = '';
        $this->sipNumber = '';
        $this->specialist = '';
        $this->position = '';
        $this->department = '';
        $this->phonenumber = '';
        $this->isActive = '';
    }

    public function render() {
        $users = DB::table('users as usr')
            ->leftJoin('staff as stf', 'stf.userid', '=', 'usr.id');

        if (strlen($this->search)) {
            $insearch = strtoupper($this->search);
            $users = $users->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(usr.username) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(usr.email) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(stf.nama_lengkap) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(stf.nomor_sip) LIKE ?', ["%$insearch%"])
                    ->orWhereRaw('UPPER(stf.nomor_telepon) LIKE ?', ["%$insearch%"]);
            });
        }

        $users = $users->where('usr.role', '!=', 'owner')
            ->where('usr.role', '!=', 'pasien')
            ->orderBy('stf.nama_lengkap', 'asc')
            ->orderBy('usr.created_at', 'desc')
            ->select(
                'usr.id', 'usr.username', 'usr.email', 'usr.role',
                'stf.id as staffid', 'stf.nama_lengkap', 'stf.nomor_sip',
                'stf.spesialis', 'stf.jabatan', 'stf.departemen', 'stf.nomor_telepon',
                'stf.status_aktif', 'usr.created_at as date'
            )->paginate(5);
        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Staff Data']],
            'users' => $users,
        ];
        return view('livewire.pages.staff', $data);
    }
}
