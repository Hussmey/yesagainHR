<?php

namespace App\Http\Controllers;

use App\Models\MacRepair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class MacRepairController extends Controller
{
    public function index(Request $request)
    {
        $repairs = MacRepair::with(['user', 'photos'])
            ->orderByDesc('repaired_at')
            ->paginate(20);

        return view('mac_repairs.index', compact('repairs'));
    }

    public function create()
    {
        return view('mac_repairs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mac_code' => 'required|string',
            'status' => 'required|in:repaired,battery_change,not_repaired',
            'faulty_location' => 'nullable|in:dubai,toulouse',
            'photos.*' => 'nullable|image|max:8192'
        ]);

        $repair = MacRepair::create([
            'user_id' => auth()->id(),
            'mac_code' => $request->mac_code,
            'repaired_at' => now(),
            'status' => $request->status,
            'faulty_location' => $request->status == 'not_repaired' ? $request->faulty_location : null,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo->isValid()) {
                    $path = $photo->store("mac_repairs/{$repair->id}", 'public');
                    if ($path) {
                        $repair->photos()->create(['path' => $path]);
                    }
                }
            }
        }

        return redirect()->route('mac-repairs.create')->with('success', 'تم تسجيل عملية الإصلاح.');
    }
}
