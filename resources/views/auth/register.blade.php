<x-layout>

<h1>Register</h1>

<form method="POST"
      action="{{ route('register.submit') }}">

    @csrf

    <p>Name</p>
    <input type="text" name="name">

    <br><br>

    <p>Email</p>
    <input type="email" name="email">

    <br><br>

    <p>Password</p>
    <input type="password" name="password">

    <br><br>

    <p>Confirm Password</p>
    <input
        type="password"
        name="password_confirmation"
    >

    <br><br>

    <button type="submit">
        Register
    </button>

</form>

</x-layout>