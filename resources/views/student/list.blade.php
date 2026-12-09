<x-layouts.app title="Students">

    <h1>Students</h1>

    <div class="form-group">
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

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
        </tbody>
    </table>

    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>

    </div>

    <script>

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;


        // Step 3.8: Load students using Fetch
        async function loadStudents(page = 1) {

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            // Step 3.13: Abort the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            try {

                // Send Fetch request with AbortController signal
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

                // Ignore requests that were intentionally cancelled
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error loading students:', error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students. Please try again.</td>
                    </tr>
                `;
            }
        }


        // Render student records
        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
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


        // Step 3.9: Initialise page and register event listeners
        document.addEventListener('DOMContentLoaded', function () {

            // Load the first page
            loadStudents(1);


            // Step 3.10: Next button
            document.querySelector('#student-next').addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }

            });


            // Step 3.11: Previous button
            document.querySelector('#student-previous').addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }

            });


            // Step 3.12: Debounced search
            document.querySelector('#student-search').addEventListener('input', function () {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(function () {

                    loadStudents(1);

                }, 300);

            });

        });

    </script>

</x-layouts.app>
