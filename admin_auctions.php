<?php require("utilities.php"); ?>
<?php require("database.php"); ?>
<?php include_once("admin_header.php")?>

<?php
$connection = db_connect();

// Fetch all auctions with more details
$query = "SELECT a.auction_id, a.auction_title, i.name, a.start_time, a.end_time, 
          a.starting_price, a.reserve_price,
          (SELECT MAX(b.price) FROM Bids b WHERE b.auction_id = a.auction_id) as current_price
          FROM Auction a
          INNER JOIN Item i ON a.item_id = i.item_id
          ORDER BY a.start_time DESC";
$result = db_query($connection, $query);

// Display any messages
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block admin-sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_users.php">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_auctions.php">
                            <i class="fas fa-gavel"></i> Auctions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_categories.php">
                            <i class="fas fa-tags"></i> Categories
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Auction Management</h1>
            </div>

            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Item Name</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Starting Price</th>
                            <th>Reserve Price</th>
                            <th>Current Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = db_fetch_single($result)) { ?>
                            <tr>
                                <td><?php echo $row['auction_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['auction_title']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($row['start_time'])); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($row['end_time'])); ?></td>
                                <td>₱<?php echo number_format($row['starting_price'], 2); ?></td>
                                <td>₱<?php echo number_format($row['reserve_price'], 2); ?></td>
                                <td>₱<?php echo number_format($row['current_price'], 2); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm admin-btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal<?php echo $row['auction_id']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm admin-btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal<?php echo $row['auction_id']; ?>">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal<?php echo $row['auction_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Auction</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="admin_auction_result.php" method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="auction_id" value="<?php echo $row['auction_id']; ?>">
                                                        <input type="hidden" name="action" value="update">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Auction Title</label>
                                                            <input type="text" class="form-control" name="auction_title" 
                                                                   value="<?php echo htmlspecialchars($row['auction_title']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Time</label>
                                                            <input type="datetime-local" class="form-control" name="start_time" 
                                                                   value="<?php echo date('Y-m-d\TH:i', strtotime($row['start_time'])); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">End Time</label>
                                                            <input type="datetime-local" class="form-control" name="end_time" 
                                                                   value="<?php echo date('Y-m-d\TH:i', strtotime($row['end_time'])); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Starting Price</label>
                                                            <input type="number" class="form-control" name="starting_price" 
                                                                   value="<?php echo $row['starting_price']; ?>" step="0.01" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Reserve Price</label>
                                                            <input type="number" class="form-control" name="reserve_price" 
                                                                   value="<?php echo $row['reserve_price']; ?>" step="0.01" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal<?php echo $row['auction_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Auction</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete this auction? This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="admin_auction_result.php" method="POST" class="d-inline">
                                                        <input type="hidden" name="auction_id" value="<?php echo $row['auction_id']; ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php
db_disconnect($connection);
?>
