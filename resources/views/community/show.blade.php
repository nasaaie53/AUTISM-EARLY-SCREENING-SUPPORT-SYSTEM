@extends('layouts.app')
@section('title', $group->groupName)
@push('styles')
<style>
    .community-chat {
        padding: 0;
        overflow: hidden;
    }
    .chat-header {
        padding: 20px;
        background: #eef6ff;
        border-bottom: 1px solid #dbeafe;
    }
    .chat-header h2 {
        color: #012047;
        margin: 0 0 8px;
    }
    .chat-messages {
        min-height: 350px;
        max-height: 500px;
        overflow-y: auto;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        background: #ffffff;
    }
    .chat-row {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }
    .chat-row.own-message {
        align-items: flex-end;
    }
    .chat-bubble {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 16px 16px 16px 4px;
        background: #eef2f7;
        color: #012047;
        overflow-wrap: anywhere;
    }
    .own-message .chat-bubble {
        background: #0e82fd;
        color: #ffffff;
        border-radius: 16px 16px 4px 16px;
    }
    .chat-name {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .chat-text {
        margin: 0;
        white-space: pre-wrap;
    }
    .chat-time {
        display: block;
        text-align: right;
        font-size: 11px;
        opacity: 0.8;
        margin-top: 8px;
    }
    .chat-actions {
        display: flex;
        gap: 8px;
        margin-top: 6px;
    }
    .chat-input-area {
        padding: 20px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .chat-input-form {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }
    .chat-input-form textarea {
        flex: 1;
        min-width: 0;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font: inherit;
        resize: vertical;
    }
    .chat-edit-form {
        width: 75%;
        margin-top: 10px;
    }
    .chat-empty {
        text-align: center;
        color: #64748b;
        margin: auto;
    }
    @media (max-width: 600px) {
        .chat-bubble,
        .chat-edit-form {
            max-width: 90%;
            width: auto;
        }
        .chat-input-form {
            flex-wrap: wrap;
        }
    }
</style>
@endpush
@section('content')
    <section class="hero-banner hero-parent">
        <div>
            <span class="hero-tag">Community Group</span>
            <h1>{{ $group->groupName }}</h1>
            <p>{{ $group->groupDescription }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('community.index') }}"
               class="btn btn-outline">
                Back to Groups
            </a>
        </div>
    </section>
    <section class="section-block">
        <div class="card community-chat">
            <div class="chat-header">
                <h2>{{ $group->groupName }}</h2>
                <span class="badge badge-info">
                    {{ $group->category }}
                </span>
                <span class="badge badge-success">
                    Joined
                </span>
                <p>
                    {{ $group->parents()->count() }} member(s)
                </p>
            </div>
            <div class="chat-messages" id="chatMessages">
                @forelse ($messages as $message)
                    <div class="chat-row {{ $message->parentID == auth()->id() ? 'own-message' : '' }}">
                        <div class="chat-bubble">
                            <div class="chat-name">
                                @if ($message->parentID == auth()->id())
                                    You
                                @else
                                    {{ $message->parent->name }}
                                @endif
                            </div>
                            <p class="chat-text">{{ $message->messageContent }}</p>
                            <span class="chat-time">
                                {{ \Carbon\Carbon::parse($message->messageDateTime)->format('d M Y, h:i A') }}
                            </span>
                        </div>
                        @if ($message->parentID == auth()->id())
                            <div class="chat-actions">
                                <button type="button"
                                        class="btn btn-mini btn-mini-edit"
                                        onclick="document.getElementById('edit-message-{{ $message->messageID }}').hidden = false;">
                                    Edit
                                </button>
                                <form action="{{ route('community.message.destroy', $message->messageID) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-mini btn-mini-delete">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            <div id="edit-message-{{ $message->messageID }}"
                                 class="chat-edit-form"
                                 hidden>
                                <form action="{{ route('community.message.update', $message->messageID) }}"
                                      method="POST"
                                      class="crud-form">
                                    @csrf
                                    @method('PUT')
                                    <div class="field">
                                        <label>Edit Message</label>
                                        <textarea name="messageContent"
                                                  rows="3"
                                                  maxlength="2000"
                                                  required>{{ $message->messageContent }}</textarea>
                                    </div>
                                    <div class="crud-actions">
                                        <button type="submit"
                                                class="btn btn-primary">
                                            Save
                                        </button>
                                        <button type="button"
                                                class="btn btn-outline"
                                                onclick="document.getElementById('edit-message-{{ $message->messageID }}').hidden = true;">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="chat-empty">
                        <h3>No Messages Yet</h3>
                        <p>Be the first to start a conversation.</p>
                    </div>
                @endforelse
            </div>
            <div class="chat-input-area">
                <form action="{{ route('community.message.store', $group->groupID) }}"
                      method="POST"
                      class="chat-input-form">
                    @csrf
                    <textarea name="messageContent"
                              rows="2"
                              maxlength="2000"
                              aria-label="Your message"
                              placeholder="Type your message..."
                              required>{{ old('messageContent') }}</textarea>
                    <button type="submit"
                            class="btn btn-primary">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
<script>
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
</script>
@endpush