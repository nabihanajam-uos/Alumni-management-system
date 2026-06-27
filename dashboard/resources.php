<?php
require_once 'includes/layout_header.php';

// Fetch resources
$stmt = $pdo->query("SELECT cr.*, u.name as uploader_name FROM career_resources cr JOIN users u ON cr.uploaded_by = u.id ORDER BY cr.created_at DESC");
$resources = $stmt->fetchAll();

// Mock data if empty
if (empty($resources)) {
    $resources = [
        ['title' => 'Resume Template - Modern Professional', 'category' => 'Templates', 'description' => 'A clean, ATS-friendly resume template for fresh graduates.', 'uploader_name' => 'Admin'],
        ['title' => 'Interview Guide: Tech Roles 2024', 'category' => 'Guides', 'description' => 'Comprehensive guide on what to expect in technical interviews.', 'uploader_name' => 'Alumni Association'],
        ['title' => 'Networking 101 for Graduates', 'category' => 'Articles', 'description' => 'How to leverage LinkedIn and alumni networks effectively.', 'uploader_name' => 'Jane Smith'],
    ];
}
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Career Resource Center</h2>
            <p class="text-muted">Access curated materials to help you navigate your career path and excel in your
                profession.</p>
        </div>
        <?php if ($role === 'admin' || $role === 'super_admin' || $role === 'alumni'): ?>
            <div class="col-md-4 text-end">
                <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#uploadModal">
                    <i class="bi bi-cloud-arrow-up me-2"></i>Upload Resource
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Filter Bar -->
    <div class="card shadow-sm border-0 rounded-4 mb-5">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="Search resources...">
                    </div>
                </div>
                <div class="col-md-8 text-md-end">
                    <button class="btn btn-light rounded-pill px-3 py-1 small me-1">All</button>
                    <button
                        class="btn btn-outline-light text-dark rounded-pill px-3 py-1 small me-1 border-0">Templates</button>
                    <button
                        class="btn btn-outline-light text-dark rounded-pill px-3 py-1 small me-1 border-0">Guides</button>
                    <button
                        class="btn btn-outline-light text-dark rounded-pill px-3 py-1 small border-0">Articles</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($resources as $res): ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift transition-all overflow-hidden">
                    <div class="card-body p-4">
                        <div class="mb-3 d-flex justify-content-between align-items-start">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                                <?php if ($res['category'] === 'Templates'): ?>
                                    <i class="bi bi-file-earmark-person fs-3"></i>
                                <?php elseif ($res['category'] === 'Guides'): ?>
                                    <i class="bi bi-journal-text fs-3"></i>
                                <?php else: ?>
                                    <i class="bi bi-file-earmark-text fs-3"></i>
                                <?php endif; ?>
                            </div>
                            <span class="badge bg-light text-muted rounded-pill px-3">
                                <?php echo htmlspecialchars($res['category']); ?>
                            </span>
                        </div>
                        <h6 class="fw-bold mb-2">
                            <?php echo htmlspecialchars($res['title']); ?>
                        </h6>
                        <p class="small text-muted mb-4">
                            <?php echo htmlspecialchars($res['description']); ?>
                        </p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-person me-1"></i>
                                <?php echo htmlspecialchars($res['uploader_name']); ?>
                            </small>
                            <a href="#" class="btn btn-link text-primary p-0"><i class="bi bi-download fs-5"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Upload Resource Modal (Placeholder) -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Upload Knowledge Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Resource Title</label>
                        <input type="text" class="form-control rounded-3"
                            placeholder="e.g., Software Engineering Interview Questions" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Category</label>
                        <select class="form-select rounded-3">
                            <option>Templates</option>
                            <option>Guides</option>
                            <option>Articles</option>
                            <option>Industry Reports</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Description</label>
                        <textarea class="form-control rounded-3" rows="3"
                            placeholder="Briefly describe what this resource is about..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">File Upload (PDF, Word, or Link)</label>
                        <input type="file" class="form-control rounded-3">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm">Upload Now</button>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    .hover-lift {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>