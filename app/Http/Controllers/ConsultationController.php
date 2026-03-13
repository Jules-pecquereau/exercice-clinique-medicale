<?php
namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Detail;
use App\Models\Patient;
use App\Models\Praticien;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function create(Patient $patient)
    {
        $praticiens = Praticien::orderBy('nom')->get();
        return view('consultations.create', compact('patient', 'praticiens'));
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'praticien_id' => ['required', \Illuminate\Validation\Rule::exists(\App\Models\Praticien::class, 'id')],
            'date' => 'nullable|date',
            'items' => 'nullable|json',
        ]);

        $praticien = Praticien::findOrFail($data['praticien_id']);
        $schemaName = 'Consultation_' . $praticien->id;

        // Create Ordonnance in the specific schema
        $ordonnance = new Ordonnance();
        $ordonnance->setTable($schemaName . '.ordonnances');
        $ordonnance->patient_id = $patient->id;
        $ordonnance->date = $data['date'] ?? now();
        $ordonnance->save();

        if (!empty($data['items'])) {
            $itemsDecoded = json_decode($data['items'], true);
            if (is_array($itemsDecoded)) {
                foreach ($itemsDecoded as $item) {
                    $detail = new Detail();
                    $detail->setTable($schemaName . '.details');
                    $detail->ordonnance_id = $ordonnance->id;
                    $detail->code_medicament = $item['code_medicament'] ?? null;
                    $detail->posologie = $item['posologie'] ?? null;
                    $detail->save();
                }
            }
        }

        return redirect()->route('patients.show', $patient)->with('status','Ordonnance enregistrée pour le Dr. ' . $praticien->nom);
    }
}
