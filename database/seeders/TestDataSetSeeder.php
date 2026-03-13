<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\Praticien;
use App\Models\Ordonnance;
use App\Models\Detail;
use App\Models\Specialite;
use App\Models\Ville;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TestDataSetSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        // Create Villes & Specialites
        $ville = Ville::create(['code_postal' => '75001', 'nom' => 'Paris']);
        $specialite = Specialite::create(['libelle' => 'Généraliste']);

        $this->command->info("Création des praticiens...");
        // Create Praticiens
        $praticiens = [];
        for ($i = 0; $i < 3; $i++) {
            $praticiens[] = Praticien::create([
                'nom' => $faker->lastName,
                'prenom' => $faker->firstName,
                'specialite_id' => $specialite->id,
                'email' => $faker->email,
            ]);
        }

        $this->command->info("Création des patients...");
        // Create Patients
        $patients = [];
        for ($i = 0; $i < 10; $i++) {
            $patients[] = Patient::create([
                'nom' => $faker->lastName,
                'prenom' => $faker->firstName,
                'adresse' => $faker->address,
                'ville_id' => $ville->id,
                'numero_secu' => $faker->numerify('1## ## ## ### ### ##'),
                'telephone' => $faker->phoneNumber,
                'email' => $faker->email,
            ]);
        }

        // Get some medicaments for prescriptions
        $medicaments = DB::table('Reference.medicaments')->inRandomOrder()->limit(20)->get();

        $this->command->info("Création des ordonnances...");
        foreach ($patients as $patient) {
            // Assign patient to a random practitioner
            $praticien = $praticiens[array_rand($praticiens)];
            $schemaName = 'Consultation_' . $praticien->id;

            // 1 to 5 ordonnances per patient
            $numOrdonnances = rand(1, 5);
            for ($j = 0; $j < $numOrdonnances; $j++) {
                $ordonnance = new Ordonnance();
                $ordonnance->setTable($schemaName . '.ordonnances');
                $ordonnance->patient_id = $patient->id;
                $ordonnance->date = $faker->dateTimeBetween('-1 year', 'now');
                $ordonnance->save();

                $numItems = rand(1, 4);
                for ($k = 0; $k < $numItems; $k++) {
                    if ($medicaments->isNotEmpty()) {
                        $med = $medicaments->random();
                        $detail = new Detail();
                        $detail->setTable($schemaName . '.details');
                        $detail->ordonnance_id = $ordonnance->id;
                        $detail->code_medicament = $med->code_medicament;
                        $detail->posologie = rand(1, 3) . ' fois par jour';
                        $detail->save();
                    }
                }
            }
        }

        $this->command->info("Données de test générées avec succès !");
    }
}
