<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require("utilities.php");
require("database.php");

// Establish database connection
$connection = db_connect();

// Function to generate CSV report
function generateCSVReport($connection, $start_date, $end_date) {
    if (!$connection) {
        die("Database connection failed");
    }
    
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="auction_report_' . date('Y-m-d') . '.csv"');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add CSV headers
    fputcsv($output, ['Report Period', $start_date . ' to ' . $end_date]);
    fputcsv($output, ['']); // Empty row for spacing
    
    // Get user statistics
    $user_query = "SELECT COUNT(*) as count FROM Users WHERE created_at BETWEEN ? AND ?";
    $stmt = mysqli_prepare($connection, $user_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user_count = mysqli_fetch_assoc($result)['count'];
        mysqli_stmt_close($stmt);
    }
    
    // Get auction statistics
    $auction_query = "SELECT COUNT(*) as count FROM Auction WHERE start_time BETWEEN ? AND ?";
    $stmt = mysqli_prepare($connection, $auction_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $auction_count = mysqli_fetch_assoc($result)['count'];
        mysqli_stmt_close($stmt);
    }
    
    // Get bid statistics
    $bid_query = "SELECT COUNT(*) as count FROM Bids WHERE bid_time BETWEEN ? AND ?";
    $stmt = mysqli_prepare($connection, $bid_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $bid_count = mysqli_fetch_assoc($result)['count'];
        mysqli_stmt_close($stmt);
    }
    
    // Write statistics to CSV
    fputcsv($output, ['Statistics']);
    fputcsv($output, ['Metric', 'Count']);
    fputcsv($output, ['New Users', $user_count]);
    fputcsv($output, ['New Auctions', $auction_count]);
    fputcsv($output, ['Total Bids', $bid_count]);
    fputcsv($output, ['']); // Empty row for spacing
    
    // Get recent auctions
    fputcsv($output, ['Recent Auctions']);
    fputcsv($output, ['Item Name', 'Start Time', 'End Time', 'Current Price']);
    
    $auctions_query = "SELECT a.auction_id, i.name, a.start_time, a.end_time, 
                      (SELECT MAX(b.price) FROM Bids b WHERE b.auction_id = a.auction_id) as current_price 
                      FROM Auction a 
                      JOIN Item i ON a.item_id = i.item_id 
                      WHERE a.start_time BETWEEN ? AND ?
                      ORDER BY a.start_time DESC LIMIT 5";
    $stmt = mysqli_prepare($connection, $auctions_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($auction = mysqli_fetch_assoc($result)) {
            fputcsv($output, [
                $auction['name'],
                date('M d, Y H:i', strtotime($auction['start_time'])),
                date('M d, Y H:i', strtotime($auction['end_time'])),
                '₱' . number_format($auction['current_price'], 2)
            ]);
        }
        mysqli_stmt_close($stmt);
    }
    
    fclose($output);
    exit;
}

// Check if export was requested
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
    generateCSVReport($connection, $start_date, $end_date);
}

// Check if user is logged in and is an admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Get admin information
$adminName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] : 'Admin';

// Get date range from POST or use default (last 30 days)
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');

// Initialize variables
$user_count = 0;
$auction_count = 0;
$bid_count = 0;

// Query to count the number of users within date range
$user_count_query = "SELECT COUNT(*) as count FROM Users WHERE created_at BETWEEN ? AND ?";
$stmt = mysqli_prepare($connection, $user_count_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $user_count_result = mysqli_stmt_get_result($stmt);
    if ($user_count_result) {
        $user_count = mysqli_fetch_assoc($user_count_result)['count'];
    }
    mysqli_stmt_close($stmt);
}

// Query to count the number of active auctions within date range
$auction_count_query = "SELECT COUNT(*) as count FROM Auction WHERE start_time BETWEEN ? AND ?";
$stmt = mysqli_prepare($connection, $auction_count_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $auction_count_result = mysqli_stmt_get_result($stmt);
    if ($auction_count_result) {
        $auction_count = mysqli_fetch_assoc($auction_count_result)['count'];
    }
    mysqli_stmt_close($stmt);
}

// Query to get total bids within date range
$bid_count_query = "SELECT COUNT(*) as count FROM Bids WHERE bid_time BETWEEN ? AND ?";
$stmt = mysqli_prepare($connection, $bid_count_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $bid_count_result = mysqli_stmt_get_result($stmt);
    if ($bid_count_result) {
        $bid_count = mysqli_fetch_assoc($bid_count_result)['count'];
    }
    mysqli_stmt_close($stmt);
}

// Query to get recent auctions within date range
$recent_auctions_query = "SELECT a.auction_id, i.name, a.start_time, a.end_time, 
                         (SELECT MAX(b.price) FROM Bids b WHERE b.auction_id = a.auction_id) as current_price 
                         FROM Auction a 
                         JOIN Item i ON a.item_id = i.item_id 
                         WHERE a.start_time BETWEEN ? AND ?
                         ORDER BY a.start_time DESC LIMIT 5";
$stmt = mysqli_prepare($connection, $recent_auctions_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $recent_auctions_result = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ORO DEL SUR</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-card {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card i {
            font-size: 2rem;
            color: var(--accent-color);
        }

        .recent-auctions {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
        }

        .recent-auctions table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-auctions th {
            background-color: var(--accent-color);
            color: white;
            padding: 10px;
            text-align: left;
        }

        .recent-auctions td {
            padding: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .recent-auctions tr:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }

        .date-filter {
            background: rgba(255, 243, 212, 0.9);
            border-radius: 10px;
            box-shadow: 0px 5px 15px var(--shadow-color);
            padding: 20px;
            margin-bottom: 20px;
        }

        .date-filter form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .date-filter .form-group {
            margin-bottom: 0;
        }

        .date-filter label {
            margin-right: 5px;
            font-weight: bold;
        }

        .date-filter input[type="date"] {
            padding: 5px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
        }

        .date-filter button {
            background-color: var(--button-color);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .date-filter button:hover {
            background-color: var(--button-hover);
        }

        .export-button {
            background-color: var(--button-color);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }

        .export-button:hover {
            background-color: var(--button-hover);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php include_once("admin_header.php"); ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4">Welcome, <?php echo htmlspecialchars($adminName); ?>!</h2>

        <!-- Date Range Filter -->
        <div class="date-filter">
            <form method="post" action="">
                <div class="form-group">
                    <label for="start_date">From:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
                </div>
                <div class="form-group">
                    <label for="end_date">To:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
                </div>
                <button type="submit">Filter</button>
                <a href="?export=csv" class="export-button" onclick="this.href += '&start_date=' + document.getElementById('start_date').value + '&end_date=' + document.getElementById('end_date').value">
                    <i class="fas fa-file-export"></i> Export to CSV
                </a>
            </form>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $user_count; ?></h3>
                    <p>New Users</p>
                    <small><?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?></small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <i class="fas fa-gavel"></i>
                    <h3><?php echo $auction_count; ?></h3>
                    <p>New Auctions</p>
                    <small><?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?></small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3><?php echo $bid_count; ?></h3>
                    <p>Total Bids</p>
                    <small><?php echo date('M d, Y', strtotime($start_date)); ?> to <?php echo date('M d, Y', strtotime($end_date)); ?></small>
                </div>
            </div>
        </div>

        <!-- Recent Auctions -->
        <div class="recent-auctions mt-4">
            <h3 class="mb-3">Recent Auctions</h3>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Current Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (isset($recent_auctions_result) && $recent_auctions_result) {
                        while ($auction = mysqli_fetch_assoc($recent_auctions_result)): 
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($auction['name']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($auction['start_time'])); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($auction['end_time'])); ?></td>
                            <td>₱<?php echo number_format($auction['current_price'], 2); ?></td>
                        </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo '<tr><td colspan="4" class="text-center">No auctions found in the selected date range</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
db_disconnect($connection);
?>
