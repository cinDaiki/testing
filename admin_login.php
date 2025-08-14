<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ORO DEL SUR</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('images/pawnshop-bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .admin-login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
        }

        .admin-login-container h2 {
            color: var(--accent-color);
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .form-control {
            border: 2px solid var(--border-color);
            background: #fff8e1;
            color: var(--text-color);
        }

        .form-control:focus {
            border-color: var(--button-color);
            box-shadow: 0 0 5px rgba(139, 90, 43, 0.5);
        }

        .btn-primary {
            background-color: var(--button-color);
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--button-hover);
            transform: translateY(-2px);
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: var(--button-color);
            font-weight: bold;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #dc3545;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message.show {
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="admin-login-container">
            <h2>Admin Login</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="error-message show">' . htmlspecialchars($_SESSION['error']) . '</div>';
                unset($_SESSION['error']);
            }
            ?>

            <form action="admin_login_result.php" method="post" id="loginForm">
                <div class="form-group">
                    <label for="inputEmail">Email</label>
                    <input type="email" id="inputEmail" class="form-control" placeholder="Enter your email" required autofocus name="email">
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

                <div class="back-link">
                    <p><a href="login.php">Back to User Login</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('inputEmail').value;
            const password = document.getElementById('inputPassword').value;
            const errorMessage = document.querySelector('.error-message');

            if (!email || !password) {
                e.preventDefault();
                errorMessage.textContent = 'Please fill in all fields';
                errorMessage.classList.add('show');
            }
        });
    </script>
</body>

</html>