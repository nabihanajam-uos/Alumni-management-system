<?php
require_once 'includes/layout_header.php';

$userId = $_SESSION['user_id'];
$successMsg = '';
$errorMsg = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $personalEmail = $_POST['personal_email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $bio = $_POST['bio'];
    $batchYear = $_POST['batch_year'];
    $department = $_POST['department'];
    $enrollmentNo = $_POST['enrollment_no'];
    $company = $_POST['company'];
    $designation = $_POST['designation'];

    try {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, personal_email = ?, phone = ?, location = ?, bio = ?, batch_year = ?, department = ?, enrollment_no = ?, company = ?, designation = ? WHERE id = ?");
        $stmt->execute([$name, $personalEmail, $phone, $location, $bio, $batchYear, $department, $enrollmentNo, $company, $designation, $userId]);

        // Update session name if it changed
        $_SESSION['name'] = $name;
        $successMsg = "Profile updated successfully!";
    } catch (Exception $e) {
        $errorMsg = "Error updating profile: " . $e->getMessage();
    }
}

// Handle Profile Photo Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_photo'])) {
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileInfo = pathinfo($_FILES['profile_photo']['name']);
        $extension = strtolower($fileInfo['extension']);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $allowedExtensions)) {
            // Generate unique filename
            $newFilename = 'user_' . $userId . '_' . time() . '.' . $extension;
            $uploadPath = $uploadDir . $newFilename;

            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $uploadPath)) {
                $dbPhotoPath = '../uploads/profiles/' . $newFilename;
                
                try {
                    $stmt = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
                    $stmt->execute([$dbPhotoPath, $userId]);
                    $successMsg = "Profile photo updated successfully!";
                } catch (Exception $e) {
                    $errorMsg = "Error updating database: " . $e->getMessage();
                }
            } else {
                $errorMsg = "Failed to move uploaded file.";
            }
        } else {
            $errorMsg = "Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.";
        }
    } else {
        $errorMsg = "Please select a valid image file.";
    }
}

// Fetch Current User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Default values for missing data
$avatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=0d6efd&color=fff&size=150";
?>

<div class="container-fluid py-4 fade-in">
    <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible shadow-sm rounded-4 border-0 mb-4 fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $successMsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="alert alert-danger alert-dismissible shadow-sm rounded-4 border-0 mb-4 fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $errorMsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-4 col-xl-3 mb-4">
            <div class="card shadow border-0 rounded-4 overflow-hidden h-100">
                <div class="card-body text-center pt-5">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="<?php echo $user['profile_photo'] ?: $avatar; ?>" alt="Profile Picture"
                            class="rounded-circle img-thumbnail shadow-sm p-1"
                            style="width: 150px; height: 150px; object-fit: cover;">
                        <button class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 shadow"
                            data-bs-toggle="modal" data-bs-target="#uploadPhotoModal"
                            style="width: 35px; height: 35px;">
                            <i class="bi bi-camera"></i>
                        </button>
                    </div>
                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user['name']); ?></h5>
                    <p class="text-muted small mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </p>

                    <div class="d-grid gap-2 px-3 mb-4">
                        <button class="btn btn-dark rounded-pill fw-bold shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#idCardModal">
                            <i class="bi bi-person-badge me-2 text-warning"></i> Digital ID Card
                        </button>
                    </div>

                    <hr class="mx-4 my-4 opacity-50">

                    <div class="text-start px-3">
                        <p class="mb-2 small"><i class="bi bi-envelope text-muted me-2"></i>
                            <?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="mb-2 small"><i class="bi bi-telephone text-muted me-2"></i>
                            <?php echo htmlspecialchars($user['phone'] ?: 'No Phone Added'); ?></p>
                        <p class="mb-2 small"><i class="bi bi-geo-alt text-muted me-2"></i>
                            <?php echo htmlspecialchars($user['location'] ?: 'Location Not Set'); ?></p>
                        <p class="mb-0 small text-muted"><i class="bi bi-hash me-2"></i> ID:
                            <?php echo htmlspecialchars($user['enrollment_no'] ?: 'N/A'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8 col-xl-9">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <ul class="nav nav-pills" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active rounded-pill px-4 fw-medium me-2" id="overview-tab"
                                data-bs-toggle="tab" data-bs-target="#overview" type="button">Overview</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link rounded-pill px-4 fw-medium" id="edit-tab" data-bs-toggle="tab"
                                data-bs-target="#edit" type="button">Edit Profile</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4 pt-2">
                    <div class="tab-content">
                        <!-- Overview -->
                        <div class="tab-pane fade show active" id="overview">
                            <div class="mb-5">
                                <h6 class="fw-bold text-uppercase text-muted mb-3"
                                    style="font-size: 0.75rem; letter-spacing: 1px;">Bio / Description</h6>
                                <p class="text-secondary">
                                    <?php echo nl2br(htmlspecialchars($user['bio'] ?: 'No bio added yet. Tell us about yourself!')); ?>
                                </p>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase text-muted mb-3"
                                        style="font-size: 0.75rem; letter-spacing: 1px;">Academic Details</h6>
                                    <div class="bg-light rounded-4 p-3 border-start border-4 border-primary">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-mortarboard fs-4 text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-0 fw-bold">
                                                    <?php echo htmlspecialchars($user['department'] ?: 'Department Not Set'); ?>
                                                </h6>
                                                <small class="text-muted">Class of
                                                    <?php echo htmlspecialchars($user['batch_year'] ?: 'N/A'); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-uppercase text-muted mb-3"
                                        style="font-size: 0.75rem; letter-spacing: 1px;">Current Employment</h6>
                                    <div class="bg-light rounded-4 p-3 border-start border-4 border-success">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-briefcase fs-4 text-success me-3"></i>
                                            <div>
                                                <h6 class="mb-0 fw-bold">
                                                    <?php echo htmlspecialchars($user['designation'] ?: 'No Position Added'); ?>
                                                </h6>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($user['company'] ?: 'No Company Added'); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Profile -->
                        <div class="tab-pane fade" id="edit">
                            <form method="POST">
                                <input type="hidden" name="update_profile" value="1">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Full Name</label>
                                        <input type="text" name="name" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Personal Email</label>
                                        <input type="email" name="personal_email" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['personal_email'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Phone Number</label>
                                        <input type="text" name="phone" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['phone'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Location</label>
                                        <input type="text" name="location" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['location'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Enrollment / ID</label>
                                        <input type="text" name="enrollment_no" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['enrollment_no'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Batch Year</label>
                                        <input type="number" name="batch_year" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['batch_year'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Department</label>
                                        <input type="text" name="department" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['department'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Current Company</label>
                                        <input type="text" name="company" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['company'] ?: ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Designation</label>
                                        <input type="text" name="designation" class="form-control rounded-3"
                                            value="<?php echo htmlspecialchars($user['designation'] ?: ''); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Bio / About Me</label>
                                        <textarea name="bio" class="form-control rounded-3"
                                            rows="4"><?php echo htmlspecialchars($user['bio'] ?: ''); ?></textarea>
                                    </div>
                                    <div class="col-12 text-end mt-4">
                                        <button type="submit" class="btn btn-primary px-5 rounded-pill shadow">Save
                                            Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Digital ID Card Modal -->
<div class="modal fade" id="idCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 bg-transparent shadow-none">
            <div class="modal-body p-0">
                <div id="idCard" class="alumni-id-card shadow-lg mx-auto overflow-hidden">
                    <!-- Top Section -->
                    <div
                        class="card-header-banner bg-primary d-flex align-items-center justify-content-between px-4 py-3">
                        <div class="logo-area">
                            <h5 class="mb-0 text-white fw-bold">UNV-ERP</h5>
                            <small class="text-white-50">Universal University</small>
                        </div>
                        <div class="text-end text-white">
                            <div class="fw-bold small"><?php echo strtoupper($user['role']); ?> ID</div>
                            <div style="font-size: 0.6rem;">VALID THRU PERPETUAL</div>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="card-content-body bg-white p-4">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <div
                                    class="id-photo border border-3 border-light shadow-sm rounded-3 overflow-hidden bg-light">
                                    <img src="<?php echo $user['profile_photo'] ?: $avatar; ?>" class="w-100">
                                </div>
                            </div>
                            <div class="col-7">
                                <h4 class="fw-bold mb-1 text-primary text-truncate">
                                    <?php echo htmlspecialchars($user['name']); ?></h4>
                                <div class="mb-1">
                                    <small class="text-muted d-block" style="font-size: 0.6rem;">DEPARTMENT</small>
                                    <div class="fw-bold small text-dark">
                                        <?php echo htmlspecialchars($user['department'] ?: 'General Studies'); ?></div>
                                </div>
                                <div class="mb-1">
                                    <small class="text-muted d-block" style="font-size: 0.6rem;">BATCH YEAR</small>
                                    <div class="fw-bold small text-dark">
                                        <?php echo htmlspecialchars($user['batch_year'] ?: 'N/A'); ?></div>
                                </div>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 0.6rem;">ENROLLMENT ID</small>
                                    <div class="fw-bold small text-primary">
                                        <?php echo htmlspecialchars($user['enrollment_no'] ?: 'ERP-' . $user['id']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- QR and Signature -->
                        <div class="d-flex justify-content-between align-items-end mt-4">
                            <div class="qr-placeholder p-1 bg-light border rounded">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=https://yourapp.com/verified/<?php echo $user['id']; ?>"
                                    width="60" alt="QR Code">
                            </div>
                            <div class="text-end">
                                <div class="text-muted mb-0"
                                    style="font-family: 'Brush Script MT', cursive; font-size: 1.2rem;">Registrar</div>
                                <div class="text-muted" style="font-size: 0.5rem; letter-spacing: 2px;">DIGITAL VERIFIED
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Footer Strip -->
                    <div class="card-footer-strip bg-primary" style="height: 10px;"></div>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-warning rounded-pill px-4 fw-bold shadow" onclick="window.print()">
                        <i class="bi bi-printer-fill me-2"></i> Print ID Card
                    </button>
                    <button class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    <p class="text-white-50 small mt-2">Print using 'Save as PDF' for best results.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .alumni-id-card {
        width: 350px;
        border-radius: 15px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .id-photo {
        aspect-ratio: 1/1;
        object-fit: cover;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #idCard,
        #idCard * {
            visibility: visible;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        #idCard {
            position: fixed;
            left: 50%;
            top: 10%;
            transform: translateX(-50%);
            width: 350px;
        }

        .modal {
            position: absolute;
            left: 0;
            top: 0;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: block;
            opacity: 1;
        }

        .modal-dialog {
            margin: 0;
            max-width: none;
            transform: none !important;
        }

        .modal-content {
            background: transparent;
            box-shadow: none;
            border: none;
        }

        .btn, p.text-white-50 {
            display: none !important;
        }
    }
</style>

<!-- Photo Modal -->
<div class="modal fade" id="uploadPhotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-body text-center p-5">
                <i class="bi bi-person-bounding-box display-1 text-primary mb-4 opacity-50"></i>
                <h5 class="fw-bold mb-3">Update Profile Picture</h5>
                <input type="file" name="profile_photo" class="form-control rounded-pill mb-3" accept="image/*" required>
                <p class="text-muted small">Choose a professional photo for your Digital ID Card.</p>
                <div class="d-grid gap-2">
                    <button type="submit" name="upload_photo" class="btn btn-primary rounded-pill py-2 fw-bold">Upload Now</button>
                    <button type="button" class="btn btn-white text-muted" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/layout_footer.php'; ?>