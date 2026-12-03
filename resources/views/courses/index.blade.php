<x-layout>

    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <h1>Courses</h1>

        <a href="{{ route('courses.create') }}">
            New Course
        </a>
    </div>

    <table border="1" cellpadding="10">

        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Weeks</th>
            <th>Actions</th>
        </tr>

        @forelse($courses as $course)

        <tr>
            <td>{{ $course->code }}</td>
            <td>{{ $course->title }}</td>
            <td>{{ $course->duration_weeks }}</td>

            <td>

                <a href="{{ route('courses.show', $course) }}">
                    View
                </a>

                |

                <a href="{{ route('courses.edit', $course) }}">
                    Edit
                </a>

                |

                <form
                    action="{{ route('courses.destroy', $course) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Delete
                    </button>
                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="4">
                No courses found
            </td>
        </tr>

        @endforelse

    </table>

</x-layout>