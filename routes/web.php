<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

use App\Http\Controllers\PatientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PraticienController;

Route::get('/praticiens', [PraticienController::class, 'index'])->name('praticiens.index');
Route::get('/praticiens/create', [PraticienController::class, 'create'])->name('praticiens.create');
Route::post('/praticiens', [PraticienController::class, 'store'])->name('praticiens.store');
Route::get('/praticiens/{praticien}/edit', [PraticienController::class, 'edit'])->name('praticiens.edit');
Route::put('/praticiens/{praticien}', [PraticienController::class, 'update'])->name('praticiens.update');

Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');

Route::get('/patients/{patient}/ordonnances/create', [ConsultationController::class, 'create'])->name('consultations.create');
Route::post('/patients/{patient}/ordonnances', [ConsultationController::class, 'store'])->name('consultations.store');

Route::get('/medicaments', [MedicamentController::class, 'index'])->name('medicaments.index');
Route::get('/medicaments/search', [MedicamentController::class, 'search'])->name('medicaments.search');
Route::get('/medicaments/{medicament}', [MedicamentController::class, 'show'])->name('medicaments.show');

Route::get('/praticiens/{praticien}/ordonnances', [PrescriptionController::class, 'index'])->name('ordonnances.index');
Route::get('/praticiens/{praticien}/ordonnances/{ordonnance}', [PrescriptionController::class, 'show'])->name('ordonnances.show');
Route::get('/praticiens/{praticien}/ordonnances/{ordonnance}/pdf', [PrescriptionController::class, 'pdf'])->name('ordonnances.pdf');

