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
?>
<style>
  body {
    background-color: #f5e1a4;
    color: #5a3e1b;
    font-family: 'Georgia', serif;
  }
  </style>

<div class="container mt-5">
  <h2 class="my-3 text-center text-warning">Pawned Items Listings</h2>
  <div class="list-group">
    <?php
    $user_id = $_SESSION['user_id'];
    $connection = db_connect();

    $auction_query = "SELECT auction.auction_title,
                        auction.start_time,
                        auction.end_time,
                        auction.reserve_price,
                        auction.starting_price,
                        item.item_id,
                        item.name,
                        item.description,
                        item.photo
  FROM auction
  INNER JOIN item ON auction.item_id = item.item_id
  WHERE auction.user_id = '$user_id'";
    $auction_result = db_query($connection, $auction_query);

    if (db_num_rows($auction_result) == 0) {
      echo "<div class='alert alert-warning text-center'>No items found.</div>";
      db_disconnect($connection);
      exit;
    }

    while ($row = mysqli_fetch_assoc($auction_result)) {
      $item_id = $row['item_id'];
      $item_name = $row['name'];
      $item_description = $row['description'];
      $item_photo = $row['photo'];
      $auction_title = $row['auction_title'];
      $auction_reserve_price = $row['reserve_price'];
      $auction_starting_price = $row['starting_price'];
      $auction_start_time = $row['start_time'];
      $auction_end_time = $row['end_time'];

      if (strlen($item_description) > 250) {
        $desc_shortened = substr($item_description, 0, 250) . '...';
      } else {
        $desc_shortened = $item_description;
      }

      $format = 'Y-m-d H:i:s';
      $auction_start_time = DateTime::createFromFormat($format, $auction_start_time);
      $auction_end_time = DateTime::createFromFormat($format, $auction_end_time);
      
      $now = new DateTime();
      if ($now > $auction_end_time) {
        $time_remaining = '<span class="text-danger">This auction has ended</span>';
      } else {
        $time_to_end = date_diff($now, $auction_end_time);
        $time_remaining = '<span class="text-success">' . display_time_remaining($time_to_end) . ' remaining</span>';
      }
    ?>

      <div class="card mb-3 shadow-lg border-warning">
        <div class="row no-gutters align-items-center">
          <div class="col-md-4 text-center p-3">
            
          
<img src="<?php echo $item_photo; ?>" alt="<?php echo $auction_title; ?>" class="img-fluid" style="max-width: 120px; max-height: 120px;">



          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title text-warning"><a href="listing.php?item_id=<?php echo $item_id; ?>" class="text-decoration-none text-warning"> <?php echo $auction_title; ?> </a></h5>
              <p class="card-text text-muted"> <?php echo $desc_shortened; ?> </p>
              <p class="card-text"><strong>Starting Price:</strong> <span class="text-primary">₱<?php echo number_format($auction_starting_price, 2); ?></span></p>
              <p class="card-text"><strong>Reserve Price:</strong> <span class="text-danger">₱<?php echo $auction_reserve_price; ?></span></p>
              <p class="card-text"> <?php echo $time_remaining; ?> </p>
            </div>
          </div>
        </div>
      </div>
    <?php
    }
    ?>
  </div>
</div>

<?php include_once("footer.php"); ?>