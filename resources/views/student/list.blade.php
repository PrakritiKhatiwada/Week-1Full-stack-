@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <p class="text-sm text-gray-500">Manage student records and search by name, email, or phone.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Create Student</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <label for="student-search" class="block mb-1 text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..." class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    <!-- Rows loaded via Fetch API from /students/data -->
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3 px-4 pb-4">
            <button type="button" id="student-previous" disabled class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">Next</button>
        </div>
    </div>

    <script>
        const baseUrl = "{{ url('/') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            const students = data.students || [];
            if (students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            }

            return students.map(student => {
                const showUrl = `${baseUrl}/students/${student.id}`;
                const editUrl = `${baseUrl}/students/${student.id}/edit`;
                return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.phone ?? '')}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="${showUrl}" class="text-blue-600 hover:underline mr-3">View</a>
                            <a href="${editUrl}" class="text-blue-600 hover:underline mr-3">Edit</a>
                            <form action="${baseUrl}/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(current, last) {
            currentStudentPage = current;
            lastStudentPage = last;
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');
            const pageLabel = document.getElementById('student-page');

            previousButton.disabled = current === 1;
            nextButton.disabled = current >= last;
            pageLabel.textContent = `Page ${current}`;
        }

        async function loadStudents(page = 1) {
            const searchInput = document.getElementById('student-search');
            const tbody = document.getElementById('student-table-body');
            const search = searchInput.value.trim();

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ search: search, page: String(page) });

            try {
                const response = await fetch(baseUrl + '/students/data?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const data = await response.json();
                tbody.innerHTML = renderStudents(data);
                updateStudentPagination(Number(data.current_page) || 1, Number(data.last_page) || 1);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
                console.error(error);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('student-search');
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');

            loadStudents(1);

            searchInput.addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });

            previousButton.addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });
        });
    </script>
@endsection
