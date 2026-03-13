<?php

use App\Models\Patient;
use App\Models\Praticien;
use App\Models\Medicament;
use App\Models\Ville;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
});

test('can create a praticien and dynamic schema is generated', function () {
    $response = $this->post(route('praticiens.store'), [
        'nom' => 'House',
        'prenom' => 'Gregory',
    ]);

    $response->assertRedirect(route('praticiens.index'));

    $this->assertDatabaseHas('Reference.praticiens', [
        'nom' => 'House',
        'prenom' => 'Gregory',
    ]);

    $praticien = Praticien::where('nom', 'House')->first();
    $schemaName = 'Consultation_' . $praticien->id;

    // Verify schema existence
    $schemaExists = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name = ?", [$schemaName]);
    expect($schemaExists)->not->toBeEmpty();

    // Verify tables existence in that schema
    expect(Schema::hasTable($schemaName . '.ordonnances'))->toBeTrue();
    expect(Schema::hasTable($schemaName . '.details'))->toBeTrue();
});

test('can update a praticien', function () {
    $praticien = Praticien::create(['nom' => 'Wilson', 'prenom' => 'James']);

    $response = $this->put(route('praticiens.update', $praticien), [
        'nom' => 'Wilson Updated',
        'prenom' => 'James',
    ]);

    $response->assertRedirect(route('praticiens.index'));

    $this->assertDatabaseHas('Reference.praticiens', [
        'id' => $praticien->id,
        'nom' => 'Wilson Updated',
    ]);
});

test('can create and update a patient', function () {
    // Create a ville first as it is a foreign key
    $ville = Ville::create(['code_postal' => '75000', 'nom' => 'Paris']);

    $response = $this->post(route('patients.store'), [
        'nom' => 'Doe',
        'prenom' => 'John',
        'adresse' => '123 Main St',
        'ville_id' => $ville->id,
        'pays' => 'France',
        'numero_secu' => '1234567890123',
        'telephone' => '0102030405',
        'email' => 'john@example.com',
    ]);

    $patient = Patient::where('nom', 'Doe')->first();
    $response->assertRedirect(route('patients.show', $patient));

    $this->assertDatabaseHas('Patient.patients', [
        'nom' => 'Doe',
        'email' => 'john@example.com',
    ]);

    // Update
    $response = $this->put(route('patients.update', $patient), [
        'nom' => 'Doe Updated',
        'prenom' => 'John',
        'adresse' => '123 Main St',
        'ville_id' => $ville->id,
        'pays' => 'France',
        'numero_secu' => '1234567890123',
        'telephone' => '0102030405',
        'email' => 'john_updated@example.com',
    ]);

    $response->assertRedirect(route('patients.show', $patient));
    $this->assertDatabaseHas('Patient.patients', [
        'id' => $patient->id,
        'nom' => 'Doe Updated',
        'email' => 'john_updated@example.com',
    ]);
});

test('can create a consultation with medicaments', function () {
    // Setup data
    $praticien = Praticien::create(['nom' => 'Cuddy', 'prenom' => 'Lisa']);
    $patient = Patient::create(['nom' => 'Test', 'prenom' => 'Patient']);
    $medicament = Medicament::create(['code_medicament' => 'MED001', 'designation' => 'Aspirine']);

    $items = [
        [
            'code_medicament' => 'MED001',
            'posologie' => '1 comprimé le matin'
        ]
    ];

    $response = $this->post(route('consultations.store', $patient), [
        'praticien_id' => $praticien->id,
        'date' => now()->format('Y-m-d'),
        'items' => json_encode($items),
    ]);

    $response->assertRedirect(route('patients.show', $patient));

    $schemaName = 'Consultation_' . $praticien->id;

    // Check Ordonnance
    $this->assertDatabaseHas($schemaName . '.ordonnances', [
        'patient_id' => $patient->id,
    ]);

    // Check Details
    $ordonnance = DB::table($schemaName . '.ordonnances')->where('patient_id', $patient->id)->first();
    $this->assertDatabaseHas($schemaName . '.details', [
        'ordonnance_id' => $ordonnance->id,
        'code_medicament' => 'MED001',
        'posologie' => '1 comprimé le matin',
    ]);
});

test('can view patient profile with ordonnances', function () {
    $praticien = Praticien::create(['nom' => 'Chase', 'prenom' => 'Robert']);
    $patient = Patient::create(['nom' => 'Sick', 'prenom' => 'Person']);

    // Manually insert an ordonnance
    $schemaName = 'Consultation_' . $praticien->id;
    $ordId = DB::table($schemaName . '.ordonnances')->insertGetId([
        'patient_id' => $patient->id,
        'date' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->get(route('patients.show', $patient));

    $response->assertStatus(200);
    $response->assertSee('Chase'); // Should see doctor name
    $response->assertSee('Historique des Ordonnances');
});
