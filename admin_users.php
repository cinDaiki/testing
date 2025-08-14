<?php 
require("utilities.php");
require("database.php");

$connection = db_connect();

// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="users_export_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add CSV headers
    fputcsv($output, ['User ID', 'Email', 'First Name', 'Last Name']);
    
    // Get all users
    $query = "SELECT user_id, email, first_name, last_name FROM Users ORDER BY user_id DESC";
    $result = db_query($connection, $query);
    
    while ($row = db_fetch_single($result)) {
        fputcsv($output, [
            $row['user_id'],
            $row['email'],
            $row['first_name'],
            $row['last_name']
        ]);
    }
    
    fclose($output);
    exit;
}

// Handle CSV Import
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['import'])) {
    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, 'r');
        
        // Skip header row
        fgetcsv($handle);
        
        $success_count = 0;
        $error_count = 0;
        $errors = [];
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            if (count($data) >= 4) {
                $email = mysqli_real_escape_string($connection, $data[1]);
                $first_name = mysqli_real_escape_string($connection, $data[2]);
                $last_name = mysqli_real_escape_string($connection, $data[3]);
                
                // Check if user already exists
                $check_query = "SELECT user_id FROM Users WHERE email = '$email'";
                $check_result = db_query($connection, $check_query);
                
                if (mysqli_num_rows($check_result) == 0) {
                    // Insert new user
                    $insert_query = "INSERT INTO Users (email, first_name, last_name) VALUES ('$email', '$first_name', '$last_name')";
                    if (db_query($connection, $insert_query)) {
                        $success_count++;
                    } else {
                        $error_count++;
                        $errors[] = "Error importing user: $email";
                    }
                } else {
                    $error_count++;
                    $errors[] = "User already exists: $email";
                }
            }
        }
        
        fclose($handle);
        
        if ($success_count > 0) {
            $_SESSION['message'] = "Successfully imported $success_count users.";
        }
        if ($error_count > 0) {
            $_SESSION['error'] = "Failed to import $error_count users. " . implode(", ", $errors);
        }
        
        header("Location: admin_users.php");
        exit;
    }
}

// Get search query if exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build the query with search functionality
$query = "SELECT user_id, email, first_name, last_name FROM Users";
if (!empty($search)) {
    $search = mysqli_real_escape_string($connection, $search);
    $query .= " WHERE email LIKE '%$search%' OR first_name LIKE '%$search%' OR last_name LIKE '%$search%'";
}
$query .= " ORDER BY user_id DESC";

$result = db_query($connection, $query);
if (!$result) {
    die("Database query failed: " . mysqli_error($connection));
}

// Get user statistics
$total_users_query = "SELECT COUNT(*) as count FROM Users";
$total_users_result = db_query($connection, $total_users_query);
if (!$total_users_result) {
    die("Database query failed: " . mysqli_error($connection));
}
$total_users = mysqli_fetch_assoc($total_users_result)['count'];

// Get new users today (using user_id as timestamp proxy)
$new_users_query = "SELECT COUNT(*) as count FROM Users WHERE user_id >= (SELECT MAX(user_id) FROM Users) - 10";
$new_users_result = db_query($connection, $new_users_query);
if (!$new_users_result) {
    die("Database query failed: " . mysqli_error($connection));
}
$new_users_today = mysqli_fetch_assoc($new_users_result)['count'];

// Get active users (last 7 days) - simplified version
$active_users_query = "SELECT COUNT(DISTINCT user_id) as count FROM Bids";
$active_users_result = db_query($connection, $active_users_query);
if (!$active_users_result) {
    die("Database query failed: " . mysqli_error($connection));
}
$active_users = mysqli_fetch_assoc($active_users_result)['count'];

// Now include the header after all processing is done
include_once("admin_header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - ORO DEL SUR</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .user-stats {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
            margin-bottom: 20px;
        }

        .user-stats .stat-card {
            text-align: center;
            padding: 15px;
        }

        .user-stats .stat-card i {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        .user-stats .stat-card h3 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--text-color);
        }

        .user-stats .stat-card p {
            margin: 5px 0 0;
            color: var(--text-muted);
        }

        .search-container {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
            margin-bottom: 20px;
        }

        .search-container .input-group {
            max-width: 500px;
            margin: 0 auto;
        }

        .search-container .form-control {
            border: 1px solid var(--border-color);
            border-radius: 5px;
            padding: 10px 15px;
        }

        .search-container .btn {
            background-color: var(--button-color);
            border: none;
            padding: 10px 20px;
        }

        .search-container .btn:hover {
            background-color: var(--button-hover);
        }

        .users-table {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
        }

        .users-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table th {
            background-color: var(--accent-color);
            color: white;
            padding: 12px;
            text-align: left;
        }

        .users-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .users-table tr:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }

        .btn-edit {
            background-color: var(--button-color);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-edit:hover {
            background-color: var(--button-hover);
            color: white;
        }

        .pagination {
            margin-top: 20px;
            justify-content: center;
        }

        .pagination .page-link {
            color: var(--accent-color);
            border: 1px solid var(--border-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .import-export {
            margin-bottom: 20px;
            text-align: right;
        }

        .import-export .btn {
            margin-left: 10px;
        }

        .import-form {
            display: none;
            margin-top: 10px;
        }

        .import-form.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center mb-4">User Management</h2>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <!-- User Statistics -->
        <div class="row user-stats">
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-user-plus"></i>
                    <h3><?php echo $new_users_today; ?></h3>
                    <p>Recent Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-user-check"></i>
                    <h3><?php echo $active_users; ?></h3>
                    <p>Users with Bids</p>
                </div>
            </div>
        </div>

        <!-- Import/Export Buttons -->
        <div class="import-export">
            <button class="btn btn-primary" onclick="toggleImportForm()">
                <i class="fas fa-file-import"></i> Import Users
            </button>
            <a href="?export=csv" class="btn btn-success">
                <i class="fas fa-file-export"></i> Export Users
            </a>
        </div>

        <!-- Import Form -->
        <div class="import-form" id="importForm">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Import Users from CSV</h5>
                    <p class="card-text">Upload a CSV file with the following columns: User ID, Email, First Name, Last Name</p>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                        </div>
                        <button type="submit" name="import" class="btn btn-primary">Import</button>
                        <button type="button" class="btn btn-secondary" onclick="toggleImportForm()">Cancel</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" action="">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search by email, first name, or last name..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="users-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = db_fetch_single($result)) { ?>
                        <tr>
                            <td><?php echo $row['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                            <td>
                                <a href="admin_edit_user.php?user_id=<?php echo $row['user_id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleImportForm() {
            const form = document.getElementById('importForm');
            form.classList.toggle('show');
        }
    </script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
  db_disconnect($connection);
?>
