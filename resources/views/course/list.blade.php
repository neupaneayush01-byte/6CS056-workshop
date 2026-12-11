
<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and search available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
            + Create Course
        </a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input type="search" id="course-search"
               placeholder="Search by course name..."
               class="w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[750px] text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-4">ID</th>
                    <th class="px-5 py-4">Name</th>
                    <th class="px-5 py-4">Duration</th>
                    <th class="px-5 py-4">Fee</th>
                    <th class="px-5 py-4">Difficulty</th>
                    <th class="px-5 py-4">Active</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-4">{{ $course->id }}</td>
                        <td class="px-5 py-4 font-medium">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-5 py-4">{{ $course->difficulty }}</td>
                        <td class="px-5 py-4">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <a href="{{ route('courses.show', $course) }}"
                               class="mr-2 font-medium text-blue-600 hover:underline">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="mr-2 font-medium text-indigo-600 hover:underline">Edit</a>

                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        function escapeCourseHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });
            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(course => buildTableRow(course)).join('');

            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            const search = this.value;

            searchTimeout = setTimeout(function() {
                searchCourses(search);
            }, 300);
        });

        function buildTableRow(course) {
            const id = Number(course.id);
            const safeName = escapeCourseHTML(course.name);
            const safeDuration = escapeCourseHTML(course.duration);
            const safeDifficulty = escapeCourseHTML(course.difficulty);
            const safeFee = Number(course.fee).toFixed(2);
            const active = course.is_active ? 'Yes' : 'No';
            const csrfToken = @json(csrf_token());

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-5 py-4">${id}</td>
                    <td class="px-5 py-4 font-medium">${safeName}</td>
                    <td class="whitespace-nowrap px-5 py-4">${safeDuration} weeks</td>
                    <td class="whitespace-nowrap px-5 py-4">${safeFee}</td>
                    <td class="px-5 py-4">${safeDifficulty}</td>
                    <td class="px-5 py-4">${active}</td>
                    <td class="whitespace-nowrap px-5 py-4">
                        <a href="/courses/${id}" class="mr-2 font-medium text-blue-600 hover:underline">View</a>
                        <a href="/courses/${id}/edit" class="mr-2 font-medium text-indigo-600 hover:underline">Edit</a>

                        <form action="/courses/${id}" method="POST" class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
