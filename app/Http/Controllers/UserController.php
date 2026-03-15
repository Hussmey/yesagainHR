<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Models\HeureSupplementaire;
use Carbon\Carbon;
use App\Models\AppSetting;
use App\Models\Conge;
use App\Models\Document;


class UserController extends Controller
{
    public function __construct(){
        $this->middleware('can:edit user')->only('edit', 'update');
        $this->middleware('can:add user')->only('create', 'store');
        $this->middleware('can:show user')->only('show');
        $this->middleware('can:delete user')->only('destroy');
    }

    public function index()
    {
        $users = User::with(['roles','employee'])->paginate(10);
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(CreateUserRequest $request)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            $user = User::create([
                "name"     => $validated["name"],
                "email"    => $validated["email"],
                "password" => bcrypt($validated["password"]),
                "first_name" => $validated["first_name"] ?? null,
                "birth_day"  => $validated["birth_day"] ?? null,
                "status"     => $validated["status"] ?? 'active',
            ]);


            $roles = Role::whereIn("name", $validated["roles"])->pluck("id");
            $user->assignRole($roles);


            Employee::create([
                'user_id'         => $user->id,
                'employee_number' => $validated['employee_number'],
                'position'        => $validated['position'] ?? null,
                'department'      => $validated['department'] ?? null,
                'contract_type'   => $validated['contract_type'] ?? 'CDI',
                'hire_date'       => $validated['hire_date'] ?? null,
                'end_date'        => $validated['end_date'] ?? null,
                'salary_base'     => $validated['salary_base'] ?? null,
                'hourly_rate'     => $validated['hourly_rate'] ?? null,
                'site'            => $validated['site'] ?? 'Toulouse',
                'status'          => $validated['emp_status'] ?? 'active',
            ]);

            DB::commit();
            return redirect()->route('users.index')->with('success', 'User and employee added successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'An error occurred while adding the user/employee:'.$e->getMessage()])->withInput();
        }
    }

    public function show(User $user)
    {
        $roles = $user->roles()->with('permissions')->get();
        $user->load('employee');

        $today      = Carbon::today();
        $startWeek  = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endWeek    = Carbon::now()->endOfWeek(Carbon::SUNDAY);
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth   = Carbon::now()->endOfMonth();

        $sumExpr = DB::raw(
            'COALESCE(minutes_avant_0830,0) + COALESCE(minutes_pause_midi,0) + COALESCE(minutes_apres_1700,0)'
        );

        $dayMinutes = (int) HeureSupplementaire::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->sum($sumExpr);

        $weekMinutes = (int) HeureSupplementaire::where('user_id', $user->id)
            ->whereBetween('date', [$startWeek, $endWeek])
            ->sum($sumExpr);

        $monthMinutes = (int) HeureSupplementaire::where('user_id', $user->id)
            ->whereBetween('date', [$startMonth, $endMonth])
            ->sum($sumExpr);

        $fmt = function (int $m) {
            $h = intdiv($m, 60);
            $min = $m % 60;
            return sprintf('%d h : %02d min', $h, $min);
        };

        $overtimeEnabled = AppSetting::get('overtime_enabled', false);

        $last3Leaves = Conge::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();


        $documents = $user->documents()->latest()->paginate(10);
        $paySlips = Document::where('user_id', $user->id)
            ->where('type', 'fiche_paie')
            ->orderByDesc('date_document')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();


        $monthlyOvertime = [];
        $monthlyLeaves = [];


        for ($m = 1; $m <= 12; $m++) {
            $start = Carbon::create(null, $m, 1)->startOfMonth();
            $end   = Carbon::create(null, $m, 1)->endOfMonth();

            $minutes = (int) HeureSupplementaire::where('user_id', $user->id)
                ->whereBetween('date', [$start, $end])
                ->sum(DB::raw(
                    'COALESCE(minutes_avant_0830,0) + COALESCE(minutes_pause_midi,0) + COALESCE(minutes_apres_1700,0)'
                ));

            $monthlyOvertime[] = round($minutes / 60, 2);

            $leaves = Conge::where('user_id', $user->id)
                ->whereBetween('date_debut', [$start, $end])
                ->count();

            $monthlyLeaves[] = $leaves;
        }

        return view('users.show', compact('user', 'roles','documents') + [
            'dayMinutes'   => $dayMinutes,
            'weekMinutes'  => $weekMinutes,
            'monthMinutes' => $monthMinutes,
            'dayHM'        => $fmt($dayMinutes),
            'weekHM'       => $fmt($weekMinutes),
            'monthHM'      => $fmt($monthMinutes),
            'overtimeEnabled' => $overtimeEnabled,
            'last3Leaves'  => $last3Leaves,
            'paySlips'     => $paySlips,
            'monthlyOvertime' => $monthlyOvertime,
            'monthlyLeaves'   => $monthlyLeaves,

        ]);
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $user->load('employee');
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();
        Log::info('Validated Data: ' . json_encode($validated));

        try {
            DB::beginTransaction();

            $user->update([
                "name"     => $validated["name"],
                "email"    => $validated["email"],
                "password" => !empty($validated["password"]) ? bcrypt($validated["password"]) : $user->password,
                "first_name" => $validated["first_name"] ?? $user->first_name,
                "birth_day"  => $validated["birth_day"] ?? $user->birth_day,
                "status"     => $validated["status"] ?? $user->status,
            ]);

            $roles = Role::whereIn("name", $validated["roles"])->pluck("id")->toArray();
            Log::info('Roles IDs: ' . json_encode($roles));
            $user->syncRoles($roles);

            $employee = $user->employee()->firstOrNew(['user_id' => $user->id]);

            $this->validate($request, [
                'employee_number' => [
                    'required','string','max:30',
                    Rule::unique('employees','employee_number')->ignore($employee->id),
                ],
            ]);

            $employee->fill([
                'employee_number' => $validated['employee_number'],
                'position'        => $validated['position'] ?? null,
                'department'      => $validated['department'] ?? null,
                'contract_type'   => $validated['contract_type'] ?? 'CDI',
                'hire_date'       => $validated['hire_date'] ?? null,
                'end_date'        => $validated['end_date'] ?? null,
                'salary_base'     => $validated['salary_base'] ?? null,
                'hourly_rate'     => $validated['hourly_rate'] ?? null,
                'site'            => $validated['site'] ?? 'Toulouse',
                'status'          => $validated['emp_status'] ?? ($employee->exists ? $employee->status : 'active'),
            ]);
            $employee->save();

            DB::commit();
            return redirect()->route('users.index', $user->id)->with('success', 'User and employee modified successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating user/employee: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'An error occurred while editing:'.$e->getMessage()])->withInput();
        }
    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'User deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An error occurred while deleting the user.'])->withInput();
        }
    }


    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Password updated successfully');
    }

}
