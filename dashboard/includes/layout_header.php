<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /universal/login.php');
    exit;
}

require_once __DIR__ . '/../../includes/db.php';

$role = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni ERP - Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/universal/assets/css/style.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .dashboard-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            min-width: 250px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #e9ecef;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
        }

        .sidebar-nav {
            padding: 15px 0;
            flex-grow: 1;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            color: #495057;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.05);
            border-right: 3px solid #0d6efd;
        }

        .nav-section {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #adb5bd;
            margin: 15px 20px 5px;
            letter-spacing: 0.5px;
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .top-navbar {
            background: #ffffff;
            padding: 15px 25px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-area {
            padding: 25px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="/universal/index.php" class="text-decoration-none d-flex align-items-center">
                    <i class="bi bi-mortarboard-fill text-primary fs-3 me-2"></i>
                    <span class="fs-5 fw-bold text-dark">Alumni ERP</span>
                </a>
            </div>
            <div class="sidebar-nav">
                <ul class="nav flex-column" id="sidebarNav">
                    <div class="nav-section">Dashboard</div>
                    <li class="nav-item">
                        <a class="nav-link"
                            href="/universal/dashboard/<?php echo ($role === 'super_admin' || $role === 'admin') ? 'admin' : $role; ?>/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Main Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/profile.php">
                            <i class="bi bi-person-badge"></i> My Profile
                        </a>
                    </li>

                    <div class="nav-section">Network & Connect</div>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/directory.php">
                            <i class="bi bi-people"></i> Alumni Directory
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/messages.php">
                            <i class="bi bi-chat-dots"></i> Messages
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/mentorship.php">
                            <i class="bi bi-award"></i> Mentorship
                        </a>
                    </li>

                    <div class="nav-section">Discover</div>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/events.php">
                            <i class="bi bi-calendar-event"></i> Events Hub
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/jobs.php">
                            <i class="bi bi-briefcase"></i> Job Portal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/gallery.php">
                            <i class="bi bi-images"></i> Gallery
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/students.php">
                            <i class="bi bi-mortarboard"></i> Student Module
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/universal/dashboard/donations.php">
                            <i class="bi bi-heart-pulse"></i> Donations
                        </a>
                    </li>

                    <div class="nav-section">My Actions</div>
                    <?php if ($role === 'student'): ?>
                    <li class="nav-item">
                         <a class="nav-link" href="/universal/dashboard/student/applications.php">
                             <i class="bi bi-ui-checks"></i> My Applications
                         </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($role === 'alumni'): ?>
                    <li class="nav-item">
                         <a class="nav-link" href="/universal/dashboard/alumni/manage_events.php">
                             <i class="bi bi-calendar-check-fill"></i> Hosted Events
                         </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($role === 'super_admin' || $role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="/universal/dashboard/admin_panel.php">
                                <i class="bi bi-shield-lock"></i> Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </aside>

        <!-- Sidebar Active Link Script -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const currentUrl = window.location.pathname;
                const navLinks = document.querySelectorAll('#sidebarNav .nav-link');
                
                navLinks.forEach(link => {
                    // Check if the link matches the current URL exactly
                    if (link.getAttribute('href') === currentUrl) {
                        link.classList.add('active');
                    }
                });
            });
        </script>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar">
                <div class="d-flex align-items-center">
                    <button class="btn btn-light d-md-none me-3"><i class="bi bi-list"></i></button>
                    <h5 class="mb-0 fw-bold session-title">Dashboard</h5>
                </div>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark"
                        data-bs-toggle="dropdown">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width: 35px; height: 35px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="fw-medium">
                            <?php echo htmlspecialchars($_SESSION['name']); ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li><a class="dropdown-item" href="/universal/dashboard/profile.php">My Profile</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="/universal/logout.php">Logout</a></li>
                    </ul>
                </div>
            </header>

            <!-- Page Content -->
            <div class="content-area">