<?php 


include_once("header.php");
require("utilities.php");
require("database.php");

$has_session = isset($_SESSION['logged_in']) && $_SESSION['logged_in'];
if (!$has_session) {
  echo ('<div class="text-center">Please Login.</div>');
  header("location: login.php");
  exit;
}

// Check if user is a buyer (role 1)
if ($_SESSION['role'] != 1) {
  echo ('<div class="text-center">Access denied. This page is for buyers only.</div>');
  header("location: dashboard.php");
  exit;
}

$user_id = $_SESSION['user_id'];

$connection = db_connect();

// Secure the user_id against SQL injection
$user_id = mysqli_real_escape_string($connection, $user_id);

$won_auctions_query = "SELECT item.item_id,
                              auction.auction_id,
                              auction.auction_title,
                              item.description,
                              bids.price AS your_bid,
                              item.photo,
                              users.user_id,
                              ac.claim_status,
                              ac.receipt_number,
                              ac.claim_location,
                              ac.claim_instructions,
                              ac.claim_date
                       FROM auction
                       JOIN bids ON auction.auction_id = bids.auction_id
                       JOIN item ON auction.item_id = item.item_id
                       JOIN users ON auction.user_id = users.user_id
                       LEFT JOIN auction_claims ac ON auction.auction_id = ac.auction_id
                       WHERE bids.user_id = '$user_id'
                       AND bids.price = (
                            SELECT MAX(price) 
                            FROM bids 
                            WHERE auction_id = auction.auction_id
                        )
                       AND auction.end_time < NOW();";

$won_results = db_query($connection, $won_auctions_query);
confirm_result_set($won_results);

$num_results = db_num_rows($won_results); 
$results_per_page = 10;
$max_page = ceil($num_results / $results_per_page);

if ($num_results == 0) {
    echo "You haven't won any auctions.";
} else {
    echo '<div class="container mt-4">';
    echo '<h2 class="mb-4">Your Won Auctions</h2>';
    echo '<div class="row">';
  
    while ($row = db_fetch_single($won_results)) {
        $item_photo = $row['photo'];
        $item_id = $row["item_id"];
        $auction_id = $row["auction_id"];
        $title = $row["auction_title"];
        $description = $row["description"];
        $your_bid = $row["your_bid"];
        $seller_id = $row["user_id"];
        $claim_status = $row["claim_status"] ?? 'pending';
        $receipt_number = $row["receipt_number"] ?? '';
        $claim_location = $row["claim_location"] ?? '';
        $claim_instructions = $row["claim_instructions"] ?? '';
        $claim_date = $row["claim_date"] ?? '';

        // Handling form submission for rating
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit']) && isset($_POST['rate'])) {
            rateSeller($user_id, $seller_id, $_POST['rate'], $item_id);
        }

        // Shorten long descriptions
        $desc_shortened = (strlen($description) > 250) ? substr($description, 0, 250) . '...' : $description;

        echo '
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="' . htmlspecialchars($item_photo) . '" class="img-fluid rounded-start h-100" alt="' . htmlspecialchars($title) . '" style="object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($title) . '</h5>
                            <p class="card-text">' . htmlspecialchars($desc_shortened) . '</p>
                            <p class="card-text"><strong>Winning Bid:</strong> ₱' . number_format($your_bid, 2) . '</p>';
        
        if ($claim_status == 'pending') {
            // Generate a unique receipt number if not exists
            if (empty($receipt_number)) {
                $receipt_number = 'RC-' . date('Ymd') . '-' . str_pad($auction_id, 6, '0', STR_PAD_LEFT);
                $claim_location = '3J93+CVF, Ilustre St, Poblacion District, Davao City, 8000 Davao del Sur';
                $claim_instructions = 'Please bring a valid ID and this receipt when claiming your item. Items must be claimed within 30 days.';
                
                // Insert claim record
                $insert_claim = "INSERT INTO auction_claims (auction_id, user_id, receipt_number, claim_location, claim_instructions) 
                                VALUES ('$auction_id', '$user_id', '$receipt_number', '$claim_location', '$claim_instructions')";
                db_query($connection, $insert_claim);
            }
            
            echo '<p class="card-text"><strong>Claim Status:</strong> <span class="badge bg-warning">Pending</span></p>';
            echo '<p class="card-text"><strong>Receipt Number:</strong> ' . $receipt_number . '</p>';
            echo '<p class="card-text"><strong>Claim Location:</strong> ' . $claim_location . '</p>';
            echo '<p class="card-text"><strong>Instructions:</strong> ' . $claim_instructions . '</p>';
            echo '<button class="btn btn-primary" onclick="printReceipt(' . $auction_id . ')">Print Receipt</button>';
        } else {
            echo '<p class="card-text"><strong>Claim Status:</strong> <span class="badge bg-success">Claimed</span></p>';
            echo '<p class="card-text"><strong>Claim Date:</strong> ' . date('F j, Y, g:i a', strtotime($claim_date)) . '</p>';
        }

        echo '</div></div></div></div></div>';
    }

    echo '</div></div>';
}

// Free result set and close DB connection
db_free_result($won_results);
db_disconnect($connection);

// ==================== HELPER FUNCTIONS ===================== //

function checkRated($raterUserId, $ratedUserId, $soldItem) {
    $connection = db_connect();
    
    $stmt = "SELECT COUNT(*) AS num_ratings
             FROM ratings 
             WHERE rater_user_id = '$raterUserId'
             AND rated_user_id = '$ratedUserId'
             AND item_id = '$soldItem'";

    $rating_call = db_query($connection, $stmt);
    confirm_result_set($rating_call);

    $rating_count = db_fetch_single($rating_call)["num_ratings"];
    db_free_result($rating_call);
    db_disconnect($connection);

    return $rating_count;
}

function rateSeller($raterUserId, $ratedUserId, $ratingValue, $soldItem) {
    $connection = db_connect();
    $existingRatingCount = checkRated($raterUserId, $ratedUserId, $soldItem);

    if ($existingRatingCount == 0) {
        $stmt = "INSERT INTO ratings (rater_user_id, rated_user_id, rating_value, item_id)
                 VALUES ('$raterUserId', '$ratedUserId', '$ratingValue', '$soldItem')";
        $rate_call = db_query($connection, $stmt);
        confirm_result_set($rate_call);
        db_free_result($rate_call);

        $stmt = "UPDATE users
                 SET total_ratings = total_ratings + 1,
                     average_rating = ((average_rating * total_ratings) + '$ratingValue') / (total_ratings + 1)
                 WHERE user_id = '$ratedUserId'";
        $rated_call = db_query($connection, $stmt);
        confirm_result_set($rated_call);
        db_free_result($rated_call);
    }

    db_disconnect($connection);
}

function getUserRating($raterUserId, $ratedUserId, $soldItem) {
    $connection = db_connect();
    $stmt = "SELECT rating_value
             FROM ratings
             WHERE rater_user_id = '$raterUserId'
             AND rated_user_id = '$ratedUserId'
             AND item_id = '$soldItem'";
    $rating_call = db_query($connection, $stmt);
    confirm_result_set($rating_call);

    $rating = db_fetch_single($rating_call);
    db_free_result($rating_call);
    db_disconnect($connection);

    return $rating ? $rating["rating_value"] : 0;
}
?>

<script>
function printReceipt(auctionId) {
    window.open('print_receipt.php?auction_id=' + auctionId, '_blank');
}
</script>

<style>
    body {
    background-color: #f5e1a4;
    color: #5a3e1b;
    font-family: 'Georgia', serif;
  }
.card {
    border: 1px solid #b8860b;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.card-title {
    color: #b8860b;
}
.badge {
    font-size: 0.9em;
    padding: 0.5em 1em;
}
</style>
