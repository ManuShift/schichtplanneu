<?php

namespace App\Http\Controllers;

use App\Models\Veranstaltung;
use Illuminate\Http\Request;

class VeranstaltungController extends Controller
{
    public function index()
    {
        $veranstaltungen = Veranstaltung::all();
        return view('veranstaltungen', compact('veranstaltungen'));
    }


    public function showShifts($eventName)
    {
        $shift = Veranstaltung::where('name', $eventName)->firstOrFail();
        return  view('shifts', [
            'shift' => $shift
        ]);
    }
}
