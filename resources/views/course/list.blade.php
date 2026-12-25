@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-500">Browse, search, and manage courses in the training catalog.</p>
            </div>
            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Create Course
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">
                    Search Courses
                </label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course title or code..."
                    autocomplete="off"
                    class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">ID</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Code</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Title</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Credits</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Description</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-200 text-sm text-gray-700">
                        @forelse ($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $course->id }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-900">{{ $course->code }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-900">{{ $course->title }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->credits }}</td>
                                <td class="px-4 py-3">{{ $course->description }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @can('manage-course', $course)
                                        <div class="flex items-center gap-2">
                                            <a
                                                href="{{ route('courses.show', $course) }}"
                                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                            >
                                                View
                                            </a>
                                            <a
                                                href="{{ route('courses.edit', $course) }}"
                                                class="inline-flex items-center rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                            >
                                                Edit
                                            </a>
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 cursor-pointer"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

        let searchTimeout = null;
        let activeSearchController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const actionsHtml = course.can_manage
                ? `
                    <div class="flex items-center gap-2">
                        <a
                            href="/courses/${course.id}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                        >
                            View
                        </a>
                        <a
                            href="/courses/${course.id}/edit"
                            class="inline-flex items-center rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700"
                        >
                            Edit
                        </a>
                        <form action="/courses/${course.id}" method="POST" class="inline">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 cursor-pointer"
                            >
                                Delete
                            </button>
                        </form>
                    </div>
                `
                : '';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-900">${escapeHtml(course.code)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-900">${escapeHtml(course.title)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.credits)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.description)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${actionsHtml}</td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (activeSearchController) {
                activeSearchController.abort();
            }

            activeSearchController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: activeSearchController.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-sm text-red-600">Failed to load courses.</td></tr>';
            }
        }

        if (searchInput && courseResults) {
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const value = this.value;
                searchTimeout = setTimeout(() => {
                    searchCourses(value);
                }, 300);
            });
        }
    </script>
@endsection