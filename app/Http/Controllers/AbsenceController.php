<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:create absence as employee')->only('createAsEmployee', 'storeAsEmployee');
        $this->middleware('can:create absence as admin')->only('createAsAdmin', 'storeAsAdmin');
    }

    public function index()
    {
        $absences = Absence::with('user')->orderByDesc('date')->paginate(10);
        return view('absences.index', compact('absences'));
    }

    public function createAsEmployee()
    {
        return view('absences.create_employee');
    }

    public function storeAsEmployee(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'duree' => 'required|in:journee_entiere,demi_journee',
            'periode' => 'nullable|in:matin,apres_midi',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'type' => 'required|in:consultation_medicale,urgence,autre',
            'motif' => 'nullable|string',
        ]);

        Absence::create([
            'user_id' => auth()->id(),
            'date' => $request->date,
            'duree' => $request->duree,
            'periode' => $request->periode,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'type' => $request->type,
            'motif' => $request->motif,
        ]);

        return redirect()->route('absences.index')->with('success', 'Demande d\'absence envoyée.');
    }

    public function createAsAdmin()
    {
        $users = User::all();
        return view('absences.create_admin', compact('users'));
    }

    public function storeAsAdmin(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'duree' => 'required|in:journee_entiere,demi_journee',
            'periode' => 'nullable|in:matin,apres_midi',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'type' => 'required|in:consultation_medicale,urgence,autre',
            'motif' => 'nullable|string',
        ]);

        Absence::create($validated);

        return redirect()->route('absences.index')->with('success', 'Demande d\'absence ajoutée.');
    }

    public function edit(Absence $absence)
    {
        $users = User::all();
        return view('absences.edit', compact('absence', 'users'));
    }

    public function update(Request $request, Absence $absence)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'duree' => 'required|in:journee_entiere,demi_journee',
            'periode' => 'nullable|in:matin,apres_midi',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
            'type' => 'required|in:consultation_medicale,urgence,autre',
            'motif' => 'nullable|string',
            'statut' => 'required|in:en_attente,approuvee,refusee',
        ]);

        $absence->update($validated);

        return redirect()->route('absences.index')->with('success', 'Demande modifiée.');
    }

    public function destroy(Absence $absence)
    {
        $absence->delete();
        return redirect()->route('absences.index')->with('success', 'Demande supprimée.');
    }
}
