
<x-layout>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            New Course
        </a>
    </div>

    <!-- Search courses -->
    <div class="mb-3">
        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search courses by title..."
        >
    </div>

    <!-- Course table -->
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Weeks</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->duration_weeks }}</td>

                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const courseSearch = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        const courseSearchUrl = @json(route('courses.search'));
        const csrfToken = @json(csrf_token());

        let courseSearchTimer;
        let courseController;

        async function searchCourses() {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const search = courseSearch.value.trim();

            courseResults.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center">Loading courses...</td>
                </tr>
            `;

            try {
                const params = new URLSearchParams({ search });

                const response = await fetch(`${courseSearchUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load courses.');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {

                    const row = document.createElement('tr');

                    const codeCell = document.createElement('td');
                    codeCell.textContent = course.code;

                    const titleCell = document.createElement('td');
                    titleCell.textContent = course.title;

                    const weeksCell = document.createElement('td');
                    weeksCell.textContent = course.duration_weeks;

                    const actionsCell = document.createElement('td');

                    const viewLink = document.createElement('a');
                    viewLink.href = `/courses/${course.id}`;
                    viewLink.textContent = 'View';
                    viewLink.className = 'btn btn-info btn-sm me-1';

                    const editLink = document.createElement('a');
                    editLink.href = `/courses/${course.id}/edit`;
                    editLink.textContent = 'Edit';
                    editLink.className = 'btn btn-warning btn-sm me-1';

                    const deleteForm = document.createElement('form');
                    deleteForm.action = `/courses/${course.id}`;
                    deleteForm.method = 'POST';
                    deleteForm.className = 'd-inline';

                    deleteForm.onsubmit = function () {
                        return confirm('Are you sure you want to delete this course?');
                    };

                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = csrfToken;

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';

                    const deleteButton = document.createElement('button');
                    deleteButton.type = 'submit';
                    deleteButton.textContent = 'Delete';
                    deleteButton.className = 'btn btn-danger btn-sm';

                    deleteForm.appendChild(tokenInput);
                    deleteForm.appendChild(methodInput);
                    deleteForm.appendChild(deleteButton);

                    actionsCell.appendChild(viewLink);
                    actionsCell.appendChild(editLink);
                    actionsCell.appendChild(deleteForm);

                    row.appendChild(codeCell);
                    row.appendChild(titleCell);
                    row.appendChild(weeksCell);
                    row.appendChild(actionsCell);

                    courseResults.appendChild(row);
                });

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-danger text-center">
                            Could not load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Search after the user stops typing
        courseSearch.addEventListener('input', function () {

            clearTimeout(courseSearchTimer);

            courseSearchTimer = setTimeout(function () {
                searchCourses();
            }, 300);

        });
    </script>

</x-layout>
