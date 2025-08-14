
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap and FontAwesome CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS file -->
  <link rel="stylesheet" href="css/custom.css">
  
  <title>ORO DEL SUR Admin Panel</title>
  <style>
    :root {
      --admin-primary: #2c3e50;
      --admin-secondary: #3498db;
      --admin-accent: #e74c3c;
      --admin-light: #f8f9fa;
      --admin-dark: #1a252f;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--admin-light);
    }

    .admin-navbar {
      background-color: var(--admin-primary) !important;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .admin-navbar .navbar-brand {
      color: white;
      font-weight: 700;
      font-size: 1.5rem;
    }

    .admin-navbar .nav-link {
      color: rgba(255,255,255,0.8);
      font-weight: 500;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .admin-navbar .nav-link:hover {
      color: white;
      background-color: rgba(255,255,255,0.1);
    }

    .admin-navbar .nav-link.active {
      color: white;
      background-color: var(--admin-secondary);
    }

    .admin-sidebar {
      background-color: var(--admin-dark);
      min-height: calc(100vh - 56px);
      padding: 1rem 0;
    }

    .admin-sidebar .nav-link {
      color: rgba(255,255,255,0.8);
      padding: 0.75rem 1.5rem;
      margin: 0.25rem 1rem;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .admin-sidebar .nav-link:hover {
      color: white;
      background-color: rgba(255,255,255,0.1);
    }

    .admin-sidebar .nav-link.active {
      color: white;
      background-color: var(--admin-secondary);
    }

    .admin-sidebar .nav-link i {
      width: 20px;
      margin-right: 10px;
    }

    .admin-content {
      padding: 2rem;
    }

    .admin-card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .admin-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .admin-table {
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
    }

    .admin-table thead {
      background-color: var(--admin-primary);
      color: white;
    }

    .admin-table th {
      font-weight: 600;
      padding: 1rem;
    }

    .admin-table td {
      padding: 1rem;
      vertical-align: middle;
    }

    .admin-btn {
      border-radius: 5px;
      padding: 0.5rem 1rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .admin-btn-primary {
      background-color: var(--admin-secondary);
      border: none;
      color: white;
    }

    .admin-btn-primary:hover {
      background-color: #2980b9;
      transform: translateY(-1px);
    }

    .admin-btn-danger {
      background-color: var(--admin-accent);
      border: none;
      color: white;
    }

    .admin-btn-danger:hover {
      background-color: #c0392b;
      transform: translateY(-1px);
    }
  </style>
</head>

<body>
  <!-- Admin Navbar -->
  <nav class="navbar navbar-expand-lg admin-navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="admin_dashboard.php">
        <i class="fas fa-gem me-2"></i>ORO DEL SUR Admin
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="admin_dashboard.php">
              <i class="fas fa-tachometer-alt me-1"></i>Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin_users.php">
              <i class="fas fa-users me-1"></i>Users
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin_auctions.php">
              <i class="fas fa-gavel me-1"></i>Auctions
            </a>
          </li>
        </ul>
        <ul class="navbar-nav">
          <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) { ?>
            <li class="nav-item">
              <a href='logout.php' class='nav-link'>
                <i class="fas fa-sign-out-alt me-1"></i>Logout
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Bootstrap JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
