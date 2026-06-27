<?php
require_once 'includes/layout_header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-1">Student Module</h2>
            <p class="text-muted">Explore opportunities, connect with alumni, and advance your career.</p>
        </div>
    </div>

    <!-- Features Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 feature-card text-center p-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-people fs-1"></i>
                </div>
                <h5 class="fw-bold mb-3">Alumni Directory</h5>
                <p class="text-muted mb-4">Search and connect with thousands of alumni across the globe. Filter by
                    industry, company, or skills.</p>
                <a href="directory.php" class="btn btn-primary rounded-pill px-4 mt-auto">View Directory</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 feature-card text-center p-4">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-briefcase fs-1"></i>
                </div>
                <h5 class="fw-bold mb-3">Job Portal</h5>
                <p class="text-muted mb-4">Apply for jobs and internships exclusively posted by our alumni network and
                    partner organizations.</p>
                <a href="jobs.php" class="btn btn-success rounded-pill px-4 mt-auto">Apply for Jobs</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 feature-card text-center p-4">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-calendar-event fs-1"></i>
                </div>
                <h5 class="fw-bold mb-3">Events</h5>
                <p class="text-muted mb-4">Register for webinars, workshops, and networking events designed to help you
                    succeed.</p>
                <a href="events.php" class="btn btn-warning rounded-pill px-4 text-white mt-auto">View Events</a>
            </div>
        </div>
    </div>

    <!-- Recent Opportunities Section -->
    <div class="row g-4">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Job Opportunities</h5>
                    <a href="jobs.php" class="text-primary text-decoration-none small fw-bold">View All</a>
                </div>
                <div class="card-body p-4">
                    <div class="list-group list-group-flush border rounded">
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">Junior Frontend Developer</h6>
                                    <p class="text-muted small mb-0">Tech Innovations Inc. • Remote</p>
                                </div>
                                <span class="badge bg-primary bg-opacity-10 text-primary">Full-time</span>
                            </div>
                        </div>
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">Marketing Intern</h6>
                                    <p class="text-muted small mb-0">Creative Labs • New York, NY</p>
                                </div>
                                <span class="badge bg-info bg-opacity-10 text-info">Internship</span>
                            </div>
                        </div>
                        <div class="list-group-item p-3 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">Data Analyst</h6>
                                    <p class="text-muted small mb-0">DataFlow Solutions • Austin, TX</p>
                                </div>
                                <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mx-auto">
            <div class="card shadow-sm border-0 h-100">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Upcoming Events</h5>
                    <a href="events.php" class="text-primary text-decoration-none small fw-bold">View All</a>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex mb-4">
                        <div class="bg-light rounded p-2 text-center me-3" style="min-width: 60px;">
                            <div class="text-primary fw-bold" style="font-size: 1.2rem;">15</div>
                            <div class="text-muted small text-uppercase">Dec</div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alumni Tech Summit 2024</h6>
                            <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i> Kensington Grand Hotel
                            </p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="bg-light rounded p-2 text-center me-3" style="min-width: 60px;">
                            <div class="text-primary fw-bold" style="font-size: 1.2rem;">22</div>
                            <div class="text-muted small text-uppercase">Dec</div>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Career Networking Night</h6>
                            <p class="text-muted small mb-0"><i class="bi bi-laptop me-1"></i> Online Webinar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .feature-card {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .175) !important;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>