<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $exam->name }}
        </h2>
        <p class="text-sm text-gray-500">
            {{ $exam->description }} | Duration: {{ $exam->time_limit }} minutes
        </p>
        <p id="countdown" class="text-red-600 font-bold text-lg"></p>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <form id="exam-form" method="POST" action="{{ route('student.exams.submit', $exam->id) }}">
            @csrf
            <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

            @foreach ($exam->questions as $i => $q)
                <div class="bg-white rounded shadow p-4 mb-4">
                    <h3 class="font-semibold">Q{{ $i + 1 }}: {{ $q->text }} ({{ $q->marks }} pts)</h3>

                    @if ($q->type->value === 'mcq_single')
                        @foreach ($q->options as $idx => $opt)
                            <div>
                                <input type="radio" name="question_{{ $q->id }}[]" value="{{ $idx }}" {{ optional($attempt->answers->where('question_id', $q->id)->first())->answer && in_array((string) $idx, optional($attempt->answers->where('question_id', $q->id)->first())->answer) ? 'checked' : '' }}>
                                <label>{{ $opt }}</label>
                            </div>
                        @endforeach
                    @elseif($q->type->value === 'mcq_multi')
                        @foreach ($q->options as $idx => $opt)
                            <div>
                                <input type="checkbox" name="question_{{ $q->id }}[]" value="{{ $idx }}" {{ optional($attempt->answers->where('question_id', $q->id)->first())->answer && in_array((string) $idx, optional($attempt->answers->where('question_id', $q->id)->first())->answer) ? 'checked' : '' }}>
                                <label>{{ $opt }}</label>
                            </div>
                        @endforeach
                    @elseif($q->type->value === 'open')
                        <textarea name="question_{{ $q->id }}[]" class="w-full border rounded p-2">{{ optional($attempt->answers->where('question_id', $q->id)->first())->answer[0] ?? '' }}</textarea>
                    @endif
                </div>
            @endforeach

            <div class="mt-6">
                <button id="submit-btn" type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Submit Exam
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            let remaining = @json($remaining);
            let countdownEl = document.getElementById('countdown');
            let form = document.getElementById('exam-form');
            let submitBtn = document.getElementById('submit-btn');

            function updateCountdown() {
                if (remaining <= 0) {
                    countdownEl.textContent = "Time's up!";
                    submitBtn.disabled = true;

                    // auto submit jika masa habis
                    if (!form.dataset.submitted) {
                        form.dataset.submitted = true;
                        form.submit();
                    }
                    return;
                }

                let minutes = Math.floor(remaining / 60);
                let seconds = remaining % 60;
                countdownEl.textContent = `Time Left: ${minutes}m ${seconds}s`;

                remaining--;
                setTimeout(updateCountdown, 1000);
            }

            updateCountdown();

            // Auto-save setiap 3s
            setInterval(function() {
                let formData = $(form).serialize();
                $.post("{{ route('student.exams.autosave', $exam->id) }}", formData)
                    .done(function(res) {
                        console.log("Autosaved", res);
                    })
                    .fail(function(err) {
                        console.error("Autosave failed", err);
                    });
            }, 3000);
        </script>
    @endpush
</x-app-layout>
