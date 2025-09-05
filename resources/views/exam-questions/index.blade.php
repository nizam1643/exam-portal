<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Questions for Exam: {{ $exam->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-end mb-6">
            <button id="btn-add" class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Add Question
            </button>
        </div>

        <div id="question-list" class="space-y-4"></div>
    </div>

    <div id="questionModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 items-center justify-center">
        <div class="bg-white w-full max-w-2xl rounded-lg shadow-lg p-6 relative">
            <form id="question-form" class="space-y-4">
                @csrf
                <input type="hidden" id="question-id">

                <h3 class="text-lg font-bold mb-4" id="modal-title">Add Question</h3>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Question Type</label>
                    <select name="type" id="question-type" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                   focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <option value="mcq_single">MCQ Single</option>
                        <option value="mcq_multi">MCQ Multi</option>
                        <option value="open">Open</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Question</label>
                    <textarea name="text" id="question-text" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                     focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required></textarea>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Points</label>
                    <input type="number" name="marks" id="question-marks" value="1" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                </div>

                <div id="options-container"></div>

                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button type="button" id="btn-cancel" class="px-5 py-2 bg-gray-500 text-white rounded-lg shadow hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        Save Question
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            let examId = "{{ $exam->id }}";

            function openModal(title = "Add Question") {
                $('#modal-title').text(title);
                $('#questionModal').removeClass('hidden').addClass('flex');
            }

            function closeModal() {
                $('#questionModal').addClass('hidden').removeClass('flex');
            }

            function loadQuestions() {
                $.get(`/exams/${examId}/questions/list`, function(data) {
                    let html = '';
                    data.forEach((q, i) => {
                        html += `
                        <div class="p-5 bg-white shadow rounded-lg hover:shadow-lg transition">
                            <h4 class="font-semibold text-gray-900">Q${i+1}: ${q.text} (${q.marks} pts)</h4>
                            <p class="text-sm text-gray-500">Type: ${q.type}</p>
                            ${q.options ? `<ul class="list-disc ml-6 mt-2">${q.options.map((o, idx) => `
                                <li class="${
                                    Array.isArray(q.correct_answer) && q.correct_answer.map(String).includes(String(idx))
                                        ? 'text-green-600 font-semibold'
                                        : ''
                                }">${o}</li>`).join('')}</ul>` : ''}
                            <div class="mt-3 flex space-x-2">
                                <button type="button" onclick="editQuestion('${q.id}')"
                                        class="px-3 py-1 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                                    Edit
                                </button>
                                <button type="button" onclick="deleteQuestion('${q.id}')"
                                        class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition delete-btn">
                                    Delete
                                </button>
                            </div>
                        </div>
                    `;
                    });
                    $('#question-list').html(html);
                });
            }

            $('#btn-add').on('click', function() {
                $('#question-id').val('');
                $('#question-form')[0].reset();
                $('#options-container').empty();
                openModal("Add Question");
                $('#question-type').val('mcq_single').trigger('change');
            });

            $('#btn-cancel').on('click', function() {
                closeModal();
            });

            $('#question-type').on('change', function() {
                let type = $(this).val();
                let container = $('#options-container');
                container.empty();

                if (type === 'mcq_single' || type === 'mcq_multi' || type === 'open') {
                    container.append(`
                        <div class="mb-4">
                            <label class="block font-medium text-gray-700 mb-1">
                                ${type === 'open' ? 'Suggestion Answers' : 'Answer Options'}
                            </label>
                            <div id="answers"></div>
                            <button type="button" id="add-option"
                                    class="mt-2 px-3 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                                + Add ${type === 'open' ? 'Suggestion' : 'Option'}
                            </button>
                        </div>
                    `);

                    $('#add-option').on('click', function() {
                        let index = $('#answers .option-item').length;
                        let inputCorrect;

                        if (type === 'mcq_single') {
                            inputCorrect = `<input type="radio" name="correct_answer[]" value="${index}" class="mr-2">`;
                        } else if (type === 'mcq_multi') {
                            inputCorrect = `<input type="checkbox" name="correct_answer[]" value="${index}" class="mr-2">`;
                        } else {
                            inputCorrect = `<input type="checkbox" name="correct_answer[]" value="${index}" class="mr-2" checked>`;
                        }

                        $('#answers').append(`
                            <div class="flex items-center space-x-2 mb-2 option-item">
                                ${inputCorrect}
                                <input type="text" name="options[]" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                       focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                       placeholder="${type === 'open' ? 'Suggestion' : 'Option'} ${index+1}">
                            </div>
                        `);
                    });
                }
            });

            $('#question-form').on('submit', function(e) {
                e.preventDefault();
                let id = $('#question-id').val();
                let method = id ? 'PUT' : 'POST';
                let url = id ? `/exams/${examId}/questions/${id}` : `/exams/${examId}/questions`;

                $.ajax({
                    url: url,
                    method: method,
                    data: $(this).serialize(),
                    success: function(res) {
                        closeModal();
                        loadQuestions();
                    },
                    error: function(xhr) {
                        console.error("Save error:", xhr.responseText);
                    }
                });
            });

            function editQuestion(id) {
                $.get(`/exams/${examId}/questions/list`, function(data) {
                    let q = data.find(item => item.id === id);
                    if (!q) return;

                    $('#question-id').val(q.id);
                    $('#question-type').val(q.type).trigger('change');
                    $('#question-text').val(q.text);
                    $('#question-marks').val(q.marks);

                    setTimeout(() => {
                        if (q.options && Array.isArray(q.options)) {
                            q.options.forEach((opt, idx) => {
                                $('#add-option').trigger('click');
                                $('#answers .option-item:last input[type="text"]').val(opt);

                                if (q.type === 'open') {
                                    $('#answers .option-item:last input[type="checkbox"]').prop('checked', true);
                                } else {
                                    if (Array.isArray(q.correct_answer) && q.correct_answer.map(String).includes(String(idx))) {
                                        $('#answers .option-item:last input[type="radio"], #answers .option-item:last input[type="checkbox"]').prop('checked', true);
                                    }
                                }
                            });
                        }
                    }, 200);

                    openModal("Edit Question");
                });
            }

            function deleteQuestion(id) {
                $.ajax({
                    url: `/exams/${examId}/questions/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        loadQuestions();
                    },
                    error: function(xhr) {
                        console.error("Delete error:", xhr.responseText);
                    }
                });
            }

            loadQuestions();
        </script>
    @endpush
</x-app-layout>
