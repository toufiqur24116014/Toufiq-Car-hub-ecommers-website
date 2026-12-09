<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

require_customer_login('review', 'index.php#reviews');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php#reviews");
    exit;
}

$logged_customer_id   = (int) $_SESSION['customer_id'];
$customer_name        = trim($_POST['customer_name'] ?? ($_SESSION['customer_name'] ?? ''));
$customer_designation = trim($_POST['customer_designation'] ?? 'Verified Buyer');
$customer_location    = trim($_POST['customer_location'] ?? 'Dhaka, Bangladesh');
$car_name             = trim($_POST['car_name'] ?? 'BMW Fleet');
$purchase_code        = trim($_POST['purchase_code'] ?? '');
$rating               = max(1, min(5, intval($_POST['rating'] ?? 5)));
$review_text          = trim($_POST['review_text'] ?? '');

$avatar = null;

if (!empty($customer_name) && !empty($review_text)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO reviews 
            (customer_id, customer_name, customer_designation, customer_location, customer_avatar, car_name, purchase_code, rating, review_text, verified_purchase, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 'Approved')");
        $stmt->execute([
            $logged_customer_id,
            $customer_name,
            $customer_designation,
            $customer_location,
            $avatar,
            $car_name,
            $purchase_code,
            $rating,
            $review_text
        ]);

        $page_title = 'Review Submitted Successfully — Toufiq Car Hub BD';
        require_once __DIR__ . '/includes/header.php';
        ?>
        <div class="container" style="padding: 70px 20px; max-width: 650px; text-align: center;">
            <div class="details-card" style="padding: 45px 35px; border-color: var(--sky-border);">
                <div style="width: 70px; height: 70px; background: var(--sky-tint-strong); color: var(--primary); border: 1.5px solid var(--sky-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; margin: 0 auto 20px;">
                    ⭐
                </div>
                <h1 style="color: var(--text-main); font-size: 1.8rem; font-weight: 800; margin-bottom: 10px;">
                    ধন্যবাদ, <?php echo htmlspecialchars($customer_name); ?>!
                </h1>
                <p style="color: var(--primary); font-weight: 700; font-size: 1.05rem; margin-bottom: 12px;">
                    আপনার মূল্যবান রিভিউটি সফলভাবে প্রকাশিত হয়েছে।
                </p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 25px;">
                    <strong style="color: var(--text-main);"><?php echo htmlspecialchars($car_name); ?></strong> গাড়িটি নিয়ে আপনার অভিজ্ঞতা শেয়ার করার জন্য Toufiq Car Hub BD পরিবারের পক্ষ থেকে আন্তরিক শুভেচ্ছা। আপনার মতামত নতুন ক্রেতাদের সঠিক গাড়ি বেছে নিতে সহায়তা করবে।
                </p>

                <div style="background: var(--sky-tint); border: 1px solid var(--sky-border); border-radius: 10px; padding: 18px; margin-bottom: 30px; text-align: left; font-size: 0.9rem;">
                    <div style="color: #eab308; margin-bottom: 6px; font-size: 1.1rem;">
                        <?php echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating); ?>
                    </div>
                    <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 8px;">
                        "<?php echo nl2br(htmlspecialchars($review_text)); ?>"
                    </p>
                    <span style="font-size: 0.8rem; color: var(--primary); font-weight: 700;">✓ Verified Buyer Review</span>
                </div>

                <a href="index.php#reviews" class="btn-primary" style="padding: 12px 30px;">
                    রিভিউ সেকশনে ফিরে যান &rarr;
                </a>
            </div>
        </div>
        <?php
        require_once __DIR__ . '/includes/footer.php';
        exit;
    } catch (PDOException $e) {
        die("Review Submission Error: " . htmlspecialchars($e->getMessage()));
    }
} else {
    header("Location: index.php?error=missing_review_fields#reviews");
    exit;
}
