<!-- resources/views/assignments/show.blade.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="content d-flex flex-column flex-column-fluid py-5" id="kt_content">
    <div class="container-lg">

        <!-- ✅ Alert success -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- 🧭 Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-white shadow-sm p-3 rounded-3">
                <li class="breadcrumb-item fw-semibold">
                    <i class="bi bi-journal-text me-1 text-primary"></i> Course: {{ $course->full_name ?? '-' }}
                </li>
                <li class="breadcrumb-item fw-semibold">Topic: {{ $topic->title ?? '-' }}</li>
                <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">
                    Subtopic: {{ $subtopic->title ?? '-' }}
                </li>
            </ol>
        </nav>

        <!-- 📄 Assignment Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-4 px-4 border-bottom">
                <h2 class="fw-bold text-primary mb-2">{{ $assignment->name }}</h2>
                <div class="d-flex flex-wrap text-muted small">
                    <div class="me-4">
                        <i class="bi bi-calendar-event me-1 text-primary"></i>
                        <span class="fw-semibold">Open:</span> {{ $assignment->created_at->format('d M Y, h:i A') }}
                    </div>
                    @if($assignment->due_date)
                        <div>
                            <i class="bi bi-hourglass-split me-1 text-danger"></i>
                            <span class="fw-semibold">Due date:</span> {{ $assignment->due_date->format('d M Y, h:i A') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-body p-4">

                <!-- ✏️ Description -->
                <div class="mb-5">
                    <h5 class="fw-semibold text-secondary mb-3">
                        <i class="bi bi-card-text me-2 text-primary"></i> Assignment Description
                    </h5>
                    <div class="bg-light border rounded-3 p-3">
                        {!! $assignment->description ?? '<em>No description provided.</em>' !!}
                    </div>

                    @if($assignment->content)
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">
                                <i class="bi bi-paperclip me-2 text-primary"></i> Attached File
                            </h6>
                            <a href="{{ Storage::url($assignment->content) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-file-earmark-text me-1"></i> {{ basename($assignment->content) }}
                            </a>
                        </div>
                    @endif
                </div>

                <hr class="my-4">

                <!-- 📊 Grading Summary -->
                <h5 class="fw-semibold text-secondary mb-3">
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i> Grading Summary
                </h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="w-25 bg-light">Hidden from students</th>
                                <td>No</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Participants</th>
                                <td>{{ $participants }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Submitted</th>
                                <td>{{ $submitted }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ⏳ Time Remaining -->
                <div class="mt-4">
                    <h5 class="fw-semibold text-secondary mb-2">
                        <i class="bi bi-clock-history me-2 text-primary"></i> Time Remaining
                    </h5>
                    <p class="mb-0">
                        @if($assignment->due_date && $assignment->created_at)
                            @php
                                $createdAt = \Carbon\Carbon::parse($assignment->created_at);
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $remaining = $createdAt->diffForHumans($dueDate, [
                                    'parts' => 3,
                                    'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE
                                ]);
                            @endphp
                            <span class="badge bg-info text-dark px-3 py-2">{{ $remaining }}</span>
                        @else
                            <span class="text-muted">No due date</span>
                        @endif
                    </p>
                </div>

                <!-- 🧑‍🎓 Student Submissions -->
                <div class="mt-5">
                    <h5 class="fw-semibold text-secondary mb-3">
                        <i class="bi bi-people-fill me-2 text-primary"></i> Student Submissions
                    </h5>

                    @if($submissions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>NRP</th>
                                        <th>Student</th>
                                        <th>Submitted At</th>
                                        <th>Files</th>
                                        <th>Grade</th>
                                        <th>Comments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($submissions as $index => $submission)
                                        <tr>
                                            <td>{{ $submission->user->id ?? 'Unknown' }}</td>
                                            <td>{{ $submission->user->name ?? 'Unknown' }}</td>
                                            <td>
                                                @php
                                                    $submitTime = $submission->submitted_at ?? $submission->created_at;
                                                @endphp
                                                @if($submitTime)
                                                    {{ $submitTime->format('d M Y, H:i') }}
                                                    <small class="text-muted d-block">({{ $submitTime->diffForHumans() }})</small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $filePaths = is_array($submission->file_path)
                                                        ? $submission->file_path
                                                        : json_decode($submission->file_path, true);
                                                @endphp
                                                @if($filePaths)
                                                    @foreach($filePaths as $filePath)
                                                        <a href="{{ Storage::url($filePath) }}" target="_blank"
                                                           class="btn btn-sm btn-outline-primary d-block mb-1">
                                                            <i class="bi bi-file-earmark-arrow-down me-1"></i> {{ basename($filePath) }}
                                                        </a>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">No file</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <!-- Tombol Grade -->
                                                <button class="btn btn-sm {{ $submission->grade ? 'btn-success' : 'btn-primary' }}"
                                                        data-bs-toggle="modal" data-bs-target="#gradeModal-{{ $submission->id }}">
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    {{ $submission->grade ? 'Edit Grade' : 'Grade' }}
                                                </button>

                                                @if($submission->grade)
                                                    <div class="mt-2">
                                                        <span class="badge bg-success">{{ $submission->grade->grade }}/100</span>
                                                    </div>
                                                @endif

                                                <!-- Modal Grading -->
                                                <div class="modal fade" id="gradeModal-{{ $submission->id }}" tabindex="-1"
                                                     aria-labelledby="gradeModalLabel-{{ $submission->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content rounded-4 shadow-lg">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h5 class="modal-title">
                                                                    <i class="bi bi-bar-chart-fill me-2"></i> Grade Submission
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="{{ route('assignments.grade', $submission->id) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-semibold">Student</label>
                                                                        <input type="text" class="form-control" value="{{ $submission->user->name }}" readonly>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-semibold">Grade (0-100)</label>
                                                                        <input type="number" name="grade" class="form-control"
                                                                               value="{{ $submission->grade->grade ?? '' }}" min="0" max="100" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-semibold">Feedback</label>
                                                                        <textarea name="feedback" class="form-control" rows="3"
                                                                                  placeholder="Optional feedback...">{{ $submission->grade->feedback ?? '' }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary">Save Grade</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center align-top">
                                                <a href="#" class="btn btn-sm btn-outline-secondary"
                                                   data-bs-toggle="collapse" data-bs-target="#comments-{{ $submission->id }}">
                                                    <i class="bi bi-chat-left-text me-1"></i> View
                                                </a>

                                                <div class="collapse mt-2 text-start" id="comments-{{ $submission->id }}">
                                                    <div class="border rounded-3 bg-light p-3">
                                                        @if($submission->comments->count() > 0)
                                                            @foreach($submission->comments as $comment)
                                                                <div class="mb-2">
                                                                    <strong>{{ $comment->user->name ?? 'Unknown' }}</strong>
                                                                    <small class="text-muted">({{ $comment->created_at->diffForHumans() }})</small>
                                                                    <div class="ms-2">{{ $comment->comment }}</div>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <em class="text-muted">No comments yet.</em>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info d-flex align-items-center mb-0">
                            <i class="bi bi-info-circle me-2"></i> No submissions yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 🎨 Custom Style -->
<style>
    .breadcrumb {
        background-color: #f8f9fa !important;
    }
    .card-header h2 {
        font-size: 1.7rem;
    }
    .table th {
        font-weight: 600;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    .bg-light {
        background-color: #f9fafb !important;
    }
    .btn-outline-secondary {
        border-radius: 50px;
    }
</style>
