<?php
session_start();
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    $dashboard_dir = ($_SESSION['role'] === 'super_admin' || $_SESSION['role'] === 'admin') ? 'admin' : $_SESSION['role'];
    header("Location: /universal/dashboard/" . $dashboard_dir . "/dashboard.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $batch_year = !empty($_POST['batch_year']) ? $_POST['batch_year'] : null;
    $department = $_POST['department'] ?? '';
    $company = $_POST['company'] ?? '';
    $designation = $_POST['designation'] ?? '';

    // Simple validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    }
    else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already exists. Please login.';
        }
        else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, batch_year, department, company, designation, status) VALUES (?, ?, ?, ?, 1, ?, ?, ?, ?, 'pending')");
            if ($stmt->execute([$name, $email, $hashed_password, $role, $batch_year, $department, $company, $designation])) {
                $success = 'Registration successful. Please wait for an administrator to approve your account before logging in.';
            }
            else {
                $error = 'An error occurred during registration.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 rounded-4 p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Create Account</h2>
                    <p class="text-muted">Join the Alumni Management System</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php
endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($success); ?>
                        <div class="mt-3"><a href="/universal/login.php" class="btn btn-success btn-sm">Go to Login</a></div>
                    </div>
                <?php
else: ?>

                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Full Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email Address *</label>
                            <input type="email" class="form-control" name="email" required placeholder="john@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Password *</label>
                            <input type="password" class="form-control" name="password" required placeholder="••••••••">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Register As *</label>
                            <select class="form-select" name="role" id="roleSelect" required onchange="toggleFields()">
                                <option value="student">Current Student</option>
                                <option value="alumni">Alumni</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Batch Year / Expected Graduation</label>
                            <input type="number" class="form-control" name="batch_year" placeholder="e.g. 2024">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Department</label>
                            <input type="text" class="form-control" name="department" placeholder="e.g. Computer Science">
                        </div>

                        <div class="col-md-6 alumni-fields" style="display: none;">
                            <label class="form-label fw-medium">Current Company</label>
                            <input type="text" class="form-control" name="company" placeholder="e.g. Google">
                        </div>
                        <div class="col-md-6 alumni-fields" style="display: none;">
                            <label class="form-label fw-medium">Designation</label>
                            <input type="text" class="form-control" name="designation" placeholder="e.g. Software Engineer">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fs-5 mt-4 rounded-pill shadow-sm">Register</button>
                    
                    <div class="text-center mt-3">
                        <p class="text-muted mb-0">Already have an account? <a href="/universal/login.php" class="text-primary text-decoration-none fw-medium">Log In</a></p>
                    </div>
                </form>
                
                <?php
endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFields() {
    var role = document.getElementById('roleSelect').value;
    var alumniFields = document.querySelectorAll('.alumni-fields');
    alumniFields.forEach(function(field) {
        field.style.display = (role === 'alumni') ? 'block' : 'none';
    });
}
// Init strictly
toggleFields();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
