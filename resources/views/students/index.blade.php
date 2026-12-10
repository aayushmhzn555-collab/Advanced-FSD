
<x-layout>

    <h1>Students</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('students.create') }}">
        New Student
    </a>

    <br><br>

    <!-- Search students -->
    <input
        type="text"
        id="search"
        placeholder="Search students by name or email..."
    >

    <br><br>

    <!-- Student table -->
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <tr>
                <td colspan="4">Loading students...</td>
            </tr>
        </tbody>

    </table>

    <br>

    <!-- Pagination -->
    <button id="previous" type="button" disabled>
        Previous
    </button>

    <span id="page-info">Page 1</span>

    <button id="next" type="button" disabled>
        Next
    </button>

    <p id="error-message"></p>

    <script>
        const searchInput = document.getElementById('search');
        const studentResults = document.getElementById('student-results');
        const previousButton = document.getElementById('previous');
        const nextButton = document.getElementById('next');
        const pageInfo = document.getElementById('page-info');
        const errorMessage = document.getElementById('error-message');

        const dataUrl = @json(route('students.data'));
        const csrfToken = @json(csrf_token());

        let currentPage = 1;
        let lastPage = 1;
        let searchTimer;
        let controller;

        // Create a table cell safely
        function createCell(value) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            return cell;
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const search = searchInput.value;

            studentResults.innerHTML = '';
            errorMessage.textContent = '';

            try {
                const params = new URLSearchParams({
                    search: search,
                    page: page
                });

                const response = await fetch(`${dataUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                if (data.students.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');

                    cell.colSpan = 4;
                    cell.textContent = 'No students found.';

                    row.appendChild(cell);
                    studentResults.appendChild(row);
                }

                data.students.forEach(student => {

                    const row = document.createElement('tr');

                    row.appendChild(createCell(student.name));
                    row.appendChild(createCell(student.email));
                    row.appendChild(createCell(student.phone));

                    const actions = document.createElement('td');

                    // View link
                    const viewLink = document.createElement('a');
                    viewLink.href = `/students/${student.id}`;
                    viewLink.textContent = 'View';

                    // Edit link
                    const editLink = document.createElement('a');
                    editLink.href = `/students/${student.id}/edit`;
                    editLink.textContent = 'Edit';

                    // Delete form
                    const deleteForm = document.createElement('form');
                    deleteForm.method = 'POST';
                    deleteForm.action = `/students/${student.id}`;
                    deleteForm.style.display = 'inline';

                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';

                    const deleteButton = document.createElement('button');
                    deleteButton.type = 'submit';
                    deleteButton.textContent = 'Delete';

                    deleteForm.appendChild(csrfInput);
                    deleteForm.appendChild(methodInput);
                    deleteForm.appendChild(deleteButton);

                    actions.appendChild(viewLink);
                    actions.appendChild(document.createTextNode(' | '));
                    actions.appendChild(editLink);
                    actions.appendChild(document.createTextNode(' | '));
                    actions.appendChild(deleteForm);

                    row.appendChild(actions);

                    studentResults.appendChild(row);
                });

                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                errorMessage.textContent = 'Error loading students. Please try again.';

            }
        }

        // Search after the user stops typing
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                loadStudents(1);
            }, 300);

        });

        // Previous page
        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function () {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>

</x-layout>
