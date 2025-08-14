<?php

// FIXME: At the moment, I've allowed these values to be set manually.
// But eventually, with a database, these should be set automatically
// ONLY after the user's login credentials have been verified via a 
// database query.
session_start();
//$_SESSION['logged_in'] = false;
//$_SESSION['account_type'] = 'seller';
// Debug information
// echo "Session role: " . (isset($_SESSION['role']) ? $_SESSION['role'] : 'not set');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pawnshop Auction System</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
  <link href="css/theme.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&display=swap" rel="stylesheet">
  <style>
    /* Only keeping styles that are specific to header functionality */
    .btn-create {
      background-color: var(--button-color);
      color: white;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-create:hover {
      background-color: var(--button-hover);
      transform: translateY(-2px);
      color: white;
    }

    .btn-logout {
      color: var(--accent-color);
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-logout:hover {
      color: var(--button-hover);
    }
  </style>
</head>

<body>
  <!-- Navbars -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="dashboard.php">
        <i class="fas fa-gem me-2"></i>ORO DEL SUR
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 0): ?>
              <li class="nav-item">
                <a class="nav-link" href="mylistings.php">
                  <i class="fas fa-list me-1"></i>My Pawned Items
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="create_auction.php">
                  <i class="fas fa-plus me-1"></i>Add New Item
                </a>
              </li>
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
              <li class="nav-item">
                <a class="nav-link" href="browse.php">
                  <i class="fas fa-search me-1"></i>Browse Items
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="mybids.php">
                  <i class="fas fa-gavel me-1"></i>My Bids
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="watchlist.php">
                  <i class="fas fa-heart me-1"></i>Watchlist
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="won_auctions.php">
                  <i class="fas fa-trophy me-1"></i>Won Items
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="recommendations.php">
                  <i class="fas fa-star me-1"></i>Recommended
                </a>
              </li>
            <?php endif; ?>
          <?php endif; ?>
        </ul>

        <ul class="navbar-nav">
          <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
            <li class="nav-item">
              <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a href="login.php" class="nav-link">
                <i class="fas fa-sign-in-alt me-1"></i>Login
              </a>
            </li>
            <li class="nav-item">
              <a href="register.php" class="nav-link">
                <i class="fas fa-user-plus me-1"></i>Register
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Login modal -->
  <div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Welcome Back</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form method="POST" action="login_result.php">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
          </form>
          <div class="text-center mt-3">
            <p class="mb-0">Don't have an account? <a href="register.php" class="text-decoration-none">Create one</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>