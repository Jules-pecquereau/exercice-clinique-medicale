<?php

use App\Models\Patient;
use App\Models\Praticien;
use App\Models\Consultation;
use App\Models\Prescription;
use App\Models\PrescriptionDetail;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Checking Praticiens...\n";
    $praticien = Praticien::first();
    if (!$praticien) {
        die("No praticien found.\n");
    }
    echo "Praticien found: " . $praticien->nom . " (Schema: " . $praticien->schema_name . ")\n";

    echo "Checking Patient...\n";
    $patient = Patient::first();
    if (!$patient) {
        die("No patient found.\n");
    }
    echo "Patient found: " . $patient->nom . "\n";

    $schemaName = $praticien->schema_name;

    echo "Attempting to create Consultation in schema '$schemaName'...\n";

    DB::beginTransaction();

    $consult = new Consultation();
    $consult->setTable($schemaName . '.consultations');
    $consult->patient_id = $patient->id;
    $consult->praticien_id = $praticien->id;
    $consult->date = now();
    $consult->motif = "Test Motif";
    $consult->notes = "Test Notes";
    $consult->save();

    echo "Consultation created. ID: " . $consult->id . "\n";

    echo "Attempting to create Prescription...\n";
    $pres = new Prescription();
    $pres->setTable($schemaName . '.prescriptions');
    $pres->consultation_id = $consult->id;
    $pres->praticien_id = $praticien->id;
    $pres->notes = "Prescription Notes";
    $pres->save();
    echo "Prescription created. ID: " . $pres->id . "\n";

    echo "Attempting to create PrescriptionDetail...\n";
    $detail = new PrescriptionDetail();
    $detail->setTable($schemaName . '.prescription_details');
    $detail->prescription_id = $pres->id;
    $detail->code_medicament = "TEST001";
    $detail->designation = "Doliprane";
    $detail->laboratoire = "Sanofi";
    $detail->save();
    echo "PrescriptionDetail created. ID: " . $detail->id . "\n";

    DB::rollBack(); // Rollback to not pollute DB
    echo "Transaction rolled back. Test successful.\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
