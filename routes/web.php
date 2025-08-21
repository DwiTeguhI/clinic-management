<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use App\Livewire\Pages\CarePlan;
use App\Livewire\Pages\Consultation;
use App\Livewire\Pages\Department;
use App\Livewire\Pages\History;
use App\Livewire\Pages\InventoryMedicine;
use App\Livewire\Pages\Orders;
use App\Livewire\Pages\Patient;
use App\Livewire\Pages\Payment;
use App\Livewire\Pages\Profile;
use App\Livewire\Pages\RegisterPatient;
use App\Livewire\Pages\ReportMedicalHistory;
use App\Livewire\Pages\ReportMedicine;
use App\Livewire\Pages\ReportPatientVisit;
use App\Livewire\Pages\ReportSchedule;
use App\Livewire\Pages\ReportTransaction;
use App\Livewire\Pages\RequestService;
use App\Livewire\Pages\ScheduleStaff;
use App\Livewire\Pages\SettingDocument;
use App\Livewire\Pages\Staff;
use App\Livewire\Pages\VitalSign;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function() {
    Route::get('/', Login::class)->name('login');
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::prefix('pages')->middleware(['auth'])->group(function() {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/profile', Profile::class)->name('profile');

    Route::get('/staff', Staff::class)
        ->middleware(['role:superadmin,owner,admin'])
        ->name('management-staff');
    Route::get('/department', Department::class)
        ->middleware(['role:superadmin,owner,admin'])
        ->name('department');
    Route::get('/inventory-medicine', InventoryMedicine::class)
        ->middleware(['role:superadmin,admin,dokter,perawat'])
        ->name('inventory-medicine');

    Route::get('/register-patient', RegisterPatient::class)
        ->middleware(['role:superadmin,admin'])
        ->name('register-patient');
    Route::get('/request-service', RequestService::class)
        ->middleware(['role:superadmin,admin'])
        ->name('request-service');
    Route::get('/vital-signs', VitalSign::class)
        ->middleware(['role:superadmin,dokter,perawat'])
        ->name('vital-signs');
    Route::get('/consultation', Consultation::class)
        ->middleware(['role:superadmin,dokter,perawat'])
        ->name('consultation');
    Route::get('/care-plan', CarePlan::class)
        ->middleware(['role:superadmin,dokter,perawat'])
        ->name('care-plan');
    Route::get('/payment', Payment::class)
        ->middleware(['role:superadmin,admin,dokter,perawat'])
        ->name('payment');
    
    Route::get('/patient', Patient::class)
        ->middleware(['role:superadmin,owner,admin,dokter,perawat'])
        ->name('patient');

    Route::get('/schedule-staff', ScheduleStaff::class)
        ->middleware(['role:superadmin,owner,admin,dokter,perawat'])
        ->name('schedule-staff');

    Route::get('/orders', Orders::class)
        ->middleware(['role:pasien'])
        ->name('orders');
    
    Route::get('/history', History::class)
        ->middleware(['role:pasien'])
        ->name('history');

    Route::get('/setting-document', SettingDocument::class)
        ->middleware(['role:superadmin,owner'])
        ->name('setting-document');

    Route::get('/report-patient-visit', ReportPatientVisit::class)
        ->middleware(['role:superadmin,owner,admin,dokter'])
        ->name('report-patient-visit');

    Route::get('/report-medicine', ReportMedicine::class)
        ->middleware(['role:superadmin,owner,perawat'])
        ->name('report-medicine');

    Route::get('/report-medical-history', ReportMedicalHistory::class)
        ->middleware(['role:superadmin,owner,dokter'])
        ->name('report-medical-history');

    Route::get('/report-transaction', ReportTransaction::class)
        ->middleware(['role:superadmin,owner,admin'])
        ->name('report-transaction');

    Route::get('/report-schedule', ReportSchedule::class)
        ->middleware(['role:superadmin,owner,admin'])
        ->name('report-schedule');
});