<?php
require_once 'includes/layout_header.php';

// Fetch success stories
$stmt = $pdo->query("SELECT ss.*, u.name as alumni_name, u.designation, u.company FROM success_stories ss JOIN users u ON ss.alumni_id = u.id ORDER BY ss.created_at DESC");
$stories = $stmt->fetchAll();

// Mock data if empty
if (empty($stories)) {
    $stories = [
        [
            'story_title' => 'From Campus to Silicon Valley',
            'alumni_name' => 'Sara Khan',
            'designation' => 'Senior Engineering Manager',
            'company' => 'Meta',
            'content' => 'Sara graduated in 2015 and has since become a leading figure in tech. She credits her success to the strong foundation built during her university years...',
            'image_path' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400'
        ],
        [
            'story_title' => 'Entrepreneurial Journey: Disrupting Logistics',
            'alumni_name' => 'Ahmed Ali',
            'designation' => 'Founder & CEO',
            'company' => 'SwiftLogix',
            'content' => 'Ahmed started his first startup in 2018. His story is one of resilience and innovation in the face of global challenges...',
            'image_path' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400'
        ],
        [
            'story_title' => 'Making an Impact in Global Health',
            'alumni_name' => 'Dr. Maria Rahman',
            'designation' => 'Public Health Specialist',
            'company' => 'WHO',
            'content' => 'Dr. Maria has been working at the forefront of global health initiatives. Her research has influenced policy in over 15 countries...',
            'image_path' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=400'
        ]
    ];
}
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-5 text-center">
        <div class="col-lg-8 mx-auto">
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-3">Inspiration</span>
            <h2 class="fw-bold display-6 mb-3">Alumni Wall of Fame</h2>
            <p class="text-muted lead">Celebrating the achievements and success stories of our global alumni community.
            </p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <?php foreach ($stories as $story): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden gallery-card">
                    <img src="<?php echo $story['image_path']; ?>" class="card-img-top" alt="Alumni Image"
                        style="height: 250px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-0">
                                    <?php echo htmlspecialchars($story['alumni_name']); ?>
                                </h5>
                                <small class="text-primary fw-medium">
                                    <?php echo htmlspecialchars($story['designation']); ?> @
                                    <?php echo htmlspecialchars($story['company']); ?>
                                </small>
                            </div>
                        </div>
                        <h6 class="fw-bold mb-2 text-dark">
                            <?php echo htmlspecialchars($story['story_title']); ?>
                        </h6>
                        <p class="small text-muted mb-4">
                            <?php echo substr(htmlspecialchars($story['content']), 0, 150); ?>...
                        </p>
                        <button class="btn btn-primary rounded-pill px-4 w-100 shadow-sm">Read Full Story</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Submit Your Story CTA -->
    <div class="card border-0 rounded-4 bg-dark text-white p-5 text-center">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto">
                <h3 class="fw-bold mb-3">Have a Story to Share?</h3>
                <p class="text-white-50 mb-4">We'd love to hear about your journey and achievements since graduation.
                    Inspire the next generation of students.</p>
                <button class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow">Submit Your Success Story</button>
            </div>
        </div>
    </div>
</div>

<style>
    .gallery-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>