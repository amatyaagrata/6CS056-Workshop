<x-layouts.app title="Courses">
    <div class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
                <p class="text-sm text-gray-500">Manage available training courses.</p>
            </div>
            <a href="{{ route('courses.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 whitespace-nowrap">
                Create Course
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $course->duration }} hrs</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $course->fee }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('courses.show', $course) }}"
                                           class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                            View
                                        </a>
                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">
                                            Edit
                                        </a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>