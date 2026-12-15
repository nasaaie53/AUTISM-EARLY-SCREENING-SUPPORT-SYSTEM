<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Child;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        $children = $request->user()->children()->orderBy('name')->get();

        return view('appointments.parent.children.index', compact('children'));
    }

    public function create(): View
    {
        return view('appointments.parent.children.form', ['child' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->children()->create($this->validated($request));

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child added.');
    }

    public function edit(Request $request, Child $child): View
    {
        $this->authorizeChild($request, $child);

        return view('appointments.parent.children.form', compact('child'));
    }

    public function update(Request $request, Child $child): RedirectResponse
    {
        $this->authorizeChild($request, $child);

        $child->update($this->validated($request));

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child details updated.');
    }

    public function destroy(Request $request, Child $child): RedirectResponse
    {
        $this->authorizeChild($request, $child);

        if ($child->appointments()->exists()) {
            return back()->with('error', "{$child->name} has appointment history and cannot be removed.");
        }

        $child->delete();

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child removed.');
    }

    private function authorizeChild(Request $request, Child $child): void
    {
        abort_unless((int) $child->parent_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'date_of_birth' => [
                'required',
                'date',
                'before_or_equal:today',
                'after_or_equal:' . now()->subYears(18)->toDateString(),
            ],
            'gender' => ['required', 'in:male,female'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
