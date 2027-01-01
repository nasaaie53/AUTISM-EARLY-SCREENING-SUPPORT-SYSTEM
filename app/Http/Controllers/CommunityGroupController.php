<?php

namespace App\Http\Controllers;

use App\Models\CommunityGroup;
use App\Models\GroupComment;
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
                '%'.$request->input('search').'%'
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

        $posts = $group->messages()
            ->with(['parent', 'comments' => function ($query) {
                $query->with('parent')->orderBy('created_at')->orderBy('commentID');
            }])
            ->orderByDesc('messageDateTime')
            ->orderByDesc('messageID')
            ->get();

        return view('community.show', compact(
            'group',
            'posts'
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
            'postTitle' => 'required|string|max:150',
            'messageContent' => 'required|string|max:2000',
        ]);

        GroupMessage::create([
            'parentID' => auth()->id(),
            'groupID' => $groupID,
            'postTitle' => $validated['postTitle'],
            'messageContent' => $validated['messageContent'],
            'messageDateTime' => now(),
        ]);

        return redirect()->route('community.show', $groupID)
            ->with('status', 'Post published successfully.');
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
            'postTitle' => 'required|string|max:150',
            'messageContent' => 'required|string|max:2000',
        ]);

        $message->update($validated);

        return redirect()->route('community.show', $message->groupID)
            ->with('status', 'Post updated successfully.');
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
            ->with('status', 'Post deleted successfully.');
    }

    public function storeComment(Request $request, $messageID)
    {
        $post = $this->forumPost($messageID);

        $validated = $request->validate([
            'commentContent' => 'required|string|max:1000',
        ]);

        $post->comments()->create([
            'parentID' => auth()->id(),
            'commentContent' => $validated['commentContent'],
        ]);

        return redirect()->route('community.show', $post->groupID)
            ->withFragment('post-'.$post->messageID)
            ->with('status', 'Comment posted successfully.');
    }

    public function updateComment(Request $request, $commentID)
    {
        $comment = GroupComment::findOrFail($commentID);
        $post = $this->forumPost($comment->messageID);

        abort_unless($comment->parentID == auth()->id(), 403);

        $validated = $request->validate([
            'commentContent' => 'required|string|max:1000',
        ]);

        $comment->update($validated);

        return redirect()->route('community.show', $post->groupID)
            ->withFragment('post-'.$post->messageID)
            ->with('status', 'Comment updated successfully.');
    }

    public function destroyComment($commentID)
    {
        $comment = GroupComment::findOrFail($commentID);
        $post = $this->forumPost($comment->messageID);

        abort_unless($comment->parentID == auth()->id(), 403);

        $comment->delete();

        return redirect()->route('community.show', $post->groupID)
            ->withFragment('post-'.$post->messageID)
            ->with('status', 'Comment deleted successfully.');
    }

    private function forumPost($messageID): GroupMessage
    {
        abort_unless(auth()->check() && auth()->user()->isParent(), 403);

        $post = GroupMessage::findOrFail($messageID);

        abort_unless(
            $post->group->parents()->where('users.id', auth()->id())->exists(),
            403
        );

        return $post;
    }
}
