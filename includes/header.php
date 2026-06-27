<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Management ERP</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/universal/assets/css/style.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; color: #0d6efd !important; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 100px 0; }
        .card { border-radius: 12px; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06); }
        .btn-primary { background-color: #0d6efd; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
        .btn-primary:hover { background-color: #0b5ed7; transform: translateY(-1px); transition: all 0.2s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/universal/index.php">
        <i class="bi bi-mortarboard-fill me-2 fs-3"></i> Alumni ERP
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fw-medium">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php $nav_dir = ($_SESSION['role'] === 'super_admin' || $_SESSION['role'] === 'admin') ? 'admin' : $_SESSION['role']; ?>
            <li class="nav-item">
                <a class="nav-link" href="/universal/dashboard/<?php echo $nav_dir; ?>/dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/universal/dashboard/directory.php">Directory</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/universal/dashboard/events.php">Events</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/universal/dashboard/jobs.php">Jobs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/universal/dashboard/mentorship.php">Mentorship</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="/universal/dashboard/profile.php">My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="/universal/logout.php">Logout</a></li>
                </ul>
            </li>
        <?php
else: ?>
            <li class="nav-item">
                <a class="nav-link" href="/universal/index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/universal/login.php">Login</a>
            </li>
            <li class="nav-item ms-lg-2">
                <a class="btn btn-primary btn-sm mt-1 px-3 py-2 rounded-pill shadow-sm" href="/universal/register.php">Register Now</a>
            </li>
        <?php
endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="main-content">
