<?php
namespace App\Http\Controllers;

use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicamentController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicament::query();

        if ($search = $request->input('search')) {
            $query->where('designation', 'ilike', "%{$search}%")
                  ->orWhere('code_medicament', 'ilike', "%{$search}%");
        }

        $medicaments = $query->paginate(20);

        return view('medicaments.index', compact('medicaments'));
    }

    public function show($code)
    {
        $medicament = Medicament::findOrFail($code);
        return view('medicaments.show', compact('medicament'));
    }

    // Simple search API for medicament table
    public function search(Request $request)
    {
        $q = $request->query('q', '');
        $q = trim($q);
        if ($q === '') {
            return response()->json([]);
        }

        $results = DB::table('Reference.medicaments')
            ->select('code_medicament','designation','laboratoire')
            ->where(function($w) use ($q) {
                $w->where('designation', 'ilike', "%{$q}%")
                  ->orWhere('code_medicament', $q);
            })
            ->limit(20)
            ->get();

        return response()->json($results);
    }
}
