<x-layout>

<h1>Edit Course</h1>

<form
    method="POST"
    action="{{ route('courses.update', $course) }}"
>

    @csrf
    @method('PUT')

    <p>Title</p>
    <input
        type="text"
        name="title"
        value="{{ $course->title }}"
    >

    <br><br>

    <p>Code</p>

    <input
        type="text"
        name="code"
        value="{{ $course->code }}"
    >

    <br><br>

    <p>Description</p>

    <textarea name="description">{{ $course->description }}</textarea>

    <br><br>

    <p>Duration Weeks</p>

    <input
        type="number"
        name="duration_weeks"
        value="{{ $course->duration_weeks }}"
    >

    <br><br>

    <button type="submit">
        Update Course
    </button>

</form>

</x-layout>