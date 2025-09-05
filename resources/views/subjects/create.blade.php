<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Subject to Class: ') . $class->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <form method="POST" action="{{ route('subjects.store', $class->id) }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Subject Code</label>
                    <input type="text" name="code" value="{{ old('code') }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           required>
                    @error('code')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Subject Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           required>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                     focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Lecturer</label>
                    <select name="lecturer_id"
                            class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2
                                   focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            required>
                        <option value="">-- Select Lecturer --</option>
                        @foreach($lecturers as $lecturer)
                            <option value="{{ $lecturer->id }}" {{ old('lecturer_id') == $lecturer->id ? 'selected' : '' }}>
                                {{ $lecturer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('lecturer_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center pt-4 border-t">
                    <a href="{{ route('classes.show', $class->id) }}"
                       class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                              bg-red-600 text-white hover:bg-red-700 transition">
                        ← Back
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-5 py-2 rounded-lg shadow-sm text-sm font-medium
                                   bg-blue-600 text-white hover:bg-blue-700 transition">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
