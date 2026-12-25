@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">Browse, search, and manage enrolled student records.</p>
            </div>
            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Create Student
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">
                    Search Students
                </label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    autocomplete="off"
                    class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">ID</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Name</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Email</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Phone</th>
                            <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-200 text-sm text-gray-700">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div
                id="student-pagination"
                class="px-4 py-3 border-t border-gray-200 bg-gray-50 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
            >
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="student-previous"
                        disabled
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Previous
                    </button>
                    <button
                        type="button"
                        id="student-next"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (!data.students || data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            data.students.forEach((student) => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-900 font-medium">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a
                                    href="/students/${student.id}"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    View
                                </a>
                                <a
                                    href="/students/${student.id}/edit"
                                    class="inline-flex items-center rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                >
                                    Edit
                                </a>
                                <form action="/students/${student.id}" method="POST" class="inline">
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
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage}`; }  async function loadStudents(page = 1) { if (studentController) { studentController.abort(); }  studentController = new AbortController();  const search = studentSearchInput ? studentSearchInput.value.trim() : ''; const params = new URLSearchParams({ page: String(page), search, });  try { const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Failed to load students: ${response.status}`);
                }

                const data = await response.json();
                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page ?? 1;
                lastStudentPage = data.last_page ?? 1;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error(error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Error loading students. Please try again.</td>
                    </tr>
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection