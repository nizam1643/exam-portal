<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Students for {{ $class->code }} - {{ $class->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Assign New Student</h3>
            <form method="POST" action="{{ route('classes.assign-student', $class->id) }}" class="space-y-4">
                @csrf
                <div class="flex space-x-4 items-center">
                    <select name="student_id" class="w-2/3 border-gray-300 rounded-lg shadow-sm px-3 py-2
                       focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                        <option value="">-- Select Student --</option>
                        @foreach ($allStudents as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                       bg-blue-600 text-white hover:bg-blue-700 transition">
                        Assign
                    </button>
                    <a href="{{ route('classes.index') }}" class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                       bg-red-600 text-white hover:bg-red-700 transition">
                        Back
                    </a>
                </div>
                @error('student_id')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
        </div>

        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Enrolled Students</h3>
            <ul class="divide-y divide-gray-200">
                @forelse($class->students as $student)
                    <li class="py-4 flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-900">{{ $student->name }}</p>
                            <p class="text-sm text-gray-600">{{ $student->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('classes.unassign-student', [$class->id, $student->id]) }}" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg shadow-sm text-sm font-medium
                                           bg-red-600 text-white hover:bg-red-700 transition delete-btn">
                                Remove
                            </button>
                        </form>
                    </li>
                @empty
                    <p class="text-gray-600 italic">No students enrolled yet.</p>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
