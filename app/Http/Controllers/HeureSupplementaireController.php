<?php

namespace App\Http\Controllers;

use App\Models\HeureSupplementaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Requests\CreateHeureSupplementaireRequest;
use App\Http\Requests\UpdateHeureSupplementaireRequest;

class HeureSupplementaireController extends Controller
{
    public function index(Request $request)
    {
        $query = HeureSupplementaire::with('user');

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $heures = $query->orderByDesc('created_at')->paginate(10);
        $users  = User::all();

        return view('heures.index', compact('heures','users'));
    }
    public function store(CreateHeureSupplementaireRequest $request)
    {
        $data = $request->validated();

        $exists = \App\Models\HeureSupplementaire::where('user_id', $data['user_id'])
            ->whereDate('date', $data['date'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['date' => 'Vous avez déjà enregistré des heures pour cette date.'])
                ->withInput();
        }

        $totalMinutes = (int)($data['minutes_avant_0830'] ?? 0)
                    + (int)($data['minutes_pause_midi'] ?? 0)
                    + (int)($data['minutes_apres_1700'] ?? 0);

        $heures = $this->computeHours($totalMinutes);

        \App\Models\HeureSupplementaire::create(array_merge($data, [
            'heures_totales' => $heures,
        ]));

        return back()->with('success', 'Les heures supplémentaires ont été ajoutées avec succès.');
    }


    public function edit(HeureSupplementaire $heure)
    {
        $users = User::all();
        return view('heures.edit', compact('heure','users'));
    }

    public function update(UpdateHeureSupplementaireRequest $request, HeureSupplementaire $heure)
    {
        $data = $request->validated();

        $totalMinutes = (int)($data['minutes_avant_0830'] ?? 0)
                      + (int)($data['minutes_pause_midi'] ?? 0)
                      + (int)($data['minutes_apres_1700'] ?? 0);

        $heures = $this->computeHours($totalMinutes);

        $heure->update(array_merge($data, [
            'heures_totales' => $heures,
        ]));

        return redirect()->route('heures.index')
            ->with('success', "L'enregistrement a été mis à jour avec succès.");
    }

    public function destroy(HeureSupplementaire $heure)
    {
        $heure->delete();
        return redirect()->route('heures.index')
            ->with('success', "L'enregistrement a été supprimé.");
    }

    private function computeHours(int $totalMinutes): float
    {
        return round($totalMinutes / 60, 2);
    }

public function events(Request $request)
{
    $start = $request->query('start');
    $end   = $request->query('end');

    $q = HeureSupplementaire::with(['user:id,first_name,name']);
    if ($start) $q->where('date', '>=', substr($start, 0, 10));
    if ($end)   $q->where('date', '<=', substr($end, 0, 10));
    if ($request->filled('user_id')) $q->where('user_id', $request->user_id);
    if ($request->filled('date'))    $q->where('date', $request->date);

    $rows = $q->get();
    $events = [];

    $palette = ['#2563eb','#059669','#f59e0b','#ef4444','#7c3aed','#14b8a6','#e11d48','#6d28d9','#0ea5e9','#22c55e'];

    foreach ($rows as $h) {
        $date = $h->date;
        $first = $h->user?->first_name ?? '';
        $last  = $h->user?->name ?? '';
        $full  = trim($first.' '.$last);
        $color = $palette[$h->user_id % count($palette)];
        $taux  = (int) $h->taux;

        $common = [
            'color' => $color,
            'extendedProps' => [
                'record_id'            => $h->id,
                'user_id'              => $h->user_id,
                'first_name'           => $first,
                'name'                 => $last,
                'full_name'            => $full,
                'date'                 => $date,
                'taux'                 => $h->taux,
                'minutes_avant_0830'   => (int) $h->minutes_avant_0830,
                'minutes_pause_midi'   => (int) $h->minutes_pause_midi,
                'minutes_apres_1700'   => (int) $h->minutes_apres_1700,
                'est_samedi'           => (bool) $h->est_samedi,
                'est_jour_ferie'       => (bool) $h->est_jour_ferie,
                'commentaire'          => $h->commentaire,
            ],
        ];

        if (($m = (int)$h->minutes_avant_0830) > 0) {
            $endDT   = \Illuminate\Support\Carbon::parse("$date 08:30:00", 'Europe/Paris');
            $startDT = (clone $endDT)->subMinutes($m);
            $events[] = array_merge([
                'title' => $full,
                'start' => $startDT->toIso8601String(),
                'end'   => $endDT->toIso8601String(),
            ], $common);
        }
        if (($m = (int)$h->minutes_pause_midi) > 0) {
            $startDT = \Illuminate\Support\Carbon::parse("$date 12:30:00", 'Europe/Paris');
            $endDT   = (clone $startDT)->addMinutes($m);
            $events[] = array_merge([
                'title' => $full,
                'start' => $startDT->toIso8601String(),
                'end'   => $endDT->toIso8601String(),
            ], $common);
        }
        if (($m = (int)$h->minutes_apres_1700) > 0) {
            $startDT = \Illuminate\Support\Carbon::parse("$date 17:00:00", 'Europe/Paris');
            $endDT   = (clone $startDT)->addMinutes($m);
            $events[] = array_merge([
                'title' => $full,
                'start' => $startDT->toIso8601String(),
                'end'   => $endDT->toIso8601String(),
            ], $common);
        }
    }

    return response()->json($events);
}



    public function calendar()
    {
        $users = \App\Models\User::orderBy('first_name')->get(['id','first_name','name']);
        return view('heures.calendar', compact('users'));
    }


}
