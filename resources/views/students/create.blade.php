<x-layout>

<h1>Create Student</h1>

<form method="POST" action="{{ route('students.store') }}">

    @csrf

    <p>Name</p>
    <input type="text" name="name">

    <br><br>

    <p>Email</p>
    <input type="email" name="email">

    <br><br>

    <p>Phone</p>
    <input type="text" name="phone">

    <br><br>

    <button type="submit">
        Save Student
    </button>

</form>

</x-layout>