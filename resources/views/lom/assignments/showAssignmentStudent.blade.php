<!-- resources/views/lom/assignments/showAssignmentStudent.blade.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="content d-flex flex-column flex-column-fluid py-5 bg-light" id="kt_content">
    <div class="container-lg">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-5">
            <ol class="breadcrumb bg-white p-3 rounded shadow-sm border">
                <li class="breadcrumb-item">
                    <a href="{{ route('courses.topics', $course->id) }}" class="text-decoration-none text-dark fw-semibold">
                        {{ $course->full_name }}
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('topics.show', [$course->id, $topic->id]) }}" class="text-decoration-none text-dark fw-semibold">
                        {{ $topic->title }}
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('topics.show', [$course->id, $topic->id]) }}" class="text-decoration-none text-dark fw-semibold">
                        {{ $subTopic->title }}
                    </a>
                </li>
                <li class="breadcrumb-item active fw-bold text-primary" aria-current="page">{{ $assignment->name }}</li>
            </ol>
        </nav>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Assignment Card -->
        <div class="card shadow-sm border-0 mb-5 rounded-4">
            <div class="card-header bg-white border-0 py-4">
                <h3 class="fw-bold mb-2">{{ $assignment->name }}</h3>
                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span><i class="bi bi-calendar-event me-1"></i>Created: {{ $assignment->created_at->format('d M Y, H:i') }}</span>
                    <span><i class="bi bi-hourglass-split me-1"></i>Due: {{ $assignment->due_date ? $assignment->due_date->format('d M Y, H:i') : 'No due date' }}</span>
                </div>
            </div>

            <div class="card-body p-4">

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Description</h5>
                    <div class="text-muted mb-3">{!! $assignment->description !!}</div>

                    @if($assignment->content && Storage::disk('public')->exists(str_replace('storage/', '', $assignment->content)))
                        <div class="p-3 bg-light rounded border">
                            <a href="{{ Storage::url($assignment->content) }}" download class="text-decoration-none text-primary fw-semibold">
                                <i class="bi bi-download me-2"></i>{{ basename($assignment->content) }}
                            </a>
                        </div>
                    @elseif($assignment->content)
                        <div class="p-3 bg-light rounded text-muted">File tugas tidak ditemukan.</div>
                    @endif
                </div>

                <!-- Submission Info -->
                @php
                    $now = \Carbon\Carbon::now();
                    $due = $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date) : null;
                    $isOverdue = $due ? $now->greaterThan($due) : false;
                @endphp

                <div class="card border-0 shadow-sm mb-4 rounded-3">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Submission Info</h5>
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-25 text-dark fw-semibold">Submission Status</th>
                                    <td>
                                        <span class="badge {{ $submission ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' }} px-3 py-2">
                                            {{ $submission ? 'Submitted' : 'No attempt' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-dark fw-semibold">Grading Status</th>
                                    <td>
                                        @if($grade)
                                            <span class="fw-semibold text-success">{{ $grade->grade }} / 100</span>
                                        @else
                                            <span class="text-muted">Not graded yet</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-dark fw-semibold">Feedback</th>
                                    <td>
                                        @if($grade && $grade->feedback)
                                            <span class="text-dark">{{ $grade->feedback }}</span>
                                        @else
                                            <span class="text-muted">No feedback yet</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-dark fw-semibold">Time Remaining</th>
                                    <td>
                                        @if($assignment->due_date)
                                            @if($isOverdue)
                                                <span class="text-danger fw-semibold">
                                                    Overdue by {{ $due->diffForHumans($now, ['parts' => 2, 'short' => true]) }}
                                                </span>
                                            @else
                                                <span class="text-success fw-semibold">
                                                    {{ $now->diffForHumans($due, ['parts' => 2, 'short' => true]) }} remaining
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted">No due date</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SUBMISSION SECTION -->
                @if(!$isOverdue)
                    @if(!$submission)
                        <!-- Submit Form -->
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body">
                                <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-upload me-2 text-primary"></i>Submit Your Work</h5>
                                <form action="{{ route('student.assignment.submit', $assignment->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="assign_id" value="{{ $assignment->id }}">

                                    <div class="mb-4">
                                        <label for="file_path" class="form-label fw-semibold text-dark">Upload Files</label>
                                        <input type="file" name="file_path[]" id="file_path" multiple required
                                            class="form-control"
                                            accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.gif,.bmp">
                                        <small class="text-muted">Max 50MB per file.</small>
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" id="confirm_submission" required>
                                        <label class="form-check-label text-dark" for="confirm_submission">
                                            I confirm this is my original work
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-primary px-5 py-2">
                                        <i class="bi bi-send-check me-2"></i> Submit Assignment
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Show Uploaded & Cancel Button -->
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body">
                                <div class="alert alert-info d-flex justify-content-between align-items-center">
                                    <div><i class="bi bi-info-circle me-2"></i>You have submitted this assignment.</div>
                                </div>

                                @if($submission && $submission->files->isNotEmpty())
                                    <h6 class="fw-bold text-dark mt-3">Uploaded Files</h6>
                                    <ul class="list-unstyled mt-2">
                                        @foreach($submission->files as $path)
                                            @php $cleanPath = str_replace('storage/', '', $path); @endphp
                                            <li class="mb-2">
                                                @if(Storage::disk('public')->exists($cleanPath))
                                                    <a href="{{ Storage::url($path) }}" target="_blank"
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-eye me-1"></i> {{ basename($path) }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ basename($path) }} (missing)</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <!-- Cancel Submission -->
                                <form action="{{ route('student.assignment.cancel', $submission->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to cancel your submission?')">
                                        <i class="bi bi-x-circle me-1"></i> Cancel Submission
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <!-- OVERDUE NOTICE -->
                    <div class="alert alert-danger rounded shadow-sm mt-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        The submission period has ended. You can no longer submit or modify your assignment.
                    </div>
                @endif

            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-4">
            <a href="{{ route('student.topic.show', $course->id) }}" class="btn btn-outline-secondary px-4 py-2">
                <i class="bi bi-arrow-left me-2"></i>Back to Topic
            </a>
        </div>
    </div>
</div>
