@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}">Create Course</a>

    <div style="margin: 12px 0;">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course title or code..."
            autocomplete="off"
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Title</th>
                <th>Credits</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->credits }}</td>
                    <td>{{ $course->description }}</td>
                    <td>
                        @can('manage-course', $course)
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display: inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" style="display: inline">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                `
                : '';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.code)}</td>
                    <td>${escapeHtml(course.title)}</td>
                    <td>${escapeHtml(course.credits)}</td>
                    <td>${escapeHtml(course.description)}</td>
                    <td>${actionsHtml}</td>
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
                    courseResults.innerHTML = '<tr><td colspan="6">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="6">Failed to load courses.</td></tr>';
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