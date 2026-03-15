<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\HeureSupplementaire;
use App\Models\Conge;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Employee;


class DashboardController extends Controller
{
public function index()
    {
        $year = now()->year;

        $minutesByMonth = array_fill(0, 12, 0);
        $leavesByMonth  = array_fill(0, 12, 0);

        $heures = HeureSupplementaire::selectRaw("
                MONTH(date) as m,
                SUM(
                    COALESCE(minutes_avant_0830,0)
                + COALESCE(minutes_pause_midi,0)
                + COALESCE(minutes_apres_1700,0)
                ) as total_minutes
            ")
            ->whereYear('date', $year)
            ->groupBy('m')
            ->pluck('total_minutes','m');

        foreach ($heures as $m => $mins) {
            $minutesByMonth[$m-1] = (int) $mins;
        }

        $conges = Conge::selectRaw("MONTH(date_debut) as m, COUNT(*) as cnt")
            ->whereYear('date_debut', $year)
            ->groupBy('m')
            ->pluck('cnt', 'm');

        foreach ($conges as $m => $cnt) {
            $leavesByMonth[$m-1] = (int) $cnt;
        }

        $overtimeHours = array_map(fn($min) => round($min / 60, 2), $minutesByMonth);

        $totalRevenue = \App\Models\User::count();

        $totalOrders = round(array_sum($minutesByMonth) / 60, 2);

        $currentMonthIndex = now()->month - 1;
        $delivered = round(($minutesByMonth[$currentMonthIndex] ?? 0) / 60, 2);

        $cancelled = \App\Models\Conge::whereYear('date_debut', $year)->count();

        return view('dashboard.index', [
            'year'          => $year,
            'overtimeHours' => $overtimeHours,
            'leavesByMonth' => $leavesByMonth,
            'totalRevenue'  => $totalRevenue,
            'totalOrders'   => $totalOrders,
            'delivered'     => $delivered,
            'cancelled'     => $cancelled,
        ]);
    }

}
