<?php
session_start();
require("utilities.php");
require("database.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $connection = db_connect();
    $auction_id = $_POST['auction_id'];

    // Determine the action: update or delete
    $action = $_POST['action'];

    if ($action == 'update') {
        // Validate required fields
        if (!isset($_POST['auction_title']) || !isset($_POST['end_time'])) {
            $_SESSION['error'] = "Required fields are missing";
            header("Location: admin_auctions.php");
            exit;
        }

        // Sanitize and prepare data for updating
        $auction_title = $_POST['auction_title'];
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $starting_price = floatval($_POST['starting_price']);
        $reserve_price = floatval($_POST['reserve_price']);

        // Update query
        $query = "UPDATE Auction SET 
                 auction_title = '$auction_title',
                 start_time = '$start_time',
                 end_time = '$end_time',
                 starting_price = $starting_price,
                 reserve_price = $reserve_price
                 WHERE auction_id = $auction_id";

        if (db_query($connection, $query)) {
            $_SESSION['message'] = "Auction updated successfully.";
            header("Location: admin_auctions.php");
            exit;
        } else {
            $_SESSION['error'] = "Error updating auction: " . mysqli_error($connection);
            header("Location: admin_auctions.php");
            exit;
        }
    } elseif ($action == 'delete') {
        // Start transaction
        db_query($connection, "START TRANSACTION");
        
        try {
            // Delete related records in correct order
            // 1. Delete auction claims
            $query = "DELETE FROM auction_claims WHERE auction_id = $auction_id";
            db_query($connection, $query);
            
            // 2. Delete bids
            $query = "DELETE FROM Bids WHERE auction_id = $auction_id";
            db_query($connection, $query);
            
            // 3. Delete the auction
            $query = "DELETE FROM Auction WHERE auction_id = $auction_id";
            $result = db_query($connection, $query);
            
            if ($result) {
                db_query($connection, "COMMIT");
                $_SESSION['message'] = "Auction and all related data deleted successfully.";
            } else {
                db_query($connection, "ROLLBACK");
                $_SESSION['error'] = "Error deleting auction: " . mysqli_error($connection);
            }
            
            header("Location: admin_auctions.php");
            exit;
            
        } catch (Exception $e) {
            db_query($connection, "ROLLBACK");
            $_SESSION['error'] = "Error deleting auction: " . $e->getMessage();
            header("Location: admin_auctions.php");
            exit;
        }
    }

    db_disconnect($connection);
} else {
    header("Location: admin_auctions.php");
    exit;
}
?>
