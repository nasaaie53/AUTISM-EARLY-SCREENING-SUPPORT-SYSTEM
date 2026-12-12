@extends('layouts.app')

@section('title', 'NGO Export Report & Comments — AutismCare Portal')

@section('content')
<section class="hero-banner hero-ngo">
    <div>
        <span class="hero-tag">NGO Report Export • With Comment CRUD</span>
        <h1>Export Analytics Report &amp; NGO Remarks</h1>
        <p>
            Review compiled child data, add or edit official NGO evaluation comments below, and export the complete report as CSV or printable PDF.
        </p>
    </div>
    <div class="hero-actions">
        <a class="btn btn-outline" href="{{ route('reporting.ngo', request()->query()) }}">
            &larr; Back to NGO Dashboard
        </a>
        <a class="btn btn-outline" href="{{ route('reporting.ngo.csv', request()->query()) }}">
            Download CSV (With Comments)
        </a>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            Print / Save PDF
        </button>
    </div>
</section>

@if (! $tableReady)
    <div class="error-summary">
        <strong>Database table not migrated yet:</strong> Run <code>php artisan migrate</code> in your VS Code terminal to activate NGO comment CRUD storage.
    </div>
@endif

<div class="export-layout">
    {{-- Left Column: Create / Update Comment Form (Hidden When Printing) --}}
    <section class="card no-print">
        <div class="card-head">
            <div>
                <h2>{{ $editingComment ? 'Update NGO Comment' : 'Add New NGO Comment' }}</h2>
                <p>
                    {{ $editingComment
                        ? 'Editing Comment #CMT-' . $editingComment->id . '. Save your changes below.'
                        : 'Attach remarks, follow-up recommendations, or observations to this export report.' }}
                </p>
            </div>
            @if ($editingComment)
                <span class="badge badge-warning">Edit Mode</span>
            @else
                <span class="badge badge-info">Create</span>
            @endif
        </div>

        <form method="POST"
              action="{{ $editingComment
                  ? route('reporting.comments.update', array_merge(['reportComment' => $editingComment->id], request()->only(['period', 'category', 'search'])))
                  : route('reporting.comments.store', request()->only(['period', 'category', 'search'])) }}"
              class="crud-form">
            @csrf
            @if ($editingComment)
                @method('PUT')
            @endif

            <div class="field">
                <label for="report_target">Select Report / Child</label>
                <select id="report_target" onchange="syncReportSelection(this)">
                    @foreach ($allReports as $rep)
                        @php
                            $isSelected = old('report_code', $editingComment->report_code ?? '') === $rep['code'];
                        @endphp
                        <option value="{{ $rep['code'] }}|{{ $rep['child_name'] }}" @selected($isSelected)>
                            {{ $rep['code'] }} — {{ $rep['child_name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="crud-row-2">
                <div class="field">
                    <label for="report_code">Report Code</label>
                    <input id="report_code" type="text" name="report_code"
                           value="{{ old('report_code', $editingComment->report_code ?? $allReports[0]['code']) }}" required>
                </div>
                <div class="field">
                    <label for="child_name">Child Name</label>
                    <input id="child_name" type="text" name="child_name"
                           value="{{ old('child_name', $editingComment->child_name ?? $allReports[0]['child_name']) }}" required>
                </div>
            </div>

            <div class="crud-row-2">
                <div class="field">
                    <label for="author_name">NGO Officer / Reviewer</label>
                    <input id="author_name" type="text" name="author_name"
                           value="{{ old('author_name', $editingComment->author_name ?? 'Puan Aisyah Rahman (NGO Coordinator)') }}"
                           placeholder="Enter reviewer name" required>
                </div>
                <div class="field">
                    <label for="comment_category">Comment Tag</label>
                    @php
                        $selectedCat = old('category', $editingComment->category ?? 'Observation');
                    @endphp
                    <select id="comment_category" name="category" required>
                        <option value="Observation" @selected($selectedCat === 'Observation')>Observation</option>
                        <option value="Follow-up" @selected($selectedCat === 'Follow-up')>Follow-up</option>
                        <option value="Recommendation" @selected($selectedCat === 'Recommendation')>Recommendation</option>
                        <option value="Milestone" @selected($selectedCat === 'Milestone')>Milestone</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="comment_text">NGO Comment / Case Remark</label>
                <textarea id="comment_text" name="comment" rows="4"
                          placeholder="Write clinical observation, intervention suggestion, or report conclusion..." required>{{ old('comment', $editingComment->comment ?? '') }}</textarea>
            </div>

            <div class="crud-actions">
                <button type="submit" class="btn btn-primary" @disabled(! $tableReady)>
                    {{ $editingComment ? 'Update Comment' : 'Save Comment to Report' }}
                </button>
                @if ($editingComment)
                    <a href="{{ route('reporting.ngo.export', request()->only(['period', 'category', 'search'])) }}" class="btn btn-outline">
                        Cancel Edit
                    </a>
                @endif
            </div>
        </form>
    </section>

    {{-- Right Column: Printable Official Report Preview + Saved Comments (Read / Edit / Delete) --}}
    <section class="card report-sheet">
        <div class="report-sheet-header">
            <div>
                <span class="hero-tag">Official NGO Export Preview</span>
                <h2>AutismCare Consolidated Analytics Report</h2>
                <p>Generated on {{ now()->format('d M Y, h:i A') }} • Period: {{ strtoupper($filters['period']) }} • Module: {{ ucfirst($filters['category']) }}</p>
            </div>
            <div class="report-sheet-badge">
                <strong>{{ count($reports) }}</strong>
                <span>Child Records</span>
            </div>
        </div>

        <div class="table-wrap" style="margin-bottom: 1.5rem;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Child</th>
                        <th>Module</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $row)
                        <tr>
                            <td><strong>{{ $row['code'] }}</strong></td>
                            <td>{{ $row['child_name'] }}</td>
                            <td>{{ $row['module'] }}</td>
                            <td><strong>{{ $row['score'] }}</strong></td>
                            <td><span class="badge badge-{{ $row['status_type'] }}">{{ $row['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-head" style="margin-top: 1rem; border-top: 1px solid var(--border); padding-top: 1.25rem;">
            <div>
                <h2>NGO Report Comments ({{ $comments->count() }})</h2>
                <p>Saved comments below are automatically included in PDF prints and CSV exports.</p>
            </div>
        </div>

        @if ($comments->isEmpty())
            <div class="empty-comment-box">
                No NGO comments recorded yet. Use the form on the left to create your first report comment.
            </div>
        @else
            <div class="comment-list">
                @foreach ($comments as $item)
                    @php
                        $tagClass = match ($item->category) {
                            'Follow-up' => 'warning',
                            'Milestone' => 'success',
                            'Recommendation' => 'info',
                            default => 'info',
                        };
                    @endphp
                    <article class="comment-item {{ ($editingComment && $editingComment->id === $item->id) ? 'is-editing' : '' }}">
                        <div class="comment-head">
                            <div>
                                <span class="badge badge-{{ $tagClass }}">{{ $item->category }}</span>
                                <strong>{{ $item->child_name }}</strong>
                                <span class="comment-ref">({{ $item->report_code }})</span>
                            </div>
                            <span class="comment-date">{{ $item->updated_at->format('d M Y, h:i A') }}</span>
                        </div>

                        <p class="comment-body">{{ $item->comment }}</p>

                        <div class="comment-foot">
                            <span class="comment-author">Logged by: <strong>{{ $item->author_name }}</strong></span>

                            <div class="comment-crud-btns no-print">
                                <a href="{{ route('reporting.ngo.export', array_merge(request()->only(['period', 'category', 'search']), ['edit' => $item->id])) }}"
                                   class="btn-mini btn-mini-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('reporting.comments.destroy', array_merge(['reportComment' => $item->id], request()->only(['period', 'category', 'search']))) }}"
                                      onsubmit="return confirm('Delete this NGO comment permanently?');"
                                      style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-mini btn-mini-delete">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    function syncReportSelection(selectEl) {
        const parts = selectEl.value.split('|');
        if (parts.length === 2) {
            document.getElementById('report_code').value = parts[0];
            document.getElementById('child_name').value = parts[1];
        }
    }
</script>
@endpush