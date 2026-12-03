<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    
    public function index()
    {
        $eleves = Eleve::latest()->paginate(10);
        return view('eleves', compact('eleves'));
    }

    // Enregistre un élève
    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule'      => 'required|string|unique:eleves,matricule',
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'date_naissance' => 'required|date|before:today',
            'sexe'           => 'required|in:M,F',
            'classe'         => 'required|string|max:50',
            'email'          => 'nullable|email',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string|max:255',
        ]);

        Eleve::create($data);

        return redirect()->route('eleves.index')
            ->with('success', 'Élève enregistré avec succès.');
    }
}
