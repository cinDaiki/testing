<?php
require_once('database.php');

$connection = db_connect();

// Check if Admins table exists and has correct structure
$check_table = "SHOW TABLES LIKE 'Admins'";
$result = mysqli_query($connection, $check_table);

if (mysqli_num_rows($result) == 0) {
    // Create Admins table if it doesn't exist
    $create_table = "CREATE TABLE Admins (
        admin_id INT PRIMARY KEY AUTO_INCREMENT,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        first_name VARCHAR(50),
        last_name VARCHAR(50),
        remember_token VARCHAR(64),
        token_expiry DATETIME,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (mysqli_query($connection, $create_table)) {
        echo "Admins table created successfully!<br>";
    } else {
        echo "Error creating Admins table: " . mysqli_error($connection) . "<br>";
        exit;
    }
}

// Now create the admin account with new credentials
$email = 'admin@admin.com';
$password = 'admin';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Delete any existing admin with this email
$delete_query = "DELETE FROM Admins WHERE email = ?";
$stmt = mysqli_prepare($connection, $delete_query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

// Insert new admin
$insert_query = "INSERT INTO Admins (email, password, first_name, last_name) VALUES (?, ?, 'Admin', 'User')";
$stmt = mysqli_prepare($connection, $insert_query);
mysqli_stmt_bind_param($stmt, "ss", $email, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin account created successfully!<br>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . $password . "<br>";
    
    // Verify the password
    $verify_query = "SELECT password FROM Admins WHERE email = ?";
    $stmt = mysqli_prepare($connection, $verify_query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    
    if (password_verify($password, $admin['password'])) {
        echo "Password verification: SUCCESS<br>";
    } else {
        echo "Password verification: FAILED<br>";
    }
} else {
    echo "Error creating admin account: " . mysqli_error($connection) . "<br>";
}

mysqli_close($connection);
?> 