<?php

namespace App\Livewire\Generator;

use Barryvdh\DomPDF\Facade\Pdf as GeneratePDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class Pdf extends Component
{
    #[On('generate-pdf')]
    public function download($id, $type = 'medical-history') {
        $parameter = [
            "filename" => "default.pdf"
        ];
        if ($type == 'medical-history') {
            $parameter = $this->generateMedicalHistory($id);
        }

        $pdf = GeneratePDF::loadView('pdf.medical_history', $parameter)->setPaper('a4', 'potrait');

        return response()->streamDownload(function() use ($pdf) {
            echo $pdf->output();
        }, $parameter['filename']);
    }

    private function generateMedicalHistory($serviceid) {
        $queryService = DB::table('service_cares as srv')
            ->leftJoin('patients as ptn', 'srv.nik', '=', 'ptn.nik')
            ->where('srv.id', '=', $serviceid)
            ->select(
                'srv.id', 'srv.nama_lengkap as fullname', 'srv.nik', 'srv.nomor_rekam_medis as mrn',
                'srv.nomor_telepon as phone', 'ptn.tanggal_lahir as birthdate',
                'ptn.jenis_kelamin as gender', 'ptn.id as patientid',
                'srv.created_at'
            )->first();

        $queryAddress = DB::table('patient_addresses as adr')
            ->where('adr.patient_id', '=', $queryService->patientid)
            ->orderBy('adr.alamat_utama', 'desc')
            ->orderBy('adr.updated_at', 'desc')
            ->select(
                'adr.alamat as address'
            )->first();
        
        $queryEmergency = DB::table('emergency_contacts as emrg')
            ->where('emrg.patient_id', '=', $queryService->patientid)
            ->orderBy('emrg.kontak_utama', 'desc')
            ->orderBy('emrg.updated_at', 'desc')
            ->select(
                'emrg.nama_kontak as emrname',
                'emrg.nomor_telepon as emrphone'
            )->first();

        $queryCompliant = DB::table('medical_history')
            ->where('service_id', '=', $serviceid)
            ->select(
                'keluhan_utama as compliant',
                'riwayat_alergi as allergies',
            )->get();

        $queryPrescription = DB::table('prescriptions')
            ->where('service_id', '=', $serviceid)
            ->select(
                'nama_obat as name', 'kekuatan_dosis as dosage',
                'ferkuensi as frequency',
            )->get();

        $queryLastMedical = DB::table('medical_history')
            ->where('service_id', '<>', $serviceid)
            ->where('riwayat_penyakit_sekarang', '<>', '')
            ->orderBy('id', 'desc')
            ->select(
                'riwayat_penyakit_sekarang as condition',
                'direkam_tanggal as diagnosed_at',
            )->limit(1)->get();

        $querySetting = DB::table('setting_document')
            ->where('type', '=', 'medical-history')
            ->select(
                'doc_info1 as clinic', 'doc_info2 as contact',
                'doc_info3 as email', 'doc_info4 as address'
            )->first();

        $datecreated = Carbon::parse($queryService->created_at)->format('Y-m-d');
        $filename = $datecreated . "-" . $queryService->mrn . ".pdf";

        return [
            'information' => [
                'fullname' => $queryService->fullname,
                'uuid' => $queryService->nik,
                'address' => $queryAddress->address,
                'phone' => $queryService->phone,
                'birthdate' => $queryService->birthdate,
                'gender' => $queryService->gender,
                'emrphone' => $queryEmergency->emrphone,
                'emrname' => $queryEmergency->emrname,
            ], 
            'headers' => [
                'name' => optional($querySetting)->clinic ?? 'Clinic Inc.',
                'address' => optional($querySetting)->address ?? 'Surabaya, East Java',
                'contact' => optional($querySetting)->contact ?? '-',
                'email' => optional($querySetting)->email ?? '-',
            ],
            'compliants' => $queryCompliant,
            'prescriptions' => $queryPrescription,
            'lastmedical' => $queryLastMedical,
            'created_at' => $queryService->created_at,
            'filename' => $filename,
        ];
    }

    public function render() {
        return view('livewire.generator.pdf');
    }
}
