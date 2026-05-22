<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f6f9;
        }

        .login-box{
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

<div class="login-box">

    <h2 class="text-center mb-4">
        Login
    </h2>

    <form action="proses_login.php" method="POST">

        <input type="text"
        name="username"
        class="form-control mb-3"
        placeholder="Username">

        <input type="password"
        name="password"
        class="form-control mb-3"
        placeholder="Password">

        <button class="btn btn-primary w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>