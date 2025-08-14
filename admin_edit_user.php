<?php require("utilities.php"); ?>
<?php require("database.php"); ?>
<?php include_once("admin_header.php")?>

<?php
// Check if user_id is set in GET parameter
if (isset($_GET['user_id'])) {
    $connection = db_connect();

    $user_id = $_GET['user_id'];

    // Query to fetch user details
    $query = "SELECT user_id, email, first_name, last_name FROM Users WHERE user_id = '$user_id'";
    $result = db_query($connection, $query);
    $user = db_fetch_single($result);

    if (!$user) {
        echo "User not found.";
        exit;
    }
} else {
    echo "No user ID provided.";
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Pawnshop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f1e5;
            font-family: 'Arial', sans-serif;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: auto;
        }
        h1 {
            color: #b8860b;
            text-align: center;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #8b6914;
            border: none;
        }
        .btn-primary:hover {
            background-color: #a67c00;
        }
        .btn-danger {
            background-color: #a52a2a;
            border: none;
        }
        .btn-danger:hover {
            background-color: #8b0000;
        }
    </style>
</head>
<body>

  <div class="container mt-4">
    <h1>Edit User</h1>
    <form action="admin_user_result.php" method="post">
      <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

      <div class="form-group mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" name="email" id="email" value="<?php echo $user['email']; ?>" required>
      </div>

      <div class="form-group mb-3">
        <label for="first_name" class="form-label">First Name:</label>
        <input type="text" class="form-control" name="first_name" id="first_name" value="<?php echo $user['first_name']; ?>" required>
      </div>

      <div class="form-group mb-3">
        <label for="last_name" class="form-label">Last Name:</label>
        <input type="text" class="form-control" name="last_name" id="last_name" value="<?php echo $user['last_name']; ?>" required>
      </div>

      <button type="submit" name="action" value="update" class="btn btn-primary w-100">Update User</button>
      <button type="submit" name="action" value="delete" class="btn btn-danger w-100 mt-2" onclick="return confirm('Are you sure you want to delete this user?');">Delete User</button>
    </form>
  </div>

</body>
</html>

<?php
  db_disconnect($connection);
?>