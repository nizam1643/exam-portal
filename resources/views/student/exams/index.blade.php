<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Exams
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @forelse($classes as $class)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-bold text-lg text-gray-700 mb-2">
                    {{ $class->code }} - {{ $class->name }}
                </h3>
                <p class="text-sm text-gray-500 mb-4">{{ $class->description }}</p>

                @forelse($class->subjects as $subject)
                    <div class="mb-6">
                        <h4 class="font-semibold text-md text-gray-800 mb-2">
                            {{ $subject->code }} - {{ $subject->name }}
                        </h4>

                        @forelse($subject->exams as $exam)
                            <div class="border rounded-lg p-4 mb-3 flex justify-between items-center">
                                <div>
                                    <h5 class="font-semibold">{{ $exam->name }}</h5>
                                    <p class="text-sm text-gray-600">{{ $exam->description }}</p>
                                    <p class="text-xs text-gray-500">
                                        Duration: {{ $exam->time_limit }} minutes |
                                        Questions: {{ $exam->questions()->count() }}
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-800 text-white">
                                        Available
                                    </span>
                                    <a href="{{ route('student.exams.take', $exam->id) }}" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-700">
                                        Start Exam
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No exams available for this subject.</p>
                        @endforelse
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No subjects assigned to this class.</p>
                @endforelse
            </div>
        @empty
            <p class="text-gray-600">No classes assigned to you yet.</p>
        @endforelse
    </div>
</x-app-layout>
