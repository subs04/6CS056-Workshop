<x-layouts.app title="Courses">

    <div class="space-y-6">

        {{-- Heading and Create Course Button --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <h1 class="text-2xl font-bold text-gray-800">
                Courses
            </h1>

            <a href="{{ route('courses.create') }}"
               class="rounded-md bg-blue-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">
                Create Course
            </a>

        </div>

        {{-- Search --}}
        <div>
            <input
                type="search"
                id="course-search"
                placeholder="Search courses..."
                class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        {{-- Course Table --}}
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

            <table class="w-full text-left text-sm text-gray-700">

                <thead class="bg-gray-100 text-xs uppercase text-gray-600">

                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                        <tr data-course-row class="hover:bg-gray-50">

                            <td class="px-4 py-4">
                                {{ $course->id }}
                            </td>

                            <td class="px-4 py-4 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->description }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->duration }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->fee }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            {{-- Actions --}}
                            <td class="whitespace-nowrap px-4 py-4">

                                <div class="flex items-center gap-2">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700">
                                        Edit
                                    </a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">

            <p id="course-page-info" class="text-sm text-gray-600">
                Showing courses
            </p>

            <div class="flex gap-2">

                <button
                    type="button"
                    id="course-previous"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                    disabled>
                    Previous
                </button>

                <button
                    type="button"
                    id="course-next"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
                    Next
                </button>

            </div>

        </div>

    </div>

    {{-- Search and Pagination JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('course-search');
            const tableBody = document.getElementById('course-results');
            const previousButton = document.getElementById('course-previous');
            const nextButton = document.getElementById('course-next');
            const pageInfo = document.getElementById('course-page-info');

            const rows = Array.from(
                tableBody.querySelectorAll('[data-course-row]')
            );

            const rowsPerPage = 5;

            let currentPage = 1;
            let filteredRows = [...rows];

            function displayCourses() {

                const totalPages = Math.max(
                    1,
                    Math.ceil(filteredRows.length / rowsPerPage)
                );

                if (currentPage > totalPages) {
                    currentPage = totalPages;
                }

                rows.forEach(row => {
                    row.style.display = 'none';
                });

                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;

                filteredRows.slice(start, end).forEach(row => {
                    row.style.display = '';
                });

                if (filteredRows.length === 0) {
                    pageInfo.textContent = 'No courses found.';
                } else {
                    pageInfo.textContent =
                        `Showing ${start + 1} to ${Math.min(end, filteredRows.length)} of ${filteredRows.length} courses`;
                }

                previousButton.disabled = currentPage === 1;
                nextButton.disabled = currentPage === totalPages;
            }

            // Live Search
            searchInput.addEventListener('input', function () {

                const searchText = this.value.toLowerCase().trim();

                filteredRows = rows.filter(row =>
                    row.textContent.toLowerCase().includes(searchText)
                );

                currentPage = 1;
                displayCourses();

            });

            // Previous Button
            previousButton.addEventListener('click', function () {

                if (currentPage > 1) {
                    currentPage--;
                    displayCourses();
                }

            });

            // Next Button
            nextButton.addEventListener('click', function () {

                const totalPages = Math.ceil(
                    filteredRows.length / rowsPerPage
                );

                if (currentPage < totalPages) {
                    currentPage++;
                    displayCourses();
                }

            });

            // Initial Display
            displayCourses();

        });
    </script>

</x-layouts.app>
