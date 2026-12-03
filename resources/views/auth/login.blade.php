<x-layout>

<h1>Login</h1>

<form method="POST"
      action="{{ route('login.submit') }}">

    @csrf

    <p>Email</p>

    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
    >

    <br><br>

    <p>Password</p>

    <input
        type="password"
        name="password"
    >

    <br><br>

    <button type="submit">
        Login
    </button>

</form>

</x-layout>