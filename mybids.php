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
?>
<style>
  body {
    background-color: #f8f9fa;
    font-family: 'Poppins', sans-serif;
  }
  
  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
  }
  
  .list-group-item {
    border-radius: 10px !important;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s;
    border: none;
    background-color: #fff;
  }
  
  .list-group-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  }
  
  .item-image {
    border-radius: 8px;
    object-fit: cover;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  
  .item-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 0.5rem;
  }
  
  .item-title a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.2s;
  }
  
  .item-title a:hover {
    color: #3498db;
  }
  
  .bid-info {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 1rem;
  }
  
  .price {
    color: #e74c3c;
    font-weight: 700;
    font-size: 1.5rem;
  }
  
  .badge {
    padding: 0.5rem 1rem;
    font-weight: 500;
    border-radius: 20px;
  }
  
  .badge-success {
    background-color: #2ecc71;
  }
  
  .badge-danger {
    background-color: #e74c3c;
  }
  
  .btn-primary {
    background-color: #3498db;
    border: none;
    border-radius: 20px;
    padding: 0.5rem 1.5rem;
    font-weight: 500;
    transition: all 0.2s;
  }
  
  .btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-1px);
  }
  
  h2 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 2rem;
    text-align: center;
  }
  
  .time-remaining {
    color: #7f8c8d;
    font-size: 0.9rem;
  }
</style>

<div class="container">
  <h2>My Bids</h2>

  <ul class="list-group">
    <?php

    $user_id = $_SESSION['user_id'];
    // Establish database connection
    $connection = db_connect();

    // TODO: Use user_id to make a query to the database.
    $auction_query = "SELECT 
                        U.user_id,
                        B.price,
                        B.time_of_bid,
                        I.item_id,
                        I.name AS item_name,
                        I.description AS item_description,
                        I.colour AS item_colour,
                        I.condition AS item_condition,
                        I.category As item_category,
                        I.photo AS item_photo,
                        A.auction_id,
                        A.start_time AS auction_start_time,
                        A.end_time AS auction_end_time,
                        A.auction_title,
                        A.reserve_price,
                        A.starting_price,
                      (SELECT MAX(B2.price) FROM Bids B2 WHERE B2.auction_id = A.auction_id) AS highest_bid
                       FROM Users U
                       JOIN Bids B ON U.user_id = B.user_id
                       JOIN Auction A ON B.auction_id = A.auction_id
                       JOIN Item I ON A.item_id = I.item_id
                       WHERE U.user_id = '$user_id'
                       ORDER BY B.time_of_bid DESC";
    $auction_result = db_query($connection, $auction_query);

    // Check if item exists
    if (db_num_rows($auction_result) == 0) {
      echo "<div>Bid not found.</div>";
      db_disconnect($connection);
      exit;
    }
    while ($row = mysqli_fetch_assoc($auction_result)) {
      $item_id = $row['item_id'];
      $item_name = $row['item_name'];
      $item_description = $row['item_description'];
      $item_photo = $row['item_photo'];
      $auction_id = $row['auction_id'];
      $auction_reserve_price = $row['reserve_price'];
      $auction_starting_price = $row['starting_price'];
      $auction_title = $row['auction_title'];
      $auction_start_time = $row['auction_start_time'];
      $auction_end_time = $row['auction_end_time'];
      $bid_price = $row['price'];
      $bid_time = $row['time_of_bid'];
      $highest_bid = $row['highest_bid'];


      if (strlen($item_description) > 250) {
        $desc_shortened = substr($item_description, 0, 250) . '...';
      } else {
        $desc_shortened = $item_description;
      }

      // need to have the times at DateTime objects
      $format = 'Y-m-d H:i:s';
      $auction_start_time = DateTime::createFromFormat($format, $auction_start_time);
      $auction_end_time = DateTime::createFromFormat($format, $auction_end_time);

      $now = new DateTime();

      if ($now > $auction_end_time) {
        $time_remaining = 'This auction has ended';
      } else {
        // Get interval:
        $time_to_end = date_diff($now, $auction_end_time);
        $time_remaining = display_time_remaining($time_to_end) . ' remaining';
      }

    ?>
      <li class="list-group-item">
        <div class="row">
          <div class="col-md-8">
            <div class="d-flex align-items-center">
              <img src="<?php echo $item_photo; ?>" alt="<?php echo $auction_title; ?>" class="item-image mr-4" style="width: 150px; height: 150px;">
              <div>
                <h5 class="item-title">
                  <a href="listing.php?item_id=<?php echo urlencode($row['item_id']); ?>">
                    <?php echo $auction_title; ?>
                  </a>
                </h5>
                <p class="text-muted"><?php echo $desc_shortened; ?></p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="bid-info">
              <div class="mb-3">
                <span class="text-muted">Your Bid</span>
                <div class="price">₱<?php echo number_format($bid_price, 2); ?></div>
              </div>
              
              <div class="mb-3">
                <span class="text-muted">Bid Placed</span>
                <div><?php echo date("F j, Y, g:i a", strtotime($bid_time)); ?></div>
              </div>
              
              <div class="mb-3">
                <span class="text-muted">Starting Price</span>
                <div>₱<?php echo number_format($auction_starting_price, 2); ?></div>
              </div>
              
              <div class="mb-3">
                <span class="text-muted">Reserve Price</span>
                <div>₱<?php echo number_format($auction_reserve_price, 2); ?></div>
              </div>
              
              <div class="mb-3">
                <span class="text-muted">Time Remaining</span>
                <div class="time-remaining"><?php echo $time_remaining; ?></div>
              </div>
              
              <?php
              if ($bid_price == $highest_bid) {
                echo "<span class='badge badge-success'>Highest Bid</span>";
              } else {
                echo "<span class='badge badge-danger'>Not the Highest Bid</span>";
                if ($now < $auction_end_time) {
                  echo "<form action='listing.php?item_id=" . urlencode($item_id) . "' method='post' class='mt-3'>
                    <input type='submit' class='btn btn-primary btn-block' value='Place a Bid'/>
                  </form>";
                }
              }
              ?>
            </div>
          </div>
        </div>
      </li>
    <?php
    }
    db_free_result($auction_result);
    db_disconnect($connection);
    ?>
  </ul>
</div>

<?php include_once("footer.php") ?>