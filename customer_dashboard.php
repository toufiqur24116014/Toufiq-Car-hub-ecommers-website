<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

require_customer_login('general', 'customer_dashboard.php');

$cid    = (int) $_SESSION['customer_id'];
$cemail = $_SESSION['customer_email'] ?? '';

$ordersStmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = :cid OR LOWER(customer_email) = LOWER(:email) ORDER BY id DESC");
$ordersStmt->execute([':cid' => $cid, ':email' => $cemail]);
$myOrders = $ordersStmt->fetchAll();

$reviewsStmt = $pdo->prepare("SELECT * FROM reviews WHERE customer_id = :cid ORDER BY id DESC");
$reviewsStmt->execute([':cid' => $cid]);
$myReviews = $reviewsStmt->fetchAll();

$page_title = 'My Account & Orders — Toufiq Car Hub BD';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 20px 70px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 28px;">
        <div>
            <span class="section-pill-badge">Customer Portal</span>
            <h1 style="color: var(--text-main); font-size: 2rem; font-weight: 800; margin-top: 8px;">
                Welcome, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
            </h1>
            <p style="color: var(--text-muted); font-size: 0.98rem;">
                📧 <?php echo htmlspecialchars($cemail); ?> &nbsp;|&nbsp; 📞 <?php echo htmlspecialchars($_SESSION['customer_phone'] ?? ''); ?>
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="index.php#inventory" class="btn-primary">🏎️ Browse Cars to Buy</a>
            <a href="#review-modal" class="btn-secondary open-review-modal">✍️ Write a Review</a>
            <a href="customer_logout.php" class="btn-danger" style="padding: 10px 18px; display: inline-flex; align-items: center;">Logout</a>
        </div>
    </div>

    <!-- My Orders Table -->
    <div class="data-table-wrapper">
        <div class="table-header-bar">
            <h3 style="color: var(--text-main); font-size: 1.2rem; font-weight: 800;">📦 My Vehicle Purchase Orders (<?php echo count($myOrders); ?>)</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Vehicle</th>
                    <th>Price</th>
                    <th>Banking Channel &amp; Ref</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myOrders)): ?>
                    <tr><td colspan="6" style="text-align:center; padding: 30px; color: var(--text-muted);">You haven't placed any vehicle reservation yet. <a href="index.php#inventory">Browse Fleet &rarr;</a></td></tr>
                <?php else: ?>
                    <?php foreach ($myOrders as $ord):
                        $st = $ord['order_status'];
                        $badge = 'badge-pending';
                        if ($st === 'Confirmed' || $st === 'Processing') $badge = 'badge-confirmed';
                        if ($st === 'Delivered') $badge = 'badge-delivered';
                        if ($st === 'Cancelled') $badge = 'badge-cancelled';
                    ?>
                        <tr>
                            <td><strong style="color: var(--primary);"><?php echo htmlspecialchars($ord['order_code']); ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($ord['car_name']); ?></strong></td>
                            <td><strong style="color: var(--primary-bright);"><?php echo htmlspecialchars($ord['car_price']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($ord['payment_method']); ?><br>
                                <small style="color: var(--text-muted);">Trx: <?php echo htmlspecialchars($ord['transaction_id'] ?: 'N/A'); ?></small>
                            </td>
                            <td><span class="badge-status <?php echo $badge; ?>"><?php echo htmlspecialchars($st); ?></span></td>
                            <td style="color: var(--text-muted); font-size: 0.88rem;"><?php echo htmlspecialchars($ord['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- My Reviews Table -->
    <div class="data-table-wrapper">
        <div class="table-header-bar">
            <h3 style="color: var(--text-main); font-size: 1.2rem; font-weight: 800;">⭐ My Submitted Reviews (<?php echo count($myReviews); ?>)</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myReviews)): ?>
                    <tr><td colspan="5" style="text-align:center; padding: 30px; color: var(--text-muted);">No reviews submitted by you yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($myReviews as $rev): ?>
                        <tr>
                            <td><strong style="color: var(--primary);"><?php echo htmlspecialchars($rev['car_name']); ?></strong></td>
                            <td style="color: #eab308; font-weight: 800;"><?php echo str_repeat('★', $rev['rating']); ?></td>
                            <td style="max-width: 420px;"><?php echo htmlspecialchars($rev['review_text']); ?></td>
                            <td><span class="badge-status <?php echo $rev['status'] === 'Approved' ? 'badge-confirmed' : 'badge-pending'; ?>"><?php echo htmlspecialchars($rev['status']); ?></span></td>
                            <td style="color: var(--text-muted); font-size: 0.88rem;"><?php echo htmlspecialchars($rev['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
