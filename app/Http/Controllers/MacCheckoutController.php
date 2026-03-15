<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MacCheckout;
use App\Models\User;

class MacCheckoutController extends Controller
{
    public function index(Request $request)
    {
        $macCheckouts = MacCheckout::with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('mac_code', 'like', '%' . $request->search . '%');
            })
            ->orderByDesc('taken_at')
            ->paginate(20);

        return view('mac_checkouts.index', compact('macCheckouts'));
    }

    public function create()
    {
        $users = \App\Models\User::all();
        return view('mac_checkouts.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'mac_codes' => 'required|string',
        ]);

        $codes = json_decode($request->mac_codes, true);

        foreach ($codes as $code) {
            MacCheckout::create([
                'mac_code' => $code,
                'user_id' => $request->user_id,
                'taken_at' => now(),
            ]);
        }

        return redirect()->route('mac-checkouts.index')->with('success', 'Les appareils ont été enregistrés.');
    }
}
