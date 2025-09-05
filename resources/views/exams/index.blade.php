<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Exams for {{ $subject->code }} - {{ $subject->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-end mb-6 space-x-3">
            <a href="{{ route('exams.create', $subject->id) }}" class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Add Exam
            </a>
        </div>

        <div class="space-y-4">
            @forelse($exams as $exam)
                <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition flex justify-between items-center">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">{{ $exam->code }} - {{ $exam->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $exam->description }}</p>
                        <p class="text-sm text-gray-700 mt-1">Time Limit: {{ $exam->time_limit }} minutes</p>
                        <p class="text-sm text-gray-700">
                            Start: {{ $exam->start_at->format('Y-m-d H:i') }} |
                            End: {{ $exam->end_at->format('Y-m-d H:i') }}
                        </p>
                        <p class="text-sm mt-1 {{ $exam->is_synchronous ? 'text-green-600' : 'text-gray-500' }}">
                            Mode: {{ $exam->is_synchronous ? 'Synchronous' : 'Asynchronous' }}
                        </p>
                    </div>

                    <!-- Actions dropdown -->
                    <div class="relative">
                        <details class="inline-block">
                            <summary class="cursor-pointer px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                Actions
                            </summary>
                            <div class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow z-10">
                                <a href="{{ route('exams.show', [$subject->id, $exam->id]) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    View
                                </a>
                                <a href="{{ route('exams.edit', [$subject->id, $exam->id]) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Edit
                                </a>
                                <a href="{{ route('exam-questions.index', $exam->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    View Questions
                                </a>
                                <form method="POST" action="{{ route('exams.destroy', [$subject->id, $exam->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            @empty
                <p class="text-gray-600 italic">No exams created for this subject yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
