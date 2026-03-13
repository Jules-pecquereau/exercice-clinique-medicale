<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Ville;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::orderBy('nom')->paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        $villes = Ville::orderBy('nom')->get();
        return view('patients.create', compact('villes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'nullable|string',
            'adresse' => 'nullable|string',
            'ville_id' => ['nullable', \Illuminate\Validation\Rule::exists(\App\Models\Ville::class, 'id')],
            'pays' => 'nullable|string',
            'numero_secu' => 'nullable|string',
            'telephone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);
        $patient = Patient::create($data);
        return redirect()->route('patients.show', $patient);
    }

    public function show(Patient $patient)
    {
        // Ordonnances are loaded via accessor
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $villes = Ville::orderBy('nom')->get();
        return view('patients.edit', compact('patient', 'villes'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'nullable|string',
            'adresse' => 'nullable|string',
            'ville_id' => ['nullable', \Illuminate\Validation\Rule::exists(\App\Models\Ville::class, 'id')],
            'pays' => 'nullable|string',
            'numero_secu' => 'nullable|string',
            'telephone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);
        $patient->update($data);
        return redirect()->route('patients.show', $patient)->with('status', 'Patient mis à jour avec succès.');
    }
}
