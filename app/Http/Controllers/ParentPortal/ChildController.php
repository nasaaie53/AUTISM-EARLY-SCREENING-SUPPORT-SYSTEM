<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\ChildProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        $children = $request->user()->children()->orderBy('child_name')->get();

        return view('appointments.parent.children.index', compact('children'));
    }

    public function create(): View
    {
        return view('appointments.parent.children.form', ['child' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $code = 'CHD-'.date('Y').'-'.str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
        while (ChildProfile::where('child_code', $code)->exists()) {
            $code = 'CHD-'.date('Y').'-'.Str::upper(Str::random(4));
        }

        $data = $this->validated($request);
        $data['child_code'] = $code;

        $request->user()->children()->create($data);

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child added.');
    }

    public function edit(Request $request, ChildProfile $child): View
    {
        $this->authorizeChild($request, $child);

        return view('appointments.parent.children.form', compact('child'));
    }

    public function update(Request $request, ChildProfile $child): RedirectResponse
    {
        $this->authorizeChild($request, $child);

        $child->update($this->validated($request));

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child details updated.');
    }

    public function destroy(Request $request, ChildProfile $child): RedirectResponse
    {
        $this->authorizeChild($request, $child);

        if ($child->appointments()->exists()) {
            return back()->with('error', "{$child->child_name} has appointment history and cannot be removed.");
        }

        $child->delete();

        return redirect()->route('appointments.parent.children.index')->with('success', 'Child removed.');
    }

    private function authorizeChild(Request $request, ChildProfile $child): void
    {
        abort_unless((int) $child->user_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'child_name' => ['required', 'string', 'max:120'],
            'date_of_birth' => [
                'required',
                'date',
                'before_or_equal:today',
                'after_or_equal:'.now()->subYears(18)->toDateString(),
            ],
            'gender' => ['required', 'in:male,female'],
            'developmental_notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
