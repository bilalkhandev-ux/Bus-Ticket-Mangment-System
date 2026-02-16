<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Customer</title>
    <style>
    body {
        text-align: center;
        margin: 0;
        padding: 0;
    }

    form {
        margin-top: 100px;
        padding: 20px;
    }

    input {
        margin: 10px;
        padding: 5px;
    }

    a {
        display: block;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    <h2>Register</h2>

    <form action="{{ route('store.customer') }}" method="POST">
        @csrf
        <input type="text" name="name" id="name" placeholder="Name"><br>
        <input type="email" name="email" id="email" placeholder="Email"><br>
        <input type="password" name="password" id="password" placeholder="Password"><br>
        <input type="submit" value="Register">
        <a href="/login">Login</a>
    </form>

</body>

</html>