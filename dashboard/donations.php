<?php
require_once 'includes/layout_header.php';

$userId = $_SESSION['user_id'];
$successMsg = '';
$errorMsg = '';

// Handle Donation Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_donation'])) {
    $amount = floatval($_POST['amount']);
    $campaignId = !empty($_POST['campaign_id']) ? intval($_POST['campaign_id']) : null;
    $paymentMethod = $_POST['payment_method'];
    $isAnonymous = isset($_POST['is_anonymous']) ? 1 : 0;

    if ($amount <= 0) {
        $errorMsg = "Please enter a valid donation amount.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Insert Donation
            $stmt = $pdo->prepare("INSERT INTO donations (user_id, campaign_id, amount, payment_method, status, is_anonymous) VALUES (?, ?, ?, ?, 'completed', ?)");
            $stmt->execute([$userId, $campaignId, $amount, $paymentMethod, $isAnonymous]);

            // 2. Update Campaign raised_amount if applicable
            if ($campaignId) {
                $stmt = $pdo->prepare("UPDATE fundraising_campaigns SET raised_amount = raised_amount + ? WHERE id = ?");
                $stmt->execute([$amount, $campaignId]);
            }

            $pdo->commit();
            $successMsg = "Thank you for your generous donation of $" . number_format($amount, 2) . "!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $errorMsg = "Error processing donation: " . $e->getMessage();
        }
    }
}

// Fetch Active Campaigns
$stmt = $pdo->query("SELECT * FROM fundraising_campaigns WHERE status = 'active' ORDER BY created_at DESC");
$campaigns = $stmt->fetchAll();

// Fetch Top Donors (Publicly visible)
$stmt = $pdo->query("SELECT u.name, SUM(d.amount) as total_donated FROM donations d JOIN users u ON d.user_id = u.id WHERE d.is_anonymous = 0 AND d.status = 'completed' GROUP BY d.user_id ORDER BY total_donated DESC LIMIT 5");
$topDonors = $stmt->fetchAll();

// Fetch My Donation History
$stmt = $pdo->prepare("SELECT d.*, c.title as campaign_title FROM donations d LEFT JOIN fundraising_campaigns c ON d.campaign_id = c.id WHERE d.user_id = ? ORDER BY d.created_at DESC");
$stmt->execute([$userId]);
$myDonations = $stmt->fetchAll();

// Calculate My Total Contributions
$stmt = $pdo->prepare("SELECT SUM(amount) FROM donations WHERE user_id = ? AND status = 'completed'");
$stmt->execute([$userId]);
$myTotal = $stmt->fetchColumn() ?: 0.00;
?>

<div class="container-fluid py-4 fade-in">
    <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible shadow-sm rounded-4 border-0 mb-4 fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-heart-pulse-fill fs-4 me-3"></i>
                <div>
                    <h6 class="mb-0 fw-bold">Donation Successful!</h6>
                    <small><?php echo $successMsg; ?></small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-5">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-1">Empowering the Future</h2>
            <p class="text-muted">Your contributions help us build a stronger community and provide better resources for
                current students.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="card shadow-sm border-0 rounded-4 bg-primary text-white p-3 d-inline-block">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-gift fs-2 opacity-50"></i>
                    </div>
                    <div class="text-start">
                        <small class="text-white-50 text-uppercase fw-bold" style="font-size: 0.7rem;">Your
                            Impact</small>
                        <h4 class="mb-0 fw-bold">$<?php echo number_format($myTotal, 2); ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Campaigns Section -->
    <h5 class="fw-bold mb-4">Active Fundraising Campaigns</h5>
    <div class="row g-4 mb-5">
        <?php foreach ($campaigns as $camp):
            $percent = min(100, round(($camp['raised_amount'] / $camp['goal_amount']) * 100));
            ?>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 rounded-4 overflow-hidden campaign-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($camp['title']); ?></h5>
                        <p class="text-muted small mb-4 flex-grow-1"><?php echo htmlspecialchars($camp['description']); ?>
                        </p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-bold">$<?php echo number_format($camp['raised_amount'], 0); ?>
                                    raised</span>
                                <span class="small text-muted">Goal:
                                    $<?php echo number_format($camp['goal_amount'], 0); ?></span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    style="width: <?php echo $percent; ?>%"></div>
                            </div>
                            <div class="text-end mt-1">
                                <span class="badge bg-light text-primary rounded-pill"><?php echo $percent; ?>%
                                    funded</span>
                            </div>
                        </div>

                        <button class="btn btn-outline-primary w-100 rounded-pill"
                            onclick="selectCampaign(<?php echo $camp['id']; ?>, '<?php echo addslashes($camp['title']); ?>')">Donate
                            to this Cause</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Donation Form -->
        <div class="col-lg-6 mx-auto">
            <div class="card shadow border-0 rounded-4" id="donation-section">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Contribute Now</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="process_donation" value="1">
                        <input type="hidden" name="campaign_id" id="selected_campaign_id" value="">

                        <div id="campaign_selected_badge" class="alert alert-info py-2 rounded-4 mb-4 d-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small"><i class="bi bi-info-circle me-2"></i> Donating to: <strong
                                        id="camp_name_display">None</strong></span>
                                <button type="button" class="btn-close" style="font-size: 0.6rem;"
                                    onclick="clearCampaign()"></button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Amount to Donate</label>
                            <div class="d-flex flex-wrap gap-2 mb-3" id="preset-amounts">
                                <button type="button"
                                    class="btn btn-outline-light text-dark border rounded-pill px-4 preset-btn"
                                    data-amt="50">$50</button>
                                <button type="button"
                                    class="btn btn-outline-light text-dark border rounded-pill px-4 preset-btn"
                                    data-amt="100">$100</button>
                                <button type="button"
                                    class="btn btn-outline-light text-dark border rounded-pill px-4 preset-btn"
                                    data-amt="250">$250</button>
                                <button type="button"
                                    class="btn btn-outline-light text-dark border rounded-pill px-4 preset-btn"
                                    data-amt="500">$500</button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-4">$</span>
                                <input type="number" name="amount" id="custom_amount"
                                    class="form-control border-0 bg-light rounded-end-4 px-3"
                                    placeholder="Enter custom amount" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Payment Method</label>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_card"
                                        value="Credit/Debit Card" checked>
                                    <label class="btn btn-outline-light text-dark border rounded-4 p-3 w-100 text-start"
                                        for="pay_card">
                                        <i class="bi bi-credit-card fs-4 d-block mb-1 text-primary"></i>
                                        <span class="small fw-bold">Card Payment</span>
                                    </label>
                                </div>
                                <div class="col-sm-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_paypal"
                                        value="PayPal">
                                    <label class="btn btn-outline-light text-dark border rounded-4 p-3 w-100 text-start"
                                        for="pay_paypal">
                                        <i class="bi bi-paypal fs-4 d-block mb-1 text-info"></i>
                                        <span class="small fw-bold">PayPal</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" name="is_anonymous" id="anonymousSwitch">
                            <label class="form-check-label small text-muted" for="anonymousSwitch">Hide my name from
                                public lists</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow">
                            <i class="bi bi-shield-lock me-2"></i> Secure Donation
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Histoy & Top Donors Dashboard Elements -->
        <div class="col-lg-6 mx-auto">
            <!-- Top Donors -->
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Top Contributors</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($topDonors)): ?>
                        <p class="text-muted small">No donations yet. Be the first!</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($topDonors as $donor): ?>
                                <div class="list-group-item px-0 border-0 mb-2">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($donor['name']); ?>&background=random"
                                            class="rounded-circle me-3" width="40">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 small fw-bold"><?php echo htmlspecialchars($donor['name']); ?></h6>
                                            <small
                                                class="text-success fw-bold">$<?php echo number_format($donor['total_donated'], 0); ?></small>
                                        </div>
                                        <i class="bi bi-trophy-fill text-warning"></i>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- History -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Donation History</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($myDonations)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-wallet2 display-4 text-light d-block mb-3"></i>
                            <p class="text-muted small mb-0">You haven't made any donations yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($myDonations as $d): ?>
                                <div class="list-group-item px-0 border-0 mb-3 bg-light rounded-4 p-3 mb-2">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="small fw-bold">$<?php echo number_format($d['amount'], 2); ?></span>
                                        <span class="small text-muted"
                                            style="font-size: 0.7rem;"><?php echo date('M d, Y', strtotime($d['created_at'])); ?></span>
                                    </div>
                                    <div class="small text-muted">
                                        <?php echo $d['campaign_title'] ? 'For: ' . htmlspecialchars($d['campaign_title']) : 'General Donation'; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectCampaign(id, name) {
        document.getElementById('selected_campaign_id').value = id;
        document.getElementById('camp_name_display').innerText = name;
        document.getElementById('campaign_selected_badge').classList.remove('d-none');
        document.getElementById('donation-section').scrollIntoView({ behavior: 'smooth' });
    }

    function clearCampaign() {
        document.getElementById('selected_campaign_id').value = '';
        document.getElementById('campaign_selected_badge').classList.add('d-none');
    }

    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('custom_amount').value = this.dataset.amt;
            document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('btn-primary', 'text-white'));
            this.classList.add('btn-primary', 'text-white');
        });
    });
</script>

<style>
    .campaign-card {
        transition: transform 0.3s ease;
    }

    .campaign-card:hover {
        transform: translateY(-5px);
    }

    .preset-btn {
        transition: all 0.2s ease;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>