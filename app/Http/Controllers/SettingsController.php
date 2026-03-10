<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = CompanySetting::first() ?? new CompanySetting();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name'    => 'required|string|max:255',
            'cui'             => 'required|string|max:20',
            'reg_com'         => 'nullable|string|max:50',
            'address'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:100',
            'county'          => 'nullable|string|max:100',
            'contact_phone'   => 'nullable|string|max:20',
            'contact_email'   => 'nullable|email|max:100',
            'bank_name'       => 'nullable|string|max:100',
            'iban'            => 'nullable|string|max:34',
            'director_name'   => 'nullable|string|max:150',
            'hr_name'         => 'nullable|string|max:150',
            'logo'            => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo_path'] = $path;
        }

        CompanySetting::updateOrCreate([], $validated);

        return redirect()->route('settings.index')
                         ->with('success', 'Setările au fost salvate cu succes.');
    }
}