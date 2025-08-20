<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Forgot Password</title>
</head>
<body>
    <h1>Forgot Password</h1>
    <form method="POST" action="{{ url('/forgot-password') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
        <button type="submit">Send Reset Link</button>
    </form>
</body>
</html>
