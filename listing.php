<?php include_once("header.php") ?>
<?php require("utilities.php") ?>
<?php require("database.php") ?>

<?php

$has_session = isset($_SESSION['logged_in']) && $_SESSION['logged_in'];
$user_id = $_SESSION['user_id'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;

$item_id = $_GET['item_id'] ?? null;

if (!$item_id) {
  echo ("<div class='alert alert-danger'>Error: Item ID is missing.</div>");
  exit;
}

$connection = db_connect();

$item_query = "SELECT name, description, photo FROM Item WHERE item_id = '$item_id'";
$item_result = db_query($connection, $item_query);

if (db_num_rows($item_result) == 0) {
  echo "<div class='alert alert-danger'>Error: Item not found.</div>";
  db_disconnect($connection);
  exit;
}

$item = db_fetch_single($item_result);
$name = $item['name'];
$description = $item['description'];
$item_photo = $item['photo'];

$auction_query = "SELECT auction_id, start_time, end_time, auction_title FROM Auction WHERE item_id = '$item_id'";
$auction_result = db_query($connection, $auction_query);
$auction_exists = db_num_rows($auction_result) > 0;

if ($auction_exists) {
  $auction_data = db_fetch_single($auction_result);
  $auction_id = $auction_data['auction_id'];
  $title = $auction_data['auction_title'];
  $start_time = new DateTime($auction_data['start_time']);
  $end_time = new DateTime($auction_data['end_time']);

  $bid_query = "SELECT b.price AS current_price, u.first_name, u.last_name, COUNT(*) AS num_bids FROM Bids b INNER JOIN Users u ON b.user_id = u.user_id WHERE b.auction_id = '$auction_id' AND b.price = (SELECT MAX(price) FROM Bids WHERE auction_id = '$auction_id') GROUP BY b.price, u.first_name, u.last_name";
  $bid_result = db_query($connection, $bid_query);
  $bid_data = db_fetch_single($bid_result);
  
  $current_price = $bid_data ? $bid_data['current_price'] : '0.00';
  $current_winner = $bid_data ? $bid_data['first_name'] . ' ' . $bid_data['last_name'] : 'None';
  $num_bids = $bid_data ? $bid_data['num_bids'] : 0;
  db_free_result($bid_result);

  $now = new DateTime();
  if ($now < $end_time) {
    $time_to_end = date_diff($now, $end_time);
    $time_remaining = ' (in ' . display_time_remaining($time_to_end) . ')';
  }
} else {
  $title = $name;
}

?>
<style>
  body {
    background-color: #f5e1a4;
    color: #5a3e1b;
    font-family: 'Georgia', serif;
  }
  </style>

<div class="container py-5">
  <div class="row">
    <!-- Item Image and Description -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
          <h1 class="display-5 fw-bold mb-4"><?php echo ($title); ?></h1>
          
          <?php if (!empty($item['photo'])) : ?>
            <div class="item-image-container mb-4">
              <img src="<?php echo $item['photo']; ?>" alt="Item Image" class="img-fluid rounded-3">
            </div>
          <?php endif; ?>
          
          <div class="item-description">
            <h4 class="mb-3">Description</h4>
            <p class="lead"><?php echo ($description); ?></p>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Auction Details -->
    <?php if ($auction_exists): ?>
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
          <div class="card-body p-4">
            <?php if ($now > $end_time) : ?>
              <div class="auction-ended text-center">
                <div class="mb-4">
                  <i class="fas fa-gavel fa-3x text-danger mb-3"></i>
                  <h4 class="text-danger">Auction Ended</h4>
                </div>
                <div class="winning-bid">
                  <p class="text-muted mb-1">Winning Bid</p>
                  <h3 class="price mb-4">₱<?php echo number_format($current_price, 2); ?></h3>
                  <p class="text-muted">Winner: <?php echo $current_winner; ?></p>
                </div>
              </div>
            <?php else: ?>
              <div class="auction-active">
                <h4 class="mb-4">Auction Details</h4>
                
                <div class="auction-info mb-4">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Current Bid</span>
                    <span class="price">₱<?php echo number_format($current_price, 2) ?></span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Number of Bids</span>
                    <span class="fw-bold"><?php echo $num_bids; ?></span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Time Remaining</span>
                    <span class="fw-bold text-primary"><?php echo date_format($end_time, 'j M H:i') . $time_remaining ?></span>
                  </div>
                </div>
                
                <form method="POST" action="place_bid.php" class="bid-form">
                  <div class="mb-3">
                    <label for="bidAmount" class="form-label">Your Bid</label>
                    <div class="input-group">
                      <span class="input-group-text">₱</span>
                      <input type="number" class="form-control" id="bidAmount" name="bid" required 
                             min="<?php echo $current_price + 1; ?>" 
                             step="0.01">
                    </div>
                    <small class="text-muted">Minimum bid: ₱<?php echo number_format($current_price + 1, 2); ?></small>
                  </div>
                  <input type="hidden" name="auction_id" value="<?php echo $auction_id ?>">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-gavel me-2"></i>Place Bid
                  </button>
                </form>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
  .item-image-container {
    background-color: #fff;
    padding: 1rem;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }
  
  .item-image-container img {
    width: 100%;
    height: 400px;
    object-fit: contain;
  }
  
  .item-description {
    background-color: #fff;
    padding: 1.5rem;
    border-radius: 10px;
  }
  
  .auction-info {
    background-color: var(--light-bg);
    padding: 1.5rem;
    border-radius: 10px;
  }
  
  .price {
    color: var(--accent-color);
    font-weight: 700;
    font-size: 1.5rem;
  }
  
  .bid-form {
    background-color: var(--light-bg);
    padding: 1.5rem;
    border-radius: 10px;
  }
  
  .auction-ended {
    padding: 2rem 0;
  }
  
  .winning-bid {
    background-color: var(--light-bg);
    padding: 1.5rem;
    border-radius: 10px;
  }
  
  @media (max-width: 768px) {
    .item-image-container img {
      height: 300px;
    }
    
    .sticky-top {
      position: relative !important;
      top: 0 !important;
    }
  }
</style>

<?php include_once("footer.php") ?>
