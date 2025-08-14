<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawnshop Login</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('images/pawnshop-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Georgia', serif;
            color: #5a3e1b;
        }

        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #c19a6b;
            text-align: center;
            font-weight: bold;
        }

        .form-control {
            border: 2px solid #c19a6b;
            background: #fff8e1;
            color: #5a3e1b;
        }

        .form-control:focus {
            border-color: #8b5a2b;
            box-shadow: 0 0 5px rgba(139, 90, 43, 0.5);
        }

        .btn-primary {
            background-color: #8b5a2b;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #6b3e1b;
        }

        .register-link {
            text-align: center;
            margin-top: 10px;
        }

        .register-link a {
            color: #8b5a2b;
            font-weight: bold;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-container">
            <h2>ORO DEL SUR</h2>
            <form action="login_result.php" method="post">
                <div class="form-group">
                    <label for="inputEmail">Email</label>
                    <input type="text" id="inputEmail" class="form-control" placeholder="Enter your email" required autofocus name="email">
                </div>

                <div class="form-group mt-3">
                    <label for="inputPassword">Password</label>
                    <input type="password" id="inputPassword" class="form-control" placeholder="Enter your password" required name="password">
                </div>

                <div class="form-check mt-3">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>

                <button class="btn btn-lg btn-primary btn-block w-100 mt-3" type="submit">Sign in</button>

                <div class="register-link">
                    <p>Not a user? <a href="register.php">Register here</a></p>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
