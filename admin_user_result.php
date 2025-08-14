<?php
session_start();
require("utilities.php");
require("database.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $connection = db_connect();
    $user_id = $_POST['user_id'];

    // Determine the action: update or delete
    $action = $_POST['action'];

    if ($action == 'update') {
        // Sanitize and prepare data for updating
        $email = $_POST['email'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];

        // Update query
        $query = "UPDATE Users SET email = '$email', first_name = '$first_name', last_name = '$last_name' WHERE user_id = $user_id";

        if (db_query($connection, $query)) {
            $_SESSION['message'] = "User updated successfully.";
            header("Location: admin_users.php");
            exit;
        } else {
            $_SESSION['error'] = "Error updating user";
            header("Location: admin_users.php");
            exit;
        }
    } elseif ($action == 'delete') {
        // Start transaction
        db_query($connection, "START TRANSACTION");
        
        try {
            // Get all auctions created by this user
            $auctions_query = "SELECT auction_id FROM Auction WHERE seller_id = $user_id";
            $auctions_result = db_query($connection, $auctions_query);
            
            // Delete related records in correct order
            // 1. First delete all bids made by this user
            $query = "DELETE FROM Bids WHERE user_id = $user_id";
            db_query($connection, $query);
            
            // 2. Delete auction claims for auctions created by this user
            while ($auction = db_fetch_single($auctions_result)) {
                $auction_id = $auction['auction_id'];
                $query = "DELETE FROM auction_claims WHERE auction_id = $auction_id";
                db_query($connection, $query);
            }
            
            // 3. Delete auctions created by this user
            $query = "DELETE FROM Auction WHERE seller_id = $user_id";
            db_query($connection, $query);
            
            // 4. Finally delete the user
            $query = "DELETE FROM Users WHERE user_id = $user_id";
            $result = db_query($connection, $query);
            
            if ($result) {
                db_query($connection, "COMMIT");
                $_SESSION['message'] = "User and all related data deleted successfully.";
            } else {
                db_query($connection, "ROLLBACK");
                $_SESSION['error'] = "Error deleting user";
            }
            
            header("Location: admin_users.php");
            exit;
            
        } catch (Exception $e) {
            db_query($connection, "ROLLBACK");
            $_SESSION['error'] = "Error deleting user: " . $e->getMessage();
            header("Location: admin_users.php");
            exit;
        }
    }

    db_disconnect($connection);
} else {
    header("Location: admin_users.php");
    exit;
}
?>
