<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cleanup old schemas if they exist
        $schemas = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name LIKE 'praticien_%' OR schema_name LIKE 'Consultation_%'");
        foreach ($schemas as $schema) {
            DB::statement("DROP SCHEMA IF EXISTS \"{$schema->schema_name}\" CASCADE");
        }

        // Cleanup Reference and Patient schemas to ensure fresh migration
        DB::statement("DROP SCHEMA IF EXISTS \"Reference\" CASCADE");
        DB::statement("DROP SCHEMA IF EXISTS \"Patient\" CASCADE");

        // Create Schemas
        DB::statement("CREATE SCHEMA IF NOT EXISTS \"Reference\"");
        DB::statement("CREATE SCHEMA IF NOT EXISTS \"Patient\"");

        // 1. Reference Tables (Villes, Specialites)
        Schema::create('Reference.villes', function (Blueprint $table) {
            $table->id();
            $table->string('code_postal');
            $table->string('nom');
            $table->string('pays')->default('France');
            $table->timestamps();
        });

        Schema::create('Reference.specialites', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->timestamps();
        });

        // 2. Medicaments (in Reference)
        Schema::create('Reference.medicaments', function (Blueprint $table) {
            $table->string('code_medicament')->primary();
            $table->text('designation');
            $table->text('laboratoire')->nullable();
            // No timestamps for medicaments usually, or add if needed
        });

        // 3. Praticiens (in Reference)
        Schema::create('Reference.praticiens', function (Blueprint $table) {
            $table->id(); // Numéro_praticien
            $table->string('nom');
            $table->string('prenom');
            $table->string('pays')->default('France');
            $table->string('numero_agrement')->nullable();
            $table->foreignId('specialite_id')->nullable()->constrained('Reference.specialites');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        // 4. Patients (in Patient schema)
        Schema::create('Patient.patients', function (Blueprint $table) {
            $table->id(); // Numéro_patient
            $table->string('nom');
            $table->string('prenom');
            $table->string('adresse')->nullable();
            $table->foreignId('ville_id')->nullable()->constrained('Reference.villes');
            $table->string('pays')->default('France');
            $table->string('numero_secu')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Patient.patients');
        Schema::dropIfExists('Reference.praticiens');
        Schema::dropIfExists('Reference.medicaments');
        Schema::dropIfExists('Reference.specialites');
        Schema::dropIfExists('Reference.villes');

        DB::statement("DROP SCHEMA IF EXISTS \"Patient\"");
        DB::statement("DROP SCHEMA IF EXISTS \"Reference\"");
    }
};
