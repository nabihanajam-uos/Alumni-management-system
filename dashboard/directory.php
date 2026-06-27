<?php
require_once 'includes/layout_header.php';

// Fetch registered and approved alumni
$search = $_GET['search'] ?? '';
$where = "role = 'alumni' AND status = 'approved'";
$params = [];

if ($search) {
    $where .= " AND (name LIKE ? OR company LIKE ? OR department LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE $where ORDER BY name ASC");
$stmt->execute($params);
$alumni_list = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Alumni Directory</h2>
            <p class="text-muted">Find, connect, and network with our global alumni community.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <form method="GET" class="input-group d-inline-flex border rounded shadow-sm" style="max-width: 350px;">
                <input type="text" name="search" class="form-control border-0" placeholder="Search by name, company..." value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-white bg-white border-0 text-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <!-- Filters (Visual only for now, as originally) -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3 d-flex flex-wrap gap-3 align-items-center">
            <span class="text-muted fw-medium"><i class="bi bi-funnel me-1"></i> Filters:</span>
            <select class="form-select w-auto border-0 bg-light rounded-pill px-3">
                <option selected>Batch Year</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022">2022</option>
            </select>
            <select class="form-select w-auto border-0 bg-light rounded-pill px-3">
                <option selected>Department</option>
                <option value="CS">Computer Science</option>
                <option value="BBA">Business Admin</option>
                <option value="ENG">Engineering</option>
            </select>
        </div>
    </div>

    <!-- Directory Grid -->
    <div class="row g-4">
        <?php if (count($alumni_list) > 0): ?>
            <?php foreach ($alumni_list as $alumnus): 
                $avatar = "https://ui-avatars.com/api/?name=" . urlencode($alumnus['name']) . "&background=random&size=100";
            ?>
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="card shadow-sm border-0 h-100 alumni-card bg-white position-relative">
                    <div class="card-body text-center pt-5 pb-4 px-4">
                        <img src="<?php echo $avatar; ?>"
                            class="rounded-circle mb-3 border border-3 border-white shadow-sm" alt="Profile">
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($alumnus['name']); ?></h5>
                        <p class="text-primary fw-medium small mb-2">
                            <?php 
                                $designation = $alumnus['designation'] ?: 'Professional';
                                $company = $alumnus['company'] ?: 'Independent';
                                echo htmlspecialchars($designation . ' @ ' . $company);
                            ?>
                        </p>
                        <p class="text-muted small mb-3"><i class="bi bi-mortarboard me-1"></i> Class of <?php echo htmlspecialchars($alumnus['batch_year'] ?: 'N/A'); ?></p>
                        <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
                            <?php if ($alumnus['department']): ?>
                            <span class="badge bg-light text-secondary border"><?php echo htmlspecialchars($alumnus['department']); ?></span>
                            <?php endif; ?>
                            <span class="badge bg-light text-secondary border">Alumni</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 px-4 pb-4 text-center">
                        <?php if ($_SESSION['user_id'] != $alumnus['id']): ?>
                        <a href="messages.php?to=<?php echo $alumnus['id']; ?>" class="btn btn-outline-secondary w-100 rounded-pill mt-2"><i
                                class="bi bi-chat-dots me-1"></i> Message</a>
                        <?php else: ?>
                        <button class="btn btn-light w-100 rounded-pill mt-2 disabled">This is you</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-people text-muted display-1 mb-3"></i>
                <h4 class="text-muted">No alumni found.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Inline CSS for hover effect on alumni cards -->
<style>
    .alumni-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .alumni-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>