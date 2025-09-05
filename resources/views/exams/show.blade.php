<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Exam Detail: {{ $exam->code }} - {{ $exam->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- Exam Info -->
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Exam Information</h3>
            <ul class="space-y-2 text-gray-700">
                <li><span class="font-medium">Description:</span> {{ $exam->description }}</li>
                <li><span class="font-medium">Time Limit:</span> {{ $exam->time_limit }} minutes</li>
                <li><span class="font-medium">Start:</span> {{ $exam->start_at->format('Y-m-d H:i') }}</li>
                <li><span class="font-medium">End:</span> {{ $exam->end_at->format('Y-m-d H:i') }}</li>
                <li>
                    <span class="font-medium">Mode:</span>
                    <span class="{{ $exam->is_synchronous ? 'text-green-600 font-semibold' : 'text-gray-500' }}">
                        {{ $exam->is_synchronous ? 'Synchronous' : 'Asynchronous' }}
                    </span>
                </li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="flex justify-between items-center">
            <!-- Back -->
            <a href="{{ route('exams.index', $subject->id) }}"
               class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                      bg-red-600 text-white hover:bg-red-700 transition">
                ← Back
            </a>

            <!-- Dropdown Actions -->
            <div class="relative">
                <details class="inline-block">
                    <summary class="cursor-pointer px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Actions
                    </summary>
                    <div class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow z-10">
                        <a href="{{ route('exams.edit', [$subject->id, $exam->id]) }}"
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            Edit
                        </a>
                        <a href="{{ route('exam-questions.index', $exam->id) }}"
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            View Questions
                        </a>
                        <form method="POST" action="{{ route('exams.destroy', [$subject->id, $exam->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 delete-btn">
                                Delete
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </div>
</x-app-layout>
