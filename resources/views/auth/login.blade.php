<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>User Login</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">

        @csrf

        <label>Email:</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
        >

        <br><br>

        <label>Password:</label>
        <input
            type="password"
            name="password"
        >

        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

</body>
</html>
