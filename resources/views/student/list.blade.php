<x-layouts.app title="Students">

    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Students
            </h1>

            <p class="mt-2 text-sm text-gray-600">
                Manage and view all registered students.
            </p>
        </div>

        {{-- Search and Create Student --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div class="w-full sm:max-w-md">
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <a
                href="{{ route('students.create') }}"
                class="rounded-md bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700"
            >
                Create Student
            </a>

        </div>

        {{-- Student Listing Panel --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[600px] text-left text-sm text-gray-700">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">

                        <tr>
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Email</th>
                            <th class="px-6 py-4 font-semibold">Phone</th>
                            <th class="px-6 py-4 font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody
                        id="student-table-body"
                        class="divide-y divide-gray-200"
                    >
                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div
                id="student-pagination"
                class="flex flex-col gap-3 border-t border-gray-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between"
            >

                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Previous
                </button>

                <span
                    id="student-page"
                    class="text-center text-sm text-gray-600"
                >
                    Page 1
                </span>

                <button
                    type="button"
                    id="student-next"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Next
                </button>

            </div>

        </div>

    </div>

    {{-- Student Search and Pagination JavaScript --}}
    <script>

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        // Load students using Fetch
        async function loadStudents(page = 1) {

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {

                const response = await fetch(url, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error loading students:', error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student records
        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4 whitespace-nowrap">
                            ${student.id}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                            ${student.name}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            ${student.email}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            ${student.phone ?? ''}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                <a
                                    href="/students/${student.id}"
                                    class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700"
                                >
                                    View
                                </a>

                                <a
                                    href="/students/${student.id}/edit"
                                    class="rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700"
                                >
                                    Edit
                                </a>

                                <form
                                    action="/students/${student.id}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this student?')"
                                >

                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="{{ csrf_token() }}"
                                    >

                                    <input
                                        type="hidden"
                                        name="_method"
                                        value="DELETE"
                                    >

                                    <button
                                        type="submit"
                                        class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700"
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

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Initialise page and register event listeners
        document.addEventListener('DOMContentLoaded', function () {

            // Load first page
            loadStudents(1);

            // Next button
            document.querySelector('#student-next').addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }

            });

            // Previous button
            document.querySelector('#student-previous').addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }

            });

            // Debounced search
            document.querySelector('#student-search').addEventListener('input', function () {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);

            });

        });

    </script>

</x-layouts.app>
