<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CongeController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:create conge as employee')->only('createAsEmployee', 'storeAsEmployee');
        $this->middleware('can:create conge as admin')->only('createAsAdmin', 'storeAsAdmin');
    }

    public function index()
    {
        $conges = Conge::with('user')->orderByDesc('date_debut')->paginate(10);
        return view('conges.index', compact('conges'));
    }

    public function createAsEmployee()
    {
        $user = auth()->user();
        $year = now()->year;

        $q = Conge::where('user_id', $user->id)
            ->whereYear('date_debut', $year);

        $totalRequests = (clone $q)->count();
        $byType = (clone $q)
            ->selectRaw('type, COUNT(*) as cnt')
            ->groupBy('type')
            ->pluck('cnt', 'type');

        $types = [
            'payés_annuel' => (int) ($byType['payés_annuel'] ?? 0),
            'maladie'      => (int) ($byType['maladie'] ?? 0),
            'sans_solde'   => (int) ($byType['sans_solde'] ?? 0),
            'autre'        => (int) ($byType['autre'] ?? 0),
        ];

        return view('conges.create_employee', compact('totalRequests', 'types', 'year'));
    }


    public function storeAsEmployee(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nb_jours' => 'required|integer|min:1',
            'type' => 'required|in:payés_annuel,maladie,sans_solde,autre',
            'motif' => 'nullable|string',
        ]);

        Conge::create([
            'user_id' => auth()->id(),
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'nb_jours' => $request->nb_jours,
            'type' => $request->type,
            'motif' => $request->motif,
        ]);
        return back()->with('success', 'Demande de congé envoyée.');
    }

public function createAsAdmin()
{
    $users = User::orderBy('name')->get();
    $year  = now()->year;

    $quotaPerYear = 30;

    $rows = Conge::select('user_id','type', DB::raw('COALESCE(SUM(nb_jours),0) as jours'))
        ->whereYear('date_debut', $year)
        ->groupBy('user_id','type')
        ->get();

    $summaries = [];
    foreach ($users as $u) {
        $summaries[$u->id] = [
            'maladie'      => 0,
            'sans_solde'   => 0,
            'autre'        => 0,
            'payes_annuel' => 0,
            'total_used'   => 0,
            'remaining'    => $quotaPerYear,
        ];
    }

    // املأ من الصفوف المجمعة
    foreach ($rows as $r) {
        if (!isset($summaries[$r->user_id])) continue;
        $type = $r->type;
        if ($type === 'payés_annuel') $type = 'payes_annuel';
        if (isset($summaries[$r->user_id][$type])) {
            $summaries[$r->user_id][$type] = (int)$r->jours;
        }
    }

    foreach ($summaries as $uid => $s) {
        $used = $s['maladie'] + $s['sans_solde'] + $s['autre'] + $s['payes_annuel'];
        $summaries[$uid]['total_used'] = $used;
        $summaries[$uid]['remaining']  = max($quotaPerYear - $used, 0);
    }

    return view('conges.create_admin', compact('users','year','summaries','quotaPerYear'));
}

    public function storeAsAdmin(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nb_jours' => 'required|integer|min:1',
            'type' => 'required|in:payés_annuel,maladie,sans_solde,autre',
            'motif' => 'nullable|string',
        ]);

        Conge::create($request->all());

        return redirect()->route('conges.index')->with('success', 'Demande de congé ajoutée avec succès.');
    }

    public function edit(Conge $conge)
    {
        $users = User::all();
        return view('conges.edit', compact('conge', 'users'));
    }

    public function update(Request $request, Conge $conge)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'nb_jours' => 'required|integer|min:1',
            'type' => 'required|in:payés_annuel,maladie,sans_solde,autre',
            'motif' => 'nullable|string',
            'statut' => 'required|in:en_attente,approuve,refuse',
        ]);

        $conge->update($validated);

        return redirect()->route('conges.index')->with('success', 'Demande de congé mise à jour.');
    }

    public function destroy(Conge $conge)
    {
        $conge->delete();
        return redirect()->route('conges.index')->with('success', 'Demande de congé supprimée.');
    }


}
