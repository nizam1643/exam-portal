<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Class & Subject Management') }}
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

            .action-menu button,
            .action-menu a {
                @apply text-sm px-3 py-2 rounded-md transition;
            }

            .action-menu a:hover,
            .action-menu button:hover {
                @apply opacity-80;
            }
        </style>
    @endpush

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="p-4 bg-white rounded-lg shadow stat-card">
                <p class="text-gray-600">Total Classes</p>
                <p class="text-2xl font-bold">{{ $totalClasses }}</p>
            </div>
            <div class="p-4 bg-white rounded-lg shadow stat-card">
                <p class="text-gray-600">Total Subjects</p>
                <p class="text-2xl font-bold">{{ $totalSubjects }}</p>
            </div>
            <div class="p-4 bg-white rounded-lg shadow stat-card">
                <p class="text-gray-600">Enrolled Students</p>
                <p class="text-2xl font-bold">{{ $totalStudents }}</p>
            </div>
            <div class="p-4 bg-white rounded-lg shadow stat-card">
                <p class="text-gray-600">Active Lecturers</p>
                <p class="text-2xl font-bold">{{ $totalLecturers }}</p>
            </div>
        </div>

        <div class="flex justify-end mb-4">
            <a href="{{ route('classes.create') }}" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                + Add Class
            </a>
        </div>

        <div class="space-y-4">
            @foreach ($classes as $class)
                <div class="p-5 bg-white shadow rounded-lg flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $class->code }} - {{ $class->name }}
                        </h3>
                        <p class="text-sm text-gray-500">{{ $class->description }}</p>
                        <p class="mt-2 text-sm text-gray-700">
                            {{ $class->students_count }} Students | {{ $class->subjects_count }} Subjects
                        </p>
                    </div>

                    <div class="relative action-menu">
                        <details class="inline-block">
                            <summary class="cursor-pointer px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                Actions
                            </summary>
                            <div class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow z-10">
                                <a href="{{ route('classes.show', $class->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">View</a>
                                <a href="{{ route('classes.edit', $class->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 edit-btn">Edit</a>
                                <a href="{{ route('classes.students', $class->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Manage Students</a>
                                <a href="{{ route('classes.subjects', $class->id) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Manage Subjects</a>
                                <form method="POST" action="{{ route('classes.destroy', $class->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 delete-btn hover:bg-gray-100">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
