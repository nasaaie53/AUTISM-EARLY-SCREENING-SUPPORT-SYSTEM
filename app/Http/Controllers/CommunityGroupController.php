<?php

namespace App\Http\Controllers;

use App\Models\CommunityGroup;
use App\Models\GroupMessage;
use Illuminate\Http\Request;

class CommunityGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = CommunityGroup::query();

        if ($request->filled('search')) {
            $query->where(
                'groupName',
                'like',
                '%' . $request->input('search') . '%'
            );
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $groups = $query->withCount('parents')
            ->orderBy('groupID')
            ->get();

        $categories = [
            'Diagnosis Support',
            'Sensory Tips',
            'School & Edu',
            'Local Meetups',
        ];

        $joinedGroupIDs = [];

        if (auth()->check() && auth()->user()->isParent()) {
            $joinedGroupIDs = CommunityGroup::whereHas('parents', function ($query) {
                $query->where('users.id', auth()->id());
            })->pluck('groupID')->toArray();
        }

        return view('community.index', compact(
            'groups',
            'categories',
            'joinedGroupIDs'
        ));
    }

    public function show($groupID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $group = CommunityGroup::findOrFail($groupID);

        abort_unless(
            $group->parents()
                ->where('users.id', auth()->id())
                ->exists(),
            403
        );

        $messages = $group->messages()
            ->with('parent')
            ->orderBy('messageDateTime')
            ->orderBy('messageID')
            ->get();

        return view('community.show', compact(
            'group',
            'messages'
        ));
    }

    public function join($groupID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $group = CommunityGroup::findOrFail($groupID);

        $group->parents()->syncWithoutDetaching([auth()->id()]);

        return redirect()->route('community.index')
            ->with('status', 'You have successfully joined the group.');
    }

    public function leave($groupID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $group = CommunityGroup::findOrFail($groupID);

        $group->parents()->detach(auth()->id());

        return redirect()->route('community.index')
            ->with('status', 'You have successfully left the group.');
    }

    public function storeMessage(Request $request, $groupID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $group = CommunityGroup::findOrFail($groupID);

        abort_unless(
            $group->parents()
                ->where('users.id', auth()->id())
                ->exists(),
            403
        );

        $validated = $request->validate([
            'messageContent' => 'required|string|max:2000',
        ]);

        GroupMessage::create([
            'parentID' => auth()->id(),
            'groupID' => $groupID,
            'messageContent' => $validated['messageContent'],
            'messageDateTime' => now(),
        ]);

        return redirect()->route('community.show', $groupID)
            ->with('status', 'Message sent successfully.');
    }

    public function updateMessage(Request $request, $messageID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $message = GroupMessage::findOrFail($messageID);

        abort_unless($message->parentID == auth()->id(), 403);

        abort_unless(
            $message->group->parents()
                ->where('users.id', auth()->id())
                ->exists(),
            403
        );

        $validated = $request->validate([
            'messageContent' => 'required|string|max:2000',
        ]);

        $message->update($validated);

        return redirect()->route('community.show', $message->groupID)
            ->with('status', 'Message updated successfully.');
    }

    public function destroyMessage($messageID)
    {
        abort_unless(
            auth()->check() && auth()->user()->isParent(),
            403
        );

        $message = GroupMessage::findOrFail($messageID);

        abort_unless($message->parentID == auth()->id(), 403);

        abort_unless(
            $message->group->parents()
                ->where('users.id', auth()->id())
                ->exists(),
            403
        );

        $groupID = $message->groupID;

        $message->delete();

        return redirect()->route('community.show', $groupID)
            ->with('status', 'Message deleted successfully.');
    }
}