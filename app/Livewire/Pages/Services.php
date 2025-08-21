<?php

namespace App\Livewire\Pages;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Services extends Component
{
    use WithPagination;
    public $search = '';

    public function render() {
        $services = DB::table('service_cares as srv');

        if (strlen($this->search) > 5) {
            $insearch = strtoupper($this->search);
            $services = $services->where(function(Builder $query) use ($insearch) {
                $query->whereRaw('UPPER(srv.nomor_rekam_medis) LIKE ?', ["%{$insearch}%"])
                    ->orWhereRaw('UPPER(srv.nama_lengkap) LIKE ?', ["%{$insearch}%"]);
            });
        }

        $services = $services->orderBy('srv.created_at', 'desc')
            ->select(
                'srv.id', 'srv.nomor_rekam_medis as mrn', 'srv.nik',
                'srv.nama_lengkap as fullname', 'srv.jenis_layanan as type',
                'srv.created_at'
            )->paginate(5);
        $data = [
            'breadcrumbs' => [['url' => '', 'name' => 'Kunjungan Pasien']],
            'services' => $services,
        ];
        return view('livewire.pages.services', $data);
    }
}
