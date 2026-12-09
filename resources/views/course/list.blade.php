<x-layouts.app title="Courses">

    <h1>Courses</h1>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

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

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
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

        // Get the search input and course table.
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // AbortController variable.
        let searchController = null;

        // Store the debounce timer.
        let debounceTimer;

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Abort the previous request if one exists.
            if (searchController) {
                searchController.abort();
            }

            // Create a new AbortController.
            searchController = new AbortController();

            // Build URLSearchParams with the search term.
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send a Fetch request to the course search route.
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        signal: searchController.signal
                    }
                );

                // Check whether the response was successful.
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert the response into JSON.
                const courses = await response.json();

                // Clear the existing table rows.
                courseResults.innerHTML = '';

                // Display message if no courses are found.
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                // Build a table row for each course.
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore errors caused by an aborted request.
                if (error.name === 'AbortError') {
                    console.log('Previous search request was cancelled.');
                } else {

                    // Display other errors.
                    console.error('Course search error:', error);

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">
                                Unable to load courses. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }
        }

        // Build an HTML table row for a course.
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            // Escape text before inserting it into HTML.
            const escapeHTML = (value) => {
                return String(value ?? '').replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]);
            };

            return `
                <tr>
                    <td>${escapeHTML(course.id)}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${encodeURIComponent(course.id)}">
                            View
                        </a>

                        <a href="/courses/${encodeURIComponent(course.id)}/edit">
                            Edit
                        </a>

                        <form
                            action="/courses/${encodeURIComponent(course.id)}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input
                                type="hidden"
                                name="_token"
                                value="${escapeHTML(csrfToken)}"
                                autocomplete="off"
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
        }

        // Listen for typing in the search box.
        searchInput.addEventListener('input', function () {

            // Clear the previous timer.
            clearTimeout(debounceTimer);

            // Start a new timer.
            debounceTimer = setTimeout(() => {

                // Search after the user stops typing.
                searchCourses(this.value);

            }, 500);

        });

    </script>

</x-layouts.app>
