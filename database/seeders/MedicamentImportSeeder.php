<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MedicamentImportSeeder extends Seeder
{
    public function run(): void
    {
        // Path to the file we copied
        $path = storage_path('app/CIS_bdpm.txt');

        if (!file_exists($path)) {
            $this->command->error("Le fichier $path n'existe pas.");
            return;
        }

        $this->command->info("Début de l'importation des médicaments...");

        $handle = fopen($path, "r");
        if ($handle) {
            $batch = [];
            $count = 0;

            // Truncate table to start fresh (optional, but good for full import)
            DB::table('Reference.medicaments')->truncate();

            while (($line = fgets($handle)) !== false) {
                // Convert encoding if necessary (usually these files are CP1252)
                $line = mb_convert_encoding($line, 'UTF-8', 'Windows-1252');

                $data = explode("\t", $line);

                if (count($data) >= 11) {
                    $code = trim($data[0]);
                    $designation = trim($data[1]);
                    $laboratoire = trim($data[10]);

                    $batch[] = [
                        'code_medicament' => $code,
                        'designation' => $designation,
                        'laboratoire' => $laboratoire,
                    ];

                    if (count($batch) >= 1000) {
                        DB::table('Reference.medicaments')->insertOrIgnore($batch);
                        $batch = [];
                        $count += 1000;
                        $this->command->info("$count médicaments importés...");
                    }
                }
            }

            if (!empty($batch)) {
                DB::table('Reference.medicaments')->insertOrIgnore($batch);
                $count += count($batch);
            }

            fclose($handle);
            $this->command->info("Importation terminée ! Total : $count médicaments.");
        } else {
            $this->command->error("Impossible d'ouvrir le fichier.");
        }
    }
}
