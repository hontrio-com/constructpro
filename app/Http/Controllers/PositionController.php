<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::withCount('employees')->orderBy('name')->get();
        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        return view('positions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100|unique:positions,name',
            'cor_code' => 'nullable|string|max:20',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Position::create($validated);

        return redirect()->route('positions.index')
                         ->with('success', 'Funcție adăugată cu succes.');
    }

    public function edit(Position $position)
    {
        return view('positions.edit', compact('position'));
    }

    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100|unique:positions,name,' . $position->id,
            'cor_code' => 'nullable|string|max:20',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $position->update($validated);

        return redirect()->route('positions.index')
                         ->with('success', 'Funcție actualizată.');
    }

    public function destroy(Position $position)
    {
        if ($position->employees()->count() > 0) {
            return redirect()->route('positions.index')
                             ->with('error', 'Nu poți șterge o funcție care are angajați.');
        }

        $position->delete();
        return redirect()->route('positions.index')
                         ->with('success', 'Funcție ștearsă.');
    }

    public function show(Position $position)
    {
        return redirect()->route('positions.index');
    }
}