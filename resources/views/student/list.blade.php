
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and search registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition">
            + Create Student
        </a>
    </div>

    <div class="mb-5">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input type="search" id="student-search"
               placeholder="Search by name, email or phone..."
               class="w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[650px] text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-5 py-4">ID</th>
                    <th class="px-5 py-4">Name</th>
                    <th class="px-5 py-4">Email</th>
                    <th class="px-5 py-4">Phone</th>
                    <th class="px-5 py-4">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="student-pagination"
         class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white p-4">

        <button type="button" id="student-previous"
                class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
                disabled>
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-600">
            Page 1
        </span>

        <button type="button" id="student-next"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                disabled>
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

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

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Student loading error:', error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500">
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
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-4">${id}</td>
                        <td class="px-5 py-4 font-medium">${name}</td>
                        <td class="px-5 py-4">${email}</td>
                        <td class="px-5 py-4">${phone}</td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <a href="/students/${id}" class="mr-2 font-medium text-blue-600 hover:underline">View</a>
                            <a href="/students/${id}/edit" class="mr-2 font-medium text-indigo-600 hover:underline">Edit</a>

                            <form action="/students/${id}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function() {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function() {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function() {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function() {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>
