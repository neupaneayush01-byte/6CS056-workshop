<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">

            {{-- Students will be loaded using Fetch API --}}

        </tbody>
    </table>

    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            class="btn btn-secondary"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="btn"
            disabled
        >
            Next
        </button>

    </div>

    <script>

        // Pagination state.
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // AbortController.
        let studentController = null;

        // Debounce timeout.
        let studentSearchTimeout;


        // Escape HTML values.
        function escapeStudentHTML(value) {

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


        // Load students using Fetch API.
        async function loadStudents(page = 1) {

            const search = document.querySelector(
                '#student-search'
            ).value;

            // Abort previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create new controller.
            studentController = new AbortController();

            // Build URL parameters.
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {

                // Send Fetch request.
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status.
                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                // Convert response to JSON.
                const data = await response.json();

                // Render student table.
                document.querySelector(
                    '#student-table-body'
                ).innerHTML = renderStudents(data);

                // Update pagination state.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls.
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                document.querySelector(
                    '#student-table-body'
                ).innerHTML = `
                    <tr>
                        <td colspan="5">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        // Render students.
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            const csrfToken = @json(csrf_token());

            data.students.forEach(student => {

                const id = Number(student.id);

                const name = escapeStudentHTML(student.name);
                const email = escapeStudentHTML(student.email);
                const phone = escapeStudentHTML(student.phone);

                studentTableRows += `

                    <tr>

                        <td>${id}</td>

                        <td>${name}</td>

                        <td>${email}</td>

                        <td>${phone}</td>

                        <td>

                            <a
                                href="/students/${id}"
                                class="btn"
                            >
                                View
                            </a>

                            <a
                                href="/students/${id}/edit"
                                class="btn"
                            >
                                Edit
                            </a>

                            <form
                                action="/students/${id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit" class="btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                `;

            });

            return studentTableRows;
        }


        // Update pagination controls.
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );

            const nextButton = document.querySelector(
                '#student-next'
            );

            const pageLabel = document.querySelector(
                '#student-page'
            );

            // Disable Previous on first page.
            previousButton.disabled =
                currentStudentPage === 1;

            // Disable Next on last page.
            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

            // Display page number.
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }


        // Initial page load.
        document.addEventListener('DOMContentLoaded', function() {

            loadStudents(1);

        });


        // Next button.
        document.querySelector('#student-next')
            .addEventListener('click', function() {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            });


        // Previous button.
        document.querySelector('#student-previous')
            .addEventListener('click', function() {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            });


        // Debounced student search.
        document.querySelector('#student-search')
            .addEventListener('input', function() {

                // Cancel previous timeout.
                clearTimeout(studentSearchTimeout);

                // Start new timeout.
                studentSearchTimeout = setTimeout(function() {

                    // Search always starts from page 1.
                    loadStudents(1);

                }, 300);

            });

    </script>

</x-layouts.app>
