<?php

namespace App\Http\Controllers;

use App\Models\Praticien;
use Illuminate\Http\Request;

class PraticienController extends Controller
{
    public function index()
    {
        $praticiens = Praticien::orderBy('nom')->get();
        return view('praticiens.index', compact('praticiens'));
    }

    public function create()
    {
        return view('praticiens.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
        ]);

        Praticien::create($data);

        return redirect()->route('praticiens.index')->with('status', 'Praticien créé avec succès (Schéma DB généré).');
    }

    public function edit(Praticien $praticien)
    {
        return view('praticiens.edit', compact('praticien'));
    }

    public function update(Request $request, Praticien $praticien)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
        ]);

        $praticien->update($data);

        return redirect()->route('praticiens.index')->with('status', 'Praticien mis à jour.');
    }
}
