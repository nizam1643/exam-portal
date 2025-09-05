<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $class->code }} - {{ $class->name }}
        </h2>
    </x-slot>

    @push('styles')
        <style>
            .stat-card {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .stat-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            }

            .action-menu a,
            .action-menu button {
                @apply text-sm px-4 py-2 block text-left w-full transition;
            }

            .action-menu a:hover,
            .action-menu button:hover {
                @apply bg-gray-100;
            }
        </style>
    @endpush

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="p-6 bg-white shadow rounded-lg stat-card">
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-bold text-gray-800">Class Description</h3>
                <a href="{{ route('classes.index') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700">
                    ← Back
                </a>
            </div>
            <p class="text-gray-700">{{ $class->description ?? 'No description available.' }}</p>
        </div>

        <div class="p-6 bg-white shadow rounded-lg stat-card">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Subjects</h3>
                <a href="{{ route('subjects.create', $class->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                    + Add Subject
                </a>
            </div>

            <div class="space-y-4">
                @forelse($class->subjects as $subject)
                    <div class="p-5 border rounded-lg flex justify-between items-center hover:bg-gray-50 transition">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $subject->code }} - {{ $subject->name }}</h4>
                            <p class="text-sm text-gray-500">{{ $subject->description }}</p>
                            <p class="text-sm text-gray-700 mt-1">
                                Lecturer: <span class="font-medium">{{ $subject->lecturer->name ?? 'N/A' }}</span>
                            </p>
                        </div>

                        <div class="relative action-menu">
                            <details class="inline-block">
                                <summary class="cursor-pointer px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                    Actions
                                </summary>
                                <div class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow z-10">
                                    <a href="{{ route('subjects.edit', [$class->id, $subject->id]) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 edit-btn">Edit</a>
                                    <a href="{{ route('exams.index', ['subject' => $subject->id, 'class_id' => $class->id]) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Manage Exams</a>
                                    <a href="{{ route('classes.subjects', $class->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Manage Subjects</a>
                                    <form method="POST" action="{{ route('subjects.destroy', [$class->id, $subject->id]) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 delete-btn hover:bg-gray-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600 italic">No subjects assigned to this class yet.</p>
                @endforelse
            </div>
        </div>

        <div class="p-6 bg-white shadow rounded-lg stat-card">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Students</h3>
            <ul class="list-disc list-inside space-y-1">
                @forelse($class->students as $student)
                    <li class="text-gray-700">
                        {{ $student->name }} <span class="text-gray-500">({{ $student->email }})</span>
                    </li>
                @empty
                    <p class="text-gray-600 italic">No students enrolled yet.</p>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
