<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
    body {
        margin: 0;
        padding: 0;
        text-align: center;
    }

    form {
        margin-top: 20px;
        padding: 20px;
    }

    input {
        margin: 10px;
        padding: 5px;
    }
    </style>
</head>

<body>

    <h2>Login</h2>

    <form action="{{ route('user.login') }}" method="POST">
        @csrf
        <input type="email" name="email" id="email" placeholder="Email"><br>
        <input type="password" name="password" id="password" placeholder="Password"><br>
        <input type="submit" value="Login"><br>
        <a href="/register">Create new account</a>
    </form>

</body>

</html>