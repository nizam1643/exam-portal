<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Subjects for {{ $class->code }} - {{ $class->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Assign New Subject</h3>
            <form method="POST" action="{{ route('classes.assign-subject', $class->id) }}" class="space-y-4">
                @csrf
                <div class="flex space-x-4 items-center">
                    <select name="subject_id" class="w-2/3 border-gray-300 rounded-lg shadow-sm px-3 py-2
                                   focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                        <option value="">-- Select Subject --</option>
                        @foreach ($allSubjects as $subject)
                            <option value="{{ $subject->id }}">
                                {{ $subject->code }} - {{ $subject->name }}
                                ({{ $subject->lecturer->name ?? 'No Lecturer' }})
                            </option>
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
                @error('subject_id')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
        </div>

        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Assigned Subjects</h3>
            <ul class="divide-y divide-gray-200">
                @forelse($class->subjects as $subject)
                    <li class="py-4 flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-900">{{ $subject->code }} - {{ $subject->name }}</p>
                            <p class="text-sm text-gray-600">{{ $subject->description }}</p>
                            <p class="text-sm text-gray-700 mt-1">
                                Lecturer: <span class="font-medium">{{ $subject->lecturer->name ?? 'N/A' }}</span>
                            </p>
                        </div>
                        <form method="POST" action="{{ route('classes.unassign-subject', [$class->id, $subject->id]) }}" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg shadow-sm text-sm font-medium
                                           bg-red-600 text-white hover:bg-red-700 transition delete-btn">
                                Remove
                            </button>
                        </form>
                    </li>
                @empty
                    <p class="text-gray-600 italic">No subjects assigned yet.</p>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
