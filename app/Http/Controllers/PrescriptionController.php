<?php
namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Praticien;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{
    public function index(Praticien $praticien)
    {
        $schemaName = 'Consultation_' . $praticien->id;
        $tableName = $schemaName . '.ordonnances';

        // Use from() to ensure the query uses the correct schema/table
        $ordonnances = Ordonnance::from($tableName)
            ->with('patient')
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Ensure models in the collection have the correct table set for further operations
        $ordonnances->getCollection()->each(function($item) use ($tableName) {
            $item->setTable($tableName);
        });

        return view('prescriptions.index', compact('praticien', 'ordonnances'));
    }

    public function show(Praticien $praticien, $ordonnanceId)
    {
        $schemaName = 'Consultation_' . $praticien->id;

        $ordonnance = new Ordonnance();
        $ordonnance->setTable($schemaName . '.ordonnances');
        $ordonnance = $ordonnance->findOrFail($ordonnanceId);

        // Ensure details relation uses correct schema
        $ordonnance->setTable($schemaName . '.ordonnances');

        return view('prescriptions.preview', compact('ordonnance', 'praticien'));
    }

    public function pdf(Praticien $praticien, $ordonnanceId)
    {
        $schemaName = 'Consultation_' . $praticien->id;

        $ordonnance = new Ordonnance();
        $ordonnance->setTable($schemaName . '.ordonnances');
        $ordonnance = $ordonnance->findOrFail($ordonnanceId);

        // Ensure details relation uses correct schema
        $ordonnance->setTable($schemaName . '.ordonnances');

        $pdf = Pdf::loadView('prescriptions.pdf', compact('ordonnance', 'praticien'));
        return $pdf->download('ordonnance_'.$ordonnance->id.'.pdf');
    }
}
