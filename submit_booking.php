<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$full_name      = trim($_POST['full_name'] ?? '');
$phone          = trim($_POST['phone'] ?? '');
$email          = trim($_POST['email'] ?? '');
$vehicle        = trim($_POST['vehicle'] ?? 'BMW Fleet');
$preferred_date = trim($_POST['preferred_date'] ?? date('Y-m-d'));
$notes          = trim($_POST['notes'] ?? '');

if (!empty($full_name) && !empty($phone)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings 
            (full_name, phone, email, vehicle, preferred_date, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$full_name, $phone, $email, $vehicle, $preferred_date, $notes]);

        $page_title = 'Test Drive Scheduled Successfully';
        require_once __DIR__ . '/includes/header.php';
        ?>
        <div class="container" style="padding: 60px 20px; max-width: 650px; text-align: center;">
            <div class="details-card" style="padding: 40px; border-color: var(--sky-border);">
                <div style="font-size: 3.5rem; margin-bottom: 15px;">🏎️💨</div>
                <h1 style="color: var(--text-main); font-size: 1.8rem; font-weight: 800; margin-bottom: 10px;">
                    Test Drive Request Received!
                </h1>
                <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 25px; line-height: 1.7;">
                    Thank you, <strong style="color: var(--text-main);"><?php echo htmlspecialchars($full_name); ?></strong>. Your test drive for the <strong style="color: var(--primary);"><?php echo htmlspecialchars($vehicle); ?></strong> has been requested for <strong><?php echo htmlspecialchars($preferred_date); ?></strong> at our Gulshan-2 showroom.
                </p>
                <div style="background: var(--sky-tint); border: 1px solid var(--sky-border); padding: 16px; border-radius: 10px; margin-bottom: 25px; text-align: left; font-size: 0.9rem; color: var(--text-secondary);">
                    <strong>Location:</strong> Plot 14, Road 53, Gulshan-2, Dhaka<br>
                    <strong>Contact Phone:</strong> <?php echo htmlspecialchars($phone); ?><br>
                    <strong>Hotline:</strong> +880 1712-345678
                </div>
                <a href="index.php" class="btn-primary" style="padding: 12px 28px;">
                    Return to Vehicle Showroom
                </a>
            </div>
        </div>
        <?php
        require_once __DIR__ . '/includes/footer.php';
        exit;
    } catch (PDOException $e) {
        die("Booking Error: " . htmlspecialchars($e->getMessage()));
    }
} else {
    header("Location: index.php?error=missing_info");
    exit;
}
