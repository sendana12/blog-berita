
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login Admin</h1>

    @if($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <p>Email</p>
        <input type="email" name="email" required>

        <p>Password</p>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</body>
</html>
