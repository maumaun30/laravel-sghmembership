<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Confirm Password</title>
</head>
<body>
    <h1>Confirm Password</h1>
    <form method="POST" action="{{ url('/confirm-password') }}">
        @csrf
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <button type="submit">Confirm</button>
    </form>
</body>
</html>
