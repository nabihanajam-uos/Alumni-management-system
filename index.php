<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $dashboard_dir = ($_SESSION['role'] === 'super_admin' || $_SESSION['role'] === 'admin') ? 'admin' : $_SESSION['role'];
    header("Location: /universal/dashboard/" . $dashboard_dir . "/dashboard.php");
    exit();
}
include __DIR__ . '/includes/header.php';
?>

<div class="hero-section text-center">
    <div class="container py-5">
        <h1 class="display-3 fw-bold mb-4">Welcome to Alumni Management ERP</h1>
        <p class="lead mb-5 fs-4 text-white-50">Connect, network, and grow with your alma mater's community.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="/universal/login.php" class="btn btn-light btn-lg px-5 shadow-sm text-primary fw-bold">Login</a>
            <a href="/universal/register.php" class="btn btn-outline-light btn-lg px-5">Join Network</a>
        </div>
    </div>
</div>

<div class="container py-5 my-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm custom-hover">
                <div class="card-body">
                    <i class="bi bi-briefcase text-primary fs-1 mb-3"></i>
                    <h3 class="h4 fw-bold">Job Portal</h3>
                    <p class="text-muted">Find opportunities shared by accomplished alumni or post to hire fresh talent directly from the university.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm custom-hover">
                <div class="card-body">
                    <i class="bi bi-calendar-event text-primary fs-1 mb-3"></i>
                    <h3 class="h4 fw-bold">Events</h3>
                    <p class="text-muted">Stay updated with reunions, webinars, and networking physical events happening on campus or across the globe.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm custom-hover">
                <div class="card-body">
                    <i class="bi bi-people text-primary fs-1 mb-3"></i>
                    <h3 class="h4 fw-bold">Alumni Directory</h3>
                    <p class="text-muted">Search and connect with your colleagues. Filter by batch year, department, and current company to build your professional network.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.custom-hover:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
