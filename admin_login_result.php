<?php
require_once('database.php');

// TODO: Extract $_POST variables, check they're OK, and attempt to login.
// Notify user of success/failure and redirect/give navigation options.

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate input
    if (empty($_POST['email']) || empty($_POST['password'])) {
        $_SESSION['error'] = "Please fill in all fields";
        header("Location: admin_login.php");
        exit;
    }

    // Sanitize input
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Create database connection
    $connection = db_connect();

    // Prepare SQL query with parameterized statement
    $query = "SELECT * FROM Admins WHERE email = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        // Debug information
        error_log("Attempting login for: " . $email);
        error_log("Stored hash: " . $user['password']);
        error_log("Password verify result: " . (password_verify($password, $user['password']) ? "true" : "false"));

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['logged_in'] = true;
            $_SESSION['admin_id'] = $user['admin_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = 'admin';

            // Set remember me cookie if checked
            if (isset($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                $expiry = time() + (86400 * 30); // 30 days
                setcookie('remember_token', $token, $expiry, '/', '', true, true);
                
                // Store token in database
                $update_query = "UPDATE Admins SET remember_token = ?, token_expiry = ? WHERE admin_id = ?";
                $stmt = mysqli_prepare($connection, $update_query);
                $expiry_date = date('Y-m-d H:i:s', $expiry);
                mysqli_stmt_bind_param($stmt, "ssi", $token, $expiry_date, $user['admin_id']);
                mysqli_stmt_execute($stmt);
            }

            // Debug successful login
            error_log("Login successful for: " . $email);
            
            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit;
        }
    }

    // Login failed
    error_log("Login failed for: " . $email);
    $_SESSION['error'] = "Invalid email or password";
    header("Location: admin_login.php");
    exit;
} else {
    // If not POST request, redirect to login page
    header("Location: admin_login.php");
    exit;
}

// Free result set and close database connection
mysqli_free_result($result);
mysqli_close($connection);
