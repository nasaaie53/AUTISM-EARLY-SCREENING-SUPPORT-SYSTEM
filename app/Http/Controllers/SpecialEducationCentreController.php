<?php

namespace App\Http\Controllers;

use App\Models\SpecialEducationCentre;
use Illuminate\Http\Request;

class SpecialEducationCentreController extends Controller
{
    public function index(Request $request)
    {
        $query = SpecialEducationCentre::query();

        // Search by centre name or location
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('centreName', 'like', '%'.$search.'%')
                    ->orWhere('centreAddress', 'like', '%'.$search.'%');
            });
        }

        // Filter by centre type
        if ($request->filled('centreType')) {
            $query->where('centreType', $request->input('centreType'));
        }

        $centres = $query->orderBy('centreName')->get();

        return view('centres.index', compact('centres'));
    }

    public function show($centreID)
    {
        $centre = SpecialEducationCentre::findOrFail($centreID);

        return view('centres.show', compact('centre'));
    }

    public function create()
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        return view('centres.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'centreName' => 'required|string|max:255',
            'centreAddress' => 'required|string',
            'contactNumber' => 'required|string|max:20',
            'emailAddress' => 'required|email|max:255',
            'centreType' => 'required|in:Public,Private',
            'services' => 'required|string',
        ]);

        $validated['ngoID'] = auth()->id();

        SpecialEducationCentre::create($validated);

        return redirect()->route('centre.index')
            ->with('status', 'Special education centre added successfully.');
    }

    public function edit($centreID)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $centre = SpecialEducationCentre::findOrFail($centreID);

        abort_unless($centre->ngoID == auth()->id(), 403);

        return view('centres.edit', compact('centre'));
    }

    public function update(Request $request, $centreID)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $centre = SpecialEducationCentre::findOrFail($centreID);

        abort_unless($centre->ngoID == auth()->id(), 403);

        $validated = $request->validate([
            'centreName' => 'required|string|max:255',
            'centreAddress' => 'required|string',
            'contactNumber' => 'required|string|max:20',
            'emailAddress' => 'required|email|max:255',
            'centreType' => 'required|in:Public,Private',
            'services' => 'required|string',
        ]);

        $centre->update($validated);

        return redirect()->route('centre.index')
            ->with('status', 'Special education centre updated successfully.');
    }

    public function destroy($centreID)
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);

        $centre = SpecialEducationCentre::findOrFail($centreID);

        abort_unless($centre->ngoID == auth()->id(), 403);

        $centre->delete();

        return redirect()->route('centre.index')
            ->with('status', 'Special education centre deleted successfully.');
    }
}
