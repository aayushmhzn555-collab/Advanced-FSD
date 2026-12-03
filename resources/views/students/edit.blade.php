<x-layout>

<h1>Edit Student</h1>

<form method="POST"
      action="{{ route('students.update',$student) }}">

    @csrf
    @method('PUT')

    <p>Name</p>
    <input type="text"
           name="name"
           value="{{ $student->name }}">

    <br><br>

    <p>Email</p>
    <input type="email"
           name="email"
           value="{{ $student->email }}">

    <br><br>

    <p>Phone</p>
    <input type="text"
           name="phone"
           value="{{ $student->phone }}">

    <br><br>

    <button type="submit">
        Update Student
    </button>

</form>

</x-layout>