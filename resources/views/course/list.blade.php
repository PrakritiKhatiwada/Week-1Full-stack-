@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <p class="text-sm text-gray-500">Manage course records and search the catalog.</p>
        </div>
        <a href="{{ url('/courses/create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-auto">Create Course</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <label for="course-search" class="block mb-1 text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3">{{ $course->fee }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ url('/courses/'.$course->id.'') }}" class="text-blue-600 hover:underline mr-3">View</a>
                                <a href="{{ url('/courses/'.$course->id.'/edit') }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                                <form action="{{ url('/courses/'.$course->id.'') }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const baseUrl = "{{ url('/') }}";
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let searchTimeout;
        let courseAbortController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="${baseUrl}/courses/${course.id}" class="text-blue-600 hover:underline mr-3">View</a>
                        <a href="${baseUrl}/courses/${course.id}/edit" class="text-blue-600 hover:underline mr-3">Edit</a>
                        <form action="${baseUrl}/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white cursor-pointer hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            // Abort the previous request
            if (courseAbortController) {
                courseAbortController.abort();
            }
            courseAbortController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(baseUrl + '/courses/search?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                    signal: courseAbortController.signal
                });

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose
                }
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
                console.error(error);
            }
        }

        // Debounced search
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>
@endsection
