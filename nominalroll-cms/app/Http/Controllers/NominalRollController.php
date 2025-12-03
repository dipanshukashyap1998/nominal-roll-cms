<?php

namespace App\Http\Controllers;

use App\Models\NominalRoll;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class NominalRollController extends Controller
{
    public function printPdf(NominalRoll $nominalRoll)
    {
        $pdf = Pdf::loadView('nominal-roll-pdf', compact('nominalRoll'));
        
        return $pdf->stream('nominal_roll_' . $nominalRoll->id . '.pdf');
    }
    
    public function viewPdf(NominalRoll $nominalRoll)
    {
        $pdf = Pdf::loadView('nominal-roll-pdf', compact('nominalRoll'));
        
        return $pdf->stream('nominal_roll_' . $nominalRoll->id . '.pdf');
    }
    
    public function downloadPdf(NominalRoll $nominalRoll)
    {
        $pdf = Pdf::loadView('nominal-roll-pdf', compact('nominalRoll'));
        
        return $pdf->download('nominal_roll_' . $nominalRoll->id . '.pdf');
    }
}
