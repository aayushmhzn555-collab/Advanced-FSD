<x-layout>

<h1>{{ $student->name }}</h1>

<p>Email: {{ $student->email }}</p>

<p>Phone: {{ $student->phone }}</p>

<a href="{{ route('students.index') }}">
    Back
</a>

</x-layout>