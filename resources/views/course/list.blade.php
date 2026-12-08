<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse ($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}" class="btn">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}" class="btn">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        // Escape values before inserting them into HTML.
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

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Abort previous request.
            if (courseController) {
                courseController.abort();
            }

            // Create new controller.
            courseController = new AbortController();

            // Build URL parameters.
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {

                // Fetch matching courses.
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status.
                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                // Convert response to JSON.
                const courses = await response.json();

                // Display no-results message.
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                // Build table rows.
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Ignore aborted requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Debouncing.
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            const search = this.value;

            searchTimeout = setTimeout(function() {
                searchCourses(search);
            }, 300);

        });

        // Build each course table row.
        function buildTableRow(course) {

            const id = Number(course.id);
            const safeName = escapeCourseHTML(course.name);
            const safeDuration = escapeCourseHTML(course.duration);
            const safeDifficulty = escapeCourseHTML(course.difficulty);
            const safeFee = Number(course.fee).toFixed(2);
            const active = course.is_active ? 'Yes' : 'No';

            const csrfToken = @json(csrf_token());

            return `
                <tr>
                    <td>${id}</td>
                    <td>${safeName}</td>
                    <td>${safeDuration} weeks</td>
                    <td>${safeFee}</td>
                    <td>${safeDifficulty}</td>
                    <td>${active}</td>

                    <td>
                        <a href="/courses/${id}" class="btn">View</a>

                        <a href="/courses/${id}/edit" class="btn">Edit</a>

                        <form
                            action="/courses/${id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
