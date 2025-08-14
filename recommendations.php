<?php include_once("header.php"); ?>
<?php require("utilities.php"); ?>
<?php require("database.php"); ?>
<style>
  body {
    background-color: #f5e1a4;
    color: #5a3e1b;
    font-family: 'Georgia', serif;
  }
  </style>

<div class="container">
  <h2 class="my-3 text-gold">Exclusive Deals for You</h2>

  <?php
    $has_session = isset($_SESSION['logged_in']) && $_SESSION['logged_in'];
    $user_id = $_SESSION['user_id'];

    $connection = db_connect();
    $recommendations = "SELECT DISTINCT w3.item_id, auction.auction_title, item.description, 
                        MAX(bids.price) AS highest_bid, COUNT(bids.auction_id) AS num_bids, 
                        auction.end_time, item.category 
                        FROM watchlist w1
                        INNER JOIN watchlist w2 ON w1.item_id = w2.item_id
                        INNER JOIN watchlist w3 ON w2.user_id = w3.user_id
                        RIGHT JOIN auction ON w3.item_id = auction.item_id
                        RIGHT JOIN item ON w3.item_id = item.item_id
                        RIGHT JOIN bids ON auction.auction_id = bids.auction_id
                        WHERE w1.user_id = '$user_id'
                        AND w2.user_id != '$user_id'
                        AND w1.item_id != w3.item_id
                        GROUP BY w3.item_id, auction.auction_title, auction.end_time";

    $recommended_results = db_query($connection, $recommendations);
    confirm_result_set($recommended_results);

    $num_results = db_num_rows($recommended_results); 
    if ($num_results == 0) {
      echo "<div class='alert alert-warning text-center'>No current recommendations. Check back later!</div>";
    } else {
      echo "<div class='row'>";
      while($row = db_fetch_single($recommended_results)) {
        $item_id = $row["item_id"];
        $title = $row["auction_title"];
        $description = $row["description"];
        $current_price = $row["highest_bid"];
        $num_bids = $row["num_bids"];
        $end_date = new DateTime($row["end_time"]);
        echo "<div class='col-md-4'>";
        echo "<div class='card shadow-sm border-gold'>";
        echo "<div class='card-body'>";
        echo "<h5 class='card-title text-gold'>$title</h5>";
        echo "<p class='card-text'>$description</p>";
        echo "<p class='text-muted'>Highest Bid: <span class='text-gold'>₱" . number_format($current_price, 2) . "</span></p>";
        echo "<p class='text-muted'>Bids: $num_bids</p>";
        echo "<p class='text-muted'>Ends: " . $end_date->format('j M H:i') . "</p>";
        echo "<a href='item.php?item_id=$item_id' class='btn btn-dark-gold'>View Item</a>";
        echo "</div></div></div>";
      }
      echo "</div>";
    }
    db_free_result($recommended_results);
    db_disconnect($connection);
  ?>
</div>

<style>
  .text-gold { color: #b8860b; }
  .border-gold { border: 2px solid #b8860b; }
  .btn-dark-gold { background-color: #b8860b; color: white; border: none; }
  .btn-dark-gold:hover { background-color: #a07a08; }
</style>

<?php include_once("footer.php"); ?>
