<?php
require_once 'includes/layout_header.php';

// Fetch gallery images
$images = [];
try {
    $stmt = $pdo->query("SELECT gi.*, u.name as uploader_name FROM gallery_images gi JOIN users u ON gi.uploaded_by = u.id ORDER BY gi.created_at DESC");
    $images = $stmt->fetchAll();
} catch (Exception $e) {
    // If table doesn't exist, we will use mock data below
}

// Mock data if empty
if (empty($images)) {
    $images = [
        ['image_path' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Convocation 2023', 'caption' => 'Celebrating our newest graduates!', 'uploader_name' => 'Admin'],
        ['image_path' => 'https://images.unsplash.com/photo-1540575861501-7ad0586398ef?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Alumni Meet 2022', 'caption' => 'Reconnecting with old friends at the annual meetup.', 'uploader_name' => 'Jane Doe'],
        ['image_path' => 'https://images.unsplash.com/photo-1523050335392-93851179ae22?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Sports Gala', 'caption' => 'Alumni vs Students cricket match highlights.', 'uploader_name' => 'John Smith'],
        ['image_path' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Tech Workshop', 'caption' => 'Hands-on session on Cloud Computing.', 'uploader_name' => 'Admin'],
        ['image_path' => 'https://images.unsplash.com/photo-1525921429624-18159bcbad16?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Campus Life', 'caption' => 'Spring afternoon at the university central library.', 'uploader_name' => 'Student Union'],
        ['image_path' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=800', 'event_category' => 'Guest Lecture', 'caption' => 'Industry veterans sharing their journey.', 'uploader_name' => 'Alumni Association'],
    ];
}
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Gallery & Memories</h2>
            <p class="text-muted">A visual journey through our university's history and the milestones of our alumni
                community.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                data-bs-target="#uploadImageModal">
                <i class="bi bi-camera me-2"></i>Share a Memory
            </button>
        </div>
    </div>

    <!-- Album Categories -->
    <div class="d-flex overflow-x-auto pb-3 mb-4 scrollbar-hidden">
        <button class="btn btn-primary rounded-pill px-4 me-2 shadow-sm">All Photos</button>
        <button class="btn btn-white bg-white border-0 shadow-sm rounded-pill px-4 me-2">Convocations</button>
        <button class="btn btn-white bg-white border-0 shadow-sm rounded-pill px-4 me-2">Alumni Meets</button>
        <button class="btn btn-white bg-white border-0 shadow-sm rounded-pill px-4 me-2">Sports</button>
        <button class="btn btn-white bg-white border-0 shadow-sm rounded-pill px-4">Workshops</button>
    </div>

    <!-- Photo Grid -->
    <div class="row g-4">
        <?php foreach ($images as $img): ?>
            <div class="col-xl-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden gallery-item position-relative">
                    <img src="<?php echo $img['image_path']; ?>" class="card-img" alt="Gallery Image"
                        style="height: 300px; object-fit: cover; transition: transform 0.5s ease;">
                    <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                        <span class="badge bg-primary bg-opacity-75 rounded-pill px-3 py-1 align-self-start mb-2">
                            <?php echo htmlspecialchars($img['event_category']); ?>
                        </span>
                        <h6 class="text-white fw-bold mb-1">
                            <?php echo htmlspecialchars($img['caption']); ?>
                        </h6>
                        <small class="text-white-50"><i class="bi bi-person me-1"></i>By
                            <?php echo htmlspecialchars($img['uploader_name']); ?>
                        </small>
                    </div>
                    <a href="<?php echo $img['image_path']; ?>" target="_blank" class="stretched-link"></a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Upload Memory Modal (Placeholder) -->
<div class="modal fade" id="uploadImageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Share Your Memory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Event/Category</label>
                        <select class="form-select rounded-3">
                            <option>Convocation</option>
                            <option>Alumni Meet</option>
                            <option>Sports & Arts</option>
                            <option>Campus Life</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Caption</label>
                        <input type="text" class="form-control rounded-3" placeholder="A short description of the photo"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Select Image</label>
                        <input type="file" class="form-control rounded-3" accept="image/*" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm">Post Memory</button>
            </div>
        </div>
    </div>
</div>

<style>
    .gallery-item .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 50%);
        opacity: 0.8;
        transition: opacity 0.3s ease;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-item:hover img {
        transform: scale(1.1);
    }

    .scrollbar-hidden::-webkit-scrollbar {
        display: none;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>