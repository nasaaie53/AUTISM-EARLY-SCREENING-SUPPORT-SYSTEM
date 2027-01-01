@extends('layouts.app')
@section('title', $group->groupName . ' Forum')
@push('styles')
<style>
    .forum-feed { max-width: 900px; margin: 0 auto; display: grid; gap: 20px; }
    .forum-post { display: grid; gap: 16px; scroll-margin-top: 24px; }
    .forum-feed .card { min-width: 0; }
    .forum-meta { color: #64748b; font-size: 13px; margin: 4px 0; }
    .forum-text { white-space: pre-wrap; overflow-wrap: anywhere; margin: 0; line-height: 1.65; }
    .forum-title { margin: 0; color: #012047; overflow-wrap: anywhere; }
    .forum-author { display: flex; align-items: center; gap: 10px; }
    .forum-avatar { width: 38px; height: 38px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; background: #e3efff; color: #1551a0; font-weight: 700; }
    .forum-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: start; }
    .forum-comments { border-top: 1px solid #e2e8f0; padding-top: 16px; display: grid; gap: 12px; }
    .forum-comment { padding: 12px 16px; background: #f5f8fc; border-radius: 12px; }
    .forum-comment .forum-actions { margin-top: 8px; }
    .forum-actions details { max-width: 100%; }
    .forum-actions details[open] { flex-basis: 100%; }
    .forum-actions summary { cursor: pointer; list-style: none; width: fit-content; }
    .forum-actions summary::-webkit-details-marker { display: none; }
    .forum-actions details form { margin-top: 10px; }
    .forum-feed textarea { width: 100%; box-sizing: border-box; resize: vertical; }
    .forum-comment-form { display: grid; gap: 8px; }
    .forum-comment-form button { justify-self: end; }
</style>
@endpush
@section('content')
    <section class="hero-banner hero-parent">
        <div>
            <span class="hero-tag">Community Forum</span>
            <h1>{{ $group->groupName }}</h1>
            <p>{{ $group->groupDescription }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('community.index') }}" class="btn btn-outline">Back to Groups</a>
        </div>
    </section>

    <section class="section-block forum-feed">
        <div class="card">
            <div class="section-heading">
                <h2>Create a post</h2>
                <p>{{ $group->category }} · {{ $group->parents()->count() }} member(s)</p>
            </div>
            <form action="{{ route('community.message.store', $group->groupID) }}" method="POST" class="crud-form">
                @csrf
                <div class="field">
                    <label for="postTitle">Title</label>
                    <input id="postTitle" name="postTitle" type="text" maxlength="150" placeholder="Give your discussion a title" required>
                </div>
                <div class="field">
                    <label for="messageContent">Post</label>
                    <textarea id="messageContent" name="messageContent" rows="4" maxlength="2000" required placeholder="Share your experience or ask a question..."></textarea>
                </div>
                <div class="crud-actions">
                    <button type="submit" class="btn btn-primary">Publish Post</button>
                </div>
            </form>
        </div>

        <div class="section-heading">
            <h2>Group Discussions</h2>
            <p>{{ $posts->count() }} post(s) · Newest first</p>
        </div>

        @forelse ($posts as $post)
            <article class="card forum-post" id="post-{{ $post->messageID }}">
                <div class="forum-author">
                    <div class="forum-avatar" aria-hidden="true">{{ strtoupper(substr($post->parent->name ?? 'P', 0, 1)) }}</div>
                    <div>
                        <strong>{{ $post->parent->name ?? 'Former member' }}{{ $post->parentID == auth()->id() ? ' (You)' : '' }}</strong>
                        <p class="forum-meta">{{ \Carbon\Carbon::parse($post->messageDateTime)->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                <h2 class="forum-title">{{ $post->postTitle ?? 'Discussion' }}</h2>
                <p class="forum-text">{{ $post->messageContent }}</p>

                @if ($post->parentID == auth()->id())
                    <div class="forum-actions">
                        <details>
                            <summary class="btn btn-mini btn-mini-edit">Edit Post</summary>
                            <form action="{{ route('community.message.update', $post->messageID) }}" method="POST" class="crud-form">
                                @csrf
                                @method('PUT')
                                <div class="field">
                                    <label for="edit-title-{{ $post->messageID }}">Title</label>
                                    <input id="edit-title-{{ $post->messageID }}" type="text" name="postTitle" value="{{ $post->postTitle ?? 'Discussion' }}" maxlength="150" required>
                                </div>
                                <div class="field">
                                    <label for="edit-post-{{ $post->messageID }}">Post</label>
                                    <textarea id="edit-post-{{ $post->messageID }}" name="messageContent" rows="3" maxlength="2000" required>{{ $post->messageContent }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>
                        </details>
                        <form action="{{ route('community.message.destroy', $post->messageID) }}" method="POST"
                              onsubmit="return confirm('Delete this post and all its comments?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-mini btn-mini-delete">Delete Post</button>
                        </form>
                    </div>
                @endif

                <div class="forum-comments">
                    <strong>{{ $post->comments->count() }} Comment(s)</strong>
                    @forelse ($post->comments as $comment)
                        <div class="forum-comment">
                            <strong>{{ $comment->parent->name ?? 'Former member' }}{{ $comment->parentID == auth()->id() ? ' (You)' : '' }}</strong>
                            <p class="forum-meta">{{ $comment->created_at->format('d M Y, h:i A') }}</p>
                            <p class="forum-text">{{ $comment->commentContent }}</p>
                            @if ($comment->parentID == auth()->id())
                                <div class="forum-actions">
                                    <details>
                                        <summary class="btn btn-mini btn-mini-edit">Edit</summary>
                                        <form action="{{ route('community.comment.update', $comment->commentID) }}" method="POST" class="crud-form">
                                            @csrf
                                            @method('PUT')
                                            <div class="field">
                                                <label for="edit-comment-{{ $comment->commentID }}">Edit Comment</label>
                                                <textarea id="edit-comment-{{ $comment->commentID }}" name="commentContent" rows="2" maxlength="1000" required>{{ $comment->commentContent }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('community.comment.destroy', $comment->commentID) }}" method="POST"
                                          onsubmit="return confirm('Delete this comment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-mini btn-mini-delete">Delete</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="forum-meta">No comments yet.</p>
                    @endforelse
                    <form action="{{ route('community.comment.store', $post->messageID) }}" method="POST" class="forum-comment-form crud-form">
                        @csrf
                        <div class="field">
                            <label for="comment-{{ $post->messageID }}">Write a comment</label>
                            <textarea id="comment-{{ $post->messageID }}" name="commentContent" rows="2" maxlength="1000" placeholder="Add to the discussion..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Post Comment</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-module">
                <h2>No Posts Yet</h2>
                <p>Start the first discussion in this group.</p>
            </div>
        @endforelse
    </section>
@endsection
