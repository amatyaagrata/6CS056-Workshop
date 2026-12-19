<x-layouts.app title="Create Course">
    <div class="w-full max-w-2xl mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm space-y-4">
        <h1 class="text-xl font-semibold text-gray-900">Create Course</h1>

        <form method="POST" action="{{ route('courses.store') }}" class="space-y-4">
            @csrf
            <x-form-input name="name" label="Course Name" />
            <x-form-textarea name="description" label="Description" />
            <x-form-input name="duration" label="Duration (hours)" type="number" />
            <x-form-input name="fee" label="Fee" type="number" step="0.01" />

            <div class="space-y-1">
                <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
                <select id="difficulty" name="difficulty"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="Easy" @selected(old('difficulty') === 'Easy')>Easy</option>
                    <option value="Medium" @selected(old('difficulty') === 'Medium')>Medium</option>
                    <option value="Hard" @selected(old('difficulty') === 'Hard')>Hard</option>
                </select>
                @error('difficulty')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer">
                    Save Course
                </button>
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>