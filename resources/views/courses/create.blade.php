<x-layout>

<h1>Create Course</h1>

<form method="POST" action="{{ route('courses.store') }}">

    @csrf

    <p>Title</p>
    <input type="text" name="title">

    <br><br>

    <p>Code</p>
    <input type="text" name="code">

    <br><br>

    <p>Description</p>
    <textarea name="description"></textarea>

    <br><br>

    <p>Duration Weeks</p>
    <input type="number" name="duration_weeks">

    <br><br>

    <button type="submit">
        Save Course
    </button>

</form>

</x-layout>