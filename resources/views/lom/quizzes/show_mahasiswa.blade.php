<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container mt-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href=""></a></li>
                <li class="breadcrumb-item"><a href=""></a></li>
                <li class="breadcrumb-item"><a href="">{{ $subtopic->title }}</a></li>
                <li class="breadcrumb-item active" aria-current="quiz">{{ $quiz->name }}</li>
            </ol>
        </nav>

        {{-- Title --}}
        <h3 class="fw-bold text-primary mb-4">
            <i class="fas fa-file-alt text-info me-2"></i>{{ $quiz->name }}
        </h3>

        {{-- Description --}}
        @if($quiz->description)
            <div class="alert alert-light mb-4">
                <strong>Deskripsi:</strong> {!! $quiz->description !!}
            </div>
        @endif

        {{-- Info Badges --}}
        <div class="mb-4">
            @if($quiz->time_open)
                <span class="badge bg-success me-2"><strong>Opened:</strong> {{ $quiz->time_open->translatedFormat('l, d F Y, H:i') }}</span>
            @endif
            @if($quiz->time_close)
                <span class="badge bg-danger me-2"><strong>Due:</strong> {{ $quiz->time_close->translatedFormat('l, d F Y, H:i') }}</span>
            @endif
            @if($quiz->time_limit)
                <span class="badge bg-info me-2"><strong>Time Limit:</strong> {{ $quiz->time_limit }} menit</span>
            @endif
            @if($quiz->max_attempts)
                <span class="badge bg-info me-2"><strong>Max Attempts:</strong> {{ $quiz->max_attempts }}</span>
            @endif
            @if($quiz->grade_to_pass)
                <span class="badge bg-info"><strong>Grade to Pass:</strong> {{ $quiz->grade_to_pass }}</span>
            @endif
        </div>

        @php
            $hasSubmitted = $quiz->attempts()->where('user_id', auth()->id())->exists();
            $attemptCount = $quiz->attempts()->where('user_id', auth()->id())->count();
        @endphp

        {{-- Check attempts --}}
        @if ($hasSubmitted && $quiz->max_attempts && $attemptCount >= $quiz->max_attempts)
            <div class="alert alert-info mb-4">
                <strong>Info:</strong> Anda telah mencapai batas maksimum percobaan ({{ $quiz->max_attempts }}).
            </div>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        @else
            {{-- Reattempt Info --}}
            @if ($hasSubmitted && $quiz->max_attempts && $attemptCount < $quiz->max_attempts)
                <div class="mb-3">
                    <a href="{{ route('quiz.showMahasiswa', $quiz->id) }}" class="btn btn-warning">
                        <i class="fas fa-redo me-2"></i> Coba Lagi Kuis
                    </a>
                    <span class="text-muted ms-2">Percobaan tersisa: {{ $quiz->max_attempts - $attemptCount }}</span>
                </div>
            @endif

            {{-- Quiz Form --}}
            <form id="quizForm" action="{{ route('quiz.submit', $quiz->id) }}" method="POST">
                @csrf
                @foreach ($quiz->questions as $index => $question)
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <p>
                                <strong>Pertanyaan {{ $index + 1 }}:</strong> {!! $question->question_text !!}
                                <span class="badge bg-secondary float-end">{{ $question->poin }} poin</span>
                            </p>

                            @foreach(['A','B','C','D'] as $option)
                                <div class="form-check">
                                    <input type="radio"
                                           class="form-check-input"
                                           name="answers[{{ $question->id }}]"
                                           value="{{ $option }}"
                                           id="q{{ $question->id }}_{{ $option }}"
                                           required>
                                    <label class="form-check-label" for="q{{ $question->id }}_{{ $option }}">
                                        {{ $option }}. {{ $question->{'options_' . strtolower($option)} }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Jawaban
                    </button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </form>

            {{-- Optional AJAX submission --}}
            <script>
                document.getElementById('quizForm').addEventListener('submit', async function(e){
                    // Uncomment below to enable AJAX submit
                    /*
                    e.preventDefault();
                    const form = e.target;
                    const data = new FormData(form);
                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: data,
                            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
                        });
                        const result = await response.json();
                        if(result.redirect_url) window.location.href = result.redirect_url;
                    } catch(err){
                        console.error(err);
                        alert('Terjadi kesalahan saat mengirim kuis.');
                    }
                    */
                });
            </script>
        @endif
    </div>
</div>
