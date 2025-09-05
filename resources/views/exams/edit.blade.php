<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Exam: {{ $exam->code }} - {{ $exam->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <form method="POST" action="{{ route('exams.update', [$subject->id, $exam->id]) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Exam Code</label>
                    <input type="text" name="code" value="{{ old('code', $exam->code) }}" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                    @error('code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Exam Name</label>
                    <input type="text" name="name" value="{{ old('name', $exam->name) }}" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                     focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('description', $exam->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Time Limit (minutes)</label>
                    <input type="number" name="time_limit" value="{{ old('time_limit', $exam->time_limit) }}" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                    @error('time_limit')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Start At</label>
                    <input type="datetime-local" name="start_at" value="{{ old('start_at', $exam->start_at->format('Y-m-d\TH:i')) }}" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                    @error('start_at')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">End At</label>
                    <input type="datetime-local" name="end_at" value="{{ old('end_at', $exam->end_at->format('Y-m-d\TH:i')) }}" class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" required>
                    @error('end_at')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_synchronous" value="1" id="is_synchronous" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" {{ old('is_synchronous', $exam->is_synchronous) ? 'checked' : '' }}>
                    <label for="is_synchronous" class="font-medium text-gray-700">Synchronous Exam?</label>
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <a href="{{ route('exams.index', $subject->id) }}" class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                              bg-red-600 text-white hover:bg-red-700 transition">
                        ← Back
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                                   bg-blue-600 text-white hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
