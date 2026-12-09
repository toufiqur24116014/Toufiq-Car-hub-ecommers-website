<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

$redirect = safe_customer_redirect($_GET['redirect'] ?? ($_POST['redirect'] ?? 'customer_dashboard.php'), 'customer_dashboard.php');
$reason   = trim($_GET['reason'] ?? ($_POST['reason'] ?? ''));

if (is_customer_logged_in()) {
    header('Location: ' . $redirect);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = strtolower(trim($_POST['email'] ?? ''));
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    $confirm   = trim($_POST['confirm_password'] ?? '');

    $clean_phone = preg_replace('/[\s\-()]+/', '', $phone);

    if ($full_name === '' || $email === '' || $phone === '' || $password === '') {
        $error = 'অনুগ্রহ করে নাম, ইমেইল, ফোন নম্বর এবং পাসওয়ার্ড দিন।';
    } elseif (!preg_match('/^[a-zA-Z\s.\-]{3,80}$/', $full_name)) {
        $error = 'নামে কমপক্ষে ৩টি বৈধ অক্ষর থাকতে হবে (বিশেষ চিহ্ন ছাড়া)।';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'সঠিক ইমেইল অ্যাড্রেস দিন।';
    } elseif (!preg_match('/^(\+?88)?01[3-9]\d{8}$/', $clean_phone)) {
        $error = 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন (যেমন: 01712-345678)।';
    } elseif (strlen($password) < 6) {
        $error = 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।';
    } elseif ($password !== $confirm) {
        $error = 'দুইবার দেওয়া পাসওয়ার্ড মিলছে না।';
    } else {
        $chk = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE LOWER(email) = ?");
        $chk->execute([$email]);
        if ($chk->fetchColumn() > 0) {
            $error = 'এই ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা আছে। অনুগ্রহ করে লগইন করুন।';
        } else {
            try {
                $ins = $pdo->prepare("INSERT INTO customers (full_name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)");
                $ins->execute([
                    $full_name,
                    $email,
                    $phone,
                    $address,
                    password_hash($password, PASSWORD_DEFAULT)
                ]);

                session_regenerate_id(true);
                $_SESSION['customer_logged_in']  = true;
                $_SESSION['customer_id']         = (int) $pdo->lastInsertId();
                $_SESSION['customer_name']       = $full_name;
                $_SESSION['customer_email']      = $email;
                $_SESSION['customer_phone']      = $phone;
                $_SESSION['customer_address']    = $address;
                $_SESSION['customer_login_time'] = time();

                header('Location: ' . $redirect);
                exit;
            } catch (PDOException $e) {
                $error = 'Registration error: ' . $e->getMessage();
            }
        }
    }
}

$page_title = 'Create Customer Account — Toufiq Car Hub BD';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 45px 20px 75px; display: flex; justify-content: center;">
    <div class="details-card" style="width: 100%; max-width: 620px; padding: 38px; border-color: var(--sky-border); box-shadow: var(--shadow-lg);">
        <div style="text-align: center; margin-bottom: 24px;">
            <span class="section-pill-badge">New Customer Registration</span>
            <h1 style="color: var(--primary); font-size: 1.9rem; font-weight: 800; margin-top: 10px;">Create Customer Account</h1>
            <p style="color: var(--text-muted); font-size: 0.98rem; margin-top: 4px;">
                অ্যাকাউন্ট খুললেই গাড়ি ক্রয় (Purchase) এবং ভেরিফাইড রিভিউ দিতে পারবেন
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div style="background: var(--danger-bg); border: 1px solid var(--danger-border); color: var(--danger-text); padding: 12px 16px; border-radius: 10px; font-size: 0.94rem; margin-bottom: 18px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="customer_register.php" method="POST">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <input type="hidden" name="reason" value="<?php echo htmlspecialchars($reason); ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="reg_name">Full Legal Name *</label>
                    <input type="text" id="reg_name" name="full_name" required placeholder="e.g. Tanvir Ahmed" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="reg_phone">Phone Number *</label>
                    <input type="tel" id="reg_phone" name="phone" required placeholder="01712-XXXXXX" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="reg_email">Email Address *</label>
                <input type="email" id="reg_email" name="email" required placeholder="name@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="reg_address">Address in Bangladesh</label>
                <input type="text" id="reg_address" name="address" placeholder="House, Road, Gulshan / Banani, Dhaka" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="reg_pass">Password (min 6 chars) *</label>
                    <input type="password" id="reg_pass" name="password" required minlength="6" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label for="reg_confirm">Confirm Password *</label>
                    <input type="password" id="reg_confirm" name="confirm_password" required minlength="6" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 13px; font-size: 1.05rem;">
                Create Account &amp; Continue &rarr;
            </button>
        </form>

        <div style="text-align: center; margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-color); font-size: 0.96rem; color: var(--text-secondary);">
            আগে থেকেই অ্যাকাউন্ট আছে? 
            <a href="customer_login.php?reason=<?php echo urlencode($reason); ?>&redirect=<?php echo urlencode($redirect); ?>" style="font-weight: 800; color: var(--primary-bright);">
                লগইন করুন (Sign In) &rarr;
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
