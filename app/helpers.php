<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

    if (!function_exists('currency')) {
        function currency($number, $prefix = 'IDR', bool $showDecimals = false) {
            $decimals = $showDecimals ? 2 : 0;
            return $prefix . " " . number_format((float) $number, $decimals, ',', '.');
        }
    }

    if (!function_exists('generateMedicalRecordNumber')) {
        function generateMedicalRecordNumber(string $prefix = 'MR'): string {
            $datePart = Carbon::now()->format('Ymd');
            $baseNumber = $prefix . $datePart;

            $latestPatient = DB::table('patients')
                ->where('nomor_rekam_medis', 'LIKE', $baseNumber . '%')
                ->orderBy('id', 'desc')
                ->first();

            $sequence = 1;
            if ($latestPatient) {
                $lastSequence = (int) substr($latestPatient->nomor_rekam_medis, -5);
                $sequence = $lastSequence + 1;
            }

            $paddedSequence = str_pad($sequence, 5, '0', STR_PAD_LEFT);
            return $baseNumber . $paddedSequence;
        }
    }

    if (!function_exists('reformatMedicalRecordNumber')) {
        function reformatMedicalRecordNumber(string $mrn): string {
            if (strlen($mrn) !== 15) {
                return $mrn;
            }

            $prefix = substr($mrn, 0, 2);
            $date = substr($mrn, 2, 8);
            $sequence = substr($mrn, 10, 5);

            return "{$prefix}-{$date}-{$sequence}";
        }
    }

    if (!function_exists('generateVisitNumber')) {
        function generateVisitNumber() {
            $datePart = Carbon::now()->format('Ymd');

            $latestPatient = DB::table('patient_visits')
                ->where('nomor_kedatangan', 'LIKE', $datePart . '%')
                ->orderBy('id', 'desc')
                ->first();

            $sequence = 1;
            if ($latestPatient) {
                $lastSequence = (int) substr($latestPatient->nomor_kedatangan, -5);
                $sequence = $lastSequence + 1;
            }

            $paddedSequence = str_pad($sequence, 5, '0', STR_PAD_LEFT);
            return $datePart . $paddedSequence;
        }
    }

    if (!function_exists('formatIdr')) {
        function formatIdr($number, $withPrefix = true)
        {
            $prefix = $withPrefix ? 'IDR ' : '';
            return $prefix . number_format($number, 0, ',', '.');
        }
    }

?>