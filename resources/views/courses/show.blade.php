<x-layout>

<h1>{{ $course->title }}</h1>

<p>
    <strong>Code:</strong>
    {{ $course->code }}
</p>

<p>
    <strong>Description:</strong>
    {{ $course->description }}
</p>

<p>
    <strong>Duration:</strong>
    {{ $course->duration_weeks }} Weeks
</p>

<br>

<a href="{{ route('courses.index') }}">
    Back
</a>

</x-layout>