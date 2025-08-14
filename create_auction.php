<?php include_once("header.php")?>

<?php
// Restrict access to sellers only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 0) {
    header('Location: browse.php');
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
<div class="container py-4">
  <div class="mx-auto" style="max-width: 800px;">
    <h2 class="text-center mb-4">Add New Pawned Item</h2>
    <div class="card shadow-lg border-0 rounded">
      <div class="card-body">
        <form method="post" action="create_auction_result.php" enctype="multipart/form-data">

          <div class="mb-3">
            <label for="auctionTitle" class="form-label">Item Title</label>
            <input type="text" class="form-control" id="auctionTitle" name="auctionTitle" placeholder="e.g. Gold necklace with diamond pendant" required>
          </div>

          <div class="mb-3">
            <label for="itemName" class="form-label">Item Name</label>
            <input type="text" class="form-control" id="itemName" name="itemName" placeholder="e.g. 14K Gold Diamond Necklace" required>
          </div>

          <div class="mb-3">
            <label for="auctionDetails" class="form-label">Item Description</label>
            <textarea class="form-control" id="auctionDetails" name="auctionDetails" rows="4" placeholder="Describe the item's features, materials, and any notable details"></textarea>
          </div>

          <div class="mb-3">
            <label for="auctionCategory" class="form-label">Category</label>
            <select class="form-control" id="auctionCategory" name="auctionCategory">
              <option selected disabled>Choose...</option>
              <option value="Jewelry">Jewelry</option>
              <option value="Electronics">Electronics</option>
              <option value="Watches">Watches</option>
              <option value="Art">Art & Collectibles</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="itemCondition" class="form-label">Condition</label>
            <select class="form-control" id="itemCondition" name="itemCondition" required>
              <option selected disabled>Choose...</option>
              <option value="Excellent">Excellent</option>
              <option value="Good">Good</option>
              <option value="Fair">Fair</option>
              <option value="Poor">Poor</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="auctionStartPrice" class="form-label">Starting Price</label>
            <div class="input-group">
              <span class="input-group-text">₱</span>
              <input type="number" class="form-control" id="auctionStartPrice" name="auctionStartPrice" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="auctionReservePrice" class="form-label">Reserve Price</label>
            <div class="input-group">
              <span class="input-group-text">₱</span>
              <input type="number" class="form-control" id="auctionReservePrice" name="auctionReservePrice">
            </div>
          </div>

          <div class="mb-3">
            <label for="auctionEndDate" class="form-label">End Date</label>
            <input type="datetime-local" class="form-control" id="auctionEndDate" name="auctionEndDate" required>
          </div>

          <div class="mb-3">
            <label for="uploadImage" class="form-label">Upload Image</label>
            <input type="file" class="form-control" name="image" id="uploadImage" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Create Auction</button>
        </form>
      </div>
    </div>
  </div>
</div>