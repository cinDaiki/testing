<?php
include_once("header.php");
require("utilities.php");
require("database.php");



$has_session = isset($_SESSION['logged_in']) && $_SESSION['logged_in'];

if (!$has_session || !isset($_SESSION['user_id'])) {
    echo ('<div class="text-center">Please Login.</div>');
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$connection = db_connect();
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo "<div class='text-center text-danger'>User not found.</div>";
    exit;
}

db_disconnect($connection);

function updateUserField($field, $new_value, $user_id) {
    $connection = db_connect();
    $update_query = "UPDATE users SET $field = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($connection, $update_query);
    mysqli_stmt_bind_param($stmt, "si", $new_value, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    db_disconnect($connection);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    if (!empty($_POST['new_first_name'])) {
        updateUserField('first_name', $_POST['new_first_name'], $user_id);
    }
    if (!empty($_POST['new_last_name'])) {
        updateUserField('last_name', $_POST['new_last_name'], $user_id);
    }
    if (!empty($_POST['new_email'])) {
        updateUserField('email', $_POST['new_email'], $user_id);
    }
    if (!empty($_POST['new_password'])) {
        updateUserField('password', password_hash($_POST['new_password'], PASSWORD_DEFAULT), $user_id);
    }
    header("Location: dashboard.php");
    exit;
}
?>

<style>
  body {
    background-color: #f5e1a4;
    color: #5a3e1b;
    font-family: 'Georgia', serif;
  }
</style>

<div class="container mt-5">
    <div class="card shadow-lg p-4" style="border-radius: 12px; background: #f7f3e9;">
        <div class="card-body">
            <h2 class="text-center text-warning">Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h2>
            <p class="text-center">Use the navigation menu above to access all features.</p>
            
            <?php if ($user['role'] == 0): ?>
                <div class="text-center mt-4">
                    <h4 class="text-warning">Pawnshop/Company Dashboard</h4>
                    <p>Manage your pawned items and add new items through the navigation menu.</p>
                </div>
            <?php elseif ($user['role'] == 1): ?>
                <div class="text-center mt-4">
                    <h4 class="text-warning">Buyer Dashboard</h4>
                    <p>Browse items, place bids, and manage your watchlist through the navigation menu.</p>
                </div>
            <?php endif; ?>

            <h3 class="text-warning mt-4">Update Profile Information</h3>
            <form method="post" action="" class="p-3 bg-white rounded shadow">
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" class="form-control" name="new_first_name" placeholder="Change First Name">
                </div>
                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" class="form-control" name="new_last_name" placeholder="Change Last Name">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="new_email" placeholder="Change Email">
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" class="form-control" name="new_password" placeholder="Change Password">
                </div>
                <button type="submit" name="submit" class="btn btn-warning mt-3">Update</button>
            </form>
        </div>
    </div>
</div>
