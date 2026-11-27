<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h1>User Registration</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">

        @csrf

        <label>Name:</label>
        <input type="text" name="name"
               value="{{ old('name') }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="{{ old('email') }}">
        <br><br>

        <label>Password:</label>
        <input type="password" name="password">
        <br><br>

        <label>Confirm Password:</label>
        <input type="password"
               name="password_confirmation">
        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>
