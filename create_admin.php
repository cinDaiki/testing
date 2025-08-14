<?php
require_once('database.php');

$connection = db_connect();

// Admin credentials
$email = 'admin@orodelsur.com';
$password = 'Admin123!';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "Attempting to create admin account...<br>";
echo "Email: " . $email . "<br>";
echo "Hashed Password: " . $hashed_password . "<br><br>";

// Check if admin already exists
$check_query = "SELECT * FROM Admins WHERE email = ?";
$stmt = mysqli_prepare($connection, $check_query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo "Admin account already exists!<br>";
    $admin = mysqli_fetch_assoc($result);
    echo "Current stored password hash: " . $admin['password'] . "<br>";
    
    // Verify the password
    if (password_verify($password, $admin['password'])) {
        echo "Password verification: SUCCESS<br>";
    } else {
        echo "Password verification: FAILED<br>";
    }
} else {
    echo "Admin account does not exist. Creating new account...<br>";
    
    // Insert new admin
    $insert_query = "INSERT INTO Admins (email, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($connection, $insert_query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $hashed_password);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "Admin account created successfully!<br>";
        echo "Email: " . $email . "<br>";
        echo "Password: " . $password . "<br>";
        echo "Hashed Password: " . $hashed_password . "<br>";
    } else {
        echo "Error creating admin account: " . mysqli_error($connection) . "<br>";
    }
}

// Show all admins in the database
echo "<br>All admin accounts in database:<br>";
$all_query = "SELECT * FROM Admins";
$all_result = mysqli_query($connection, $all_query);
while ($row = mysqli_fetch_assoc($all_result)) {
    echo "ID: " . $row['admin_id'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Password Hash: " . $row['password'] . "<br><br>";
}

mysqli_close($connection);
?> 