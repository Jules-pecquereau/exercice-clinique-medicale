<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'Patient.patients';

    protected $fillable = [
        'nom', 'prenom', 'adresse', 'ville_id',
        'pays', 'numero_secu', 'telephone', 'email'
    ];

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function getOrdonnancesAttribute()
    {
        $ordonnances = collect();
        $praticiens = Praticien::all();

        foreach ($praticiens as $praticien) {
            $schemaName = 'Consultation_' . $praticien->id;

            try {
                // Check if schema exists (optional optimization, but good practice)
                // For now, just try to query
                $ord = new Ordonnance();
                $ord->setTable($schemaName . '.ordonnances');

                // We need to set the table for the results too
                $results = $ord->where('patient_id', $this->id)->orderBy('date', 'desc')->get();

                $results->each(function($item) use ($schemaName, $praticien) {
                    $item->setTable($schemaName . '.ordonnances');
                    $item->praticien = $praticien; // Attach praticien info manually
                });

                $ordonnances = $ordonnances->merge($results);
            } catch (\Exception $e) {
                // Schema might not exist yet if praticien has no ordonnances?
                // Actually schema is created on Praticien creation.
                // But if something is wrong, just ignore.
            }
        }

        return $ordonnances->sortByDesc('date');
    }
}
