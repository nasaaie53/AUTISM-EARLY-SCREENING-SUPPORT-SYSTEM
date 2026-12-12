<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabNoteController extends Controller
{
    // READ: show a list of all notes, newest first.
    public function index(): View
    {
        $notes = Note::latest()->get();

        return view('lab.notes.index', ['notes' => $notes]);
    }

    // CREATE, part 1: show the empty form.
    public function create(): View
    {
        return view('lab.notes.create');
    }

    // CREATE, part 2: check the submitted form, then save a new row.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string'],
        ]);

        $note = Note::create($data);

        return to_route('lab.notes.show', $note)->with('success', 'Note created.');
    }

    // READ: show one note.
    public function show(Note $note): View
    {
        return view('lab.notes.show', ['note' => $note]);
    }

    // UPDATE, part 1: show the form filled with the saved values.
    public function edit(Note $note): View
    {
        return view('lab.notes.edit', ['note' => $note]);
    }

    // UPDATE, part 2: check the submitted form, then change the row.
    public function update(Request $request, Note $note): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string'],
        ]);

        $note->update($data);

        return to_route('lab.notes.show', $note)->with('success', 'Note updated.');
    }

    // DELETE: remove the row, then go back to the list.
    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return to_route('lab.notes.index')->with('success', 'Note deleted.');
    }
}
