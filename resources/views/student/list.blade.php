@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <a href="{{ route('students.create') }}">Create Student</a>
    <br><br>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>
    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            <!-- Rows loaded via Fetch API from /students/data -->
        </tbody>
    </table>

    <div id="student-pagination" style="margin-top: 1rem;">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return students.map(student => {
                const showUrl = `/students/${student.id}`;
                const editUrl = `/students/${student.id}/edit`;
                return `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone ?? '')}</td>
                        <td>
                            <a href="${showUrl}">View</a>
                            <a href="${editUrl}">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Delete</button>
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
                const response = await fetch('/students/data?' + params.toString(), {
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
                tbody.innerHTML = '<tr><td colspan="5" style="color:red">Something went wrong. Please try again.</td></tr>';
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