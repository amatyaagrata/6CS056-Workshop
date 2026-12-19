<x-layouts.app title="Course Details">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold text-gray-900">{{ $course->name }}</h1>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Back
                </a>
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Edit
                </a>
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="text-base font-medium text-gray-900">{{ $course->duration }} hours</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="text-base font-medium text-gray-900">{{ $course->fee }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Status</dt>
                <dd class="text-base font-medium text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="text-base text-gray-900">{{ $course->description ?: 'No description provided.' }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>