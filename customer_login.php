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
$info  = '';

if ($reason === 'purchase') {
    $info = '🔒 গাড়ি ক্রয় (Purchase / Reserve) করার আগে আপনার কাস্টমার অ্যাকাউন্টে লগইন অথবা নতুন অ্যাকাউন্ট তৈরি করুন।';
} elseif ($reason === 'review') {
    $info = '⭐ রিভিউ লেখার আগে আপনার কাস্টমার অ্যাকাউন্টে লগইন অথবা নতুন অ্যাকাউন্ট তৈরি করুন।';
} elseif (isset($_GET['msg']) && $_GET['msg'] === 'registered') {
    $info = '✅ অ্যাকাউন্ট তৈরি সফল হয়েছে! এখন লগইন করুন।';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($email !== '' && $password !== '') {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE LOWER(email) = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $customer = $stmt->fetch();

        if ($customer && password_verify($password, $customer['password'])) {
            session_regenerate_id(true);
            $_SESSION['customer_logged_in']  = true;
            $_SESSION['customer_id']         = (int) $customer['id'];
            $_SESSION['customer_name']       = $customer['full_name'];
            $_SESSION['customer_email']      = $customer['email'];
            $_SESSION['customer_phone']      = $customer['phone'];
            $_SESSION['customer_address']    = $customer['address'] ?? '';
            $_SESSION['customer_login_time'] = time();

            // Remember returning customer email securely via HttpOnly SameSite cookie (7 days)
            setcookie('tch_last_email', $customer['email'], [
                'expires'  => time() + (86400 * 7),
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'ভুল ইমেইল অথবা পাসওয়ার্ড। অনুগ্রহ করে আবার চেষ্টা করুন।';
        }
    } else {
        $error = 'ইমেইল এবং পাসওয়ার্ড উভয়ই দিন।';
    }
}

$page_title = 'Customer Login — Toufiq Car Hub BD';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 55px 20px 75px; display: flex; justify-content: center;">
    <div class="details-card" style="width: 100%; max-width: 520px; padding: 38px; border-color: var(--sky-border); box-shadow: var(--shadow-lg);">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 58px; height: 58px; background: linear-gradient(135deg, #0284c7, #38bdf8); color: #fff; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.65rem; font-weight: 800; margin-bottom: 12px; box-shadow: 0 6px 18px rgba(14,165,233,0.35);">
                👤
            </div>
            <h1 style="color: var(--primary); font-size: 1.85rem; font-weight: 800;">Customer Sign In</h1>
            <p style="color: var(--text-muted); font-size: 0.98rem; margin-top: 4px;">
                গাড়ি বুকিং ও রিভিউ দেওয়ার জন্য আপনার কাস্টমার অ্যাকাউন্টে লগইন করুন
            </p>
        </div>

        <?php if (!empty($info)): ?>
            <div style="background: var(--sky-tint-strong); border: 1px solid var(--sky-border); color: var(--primary-dark); padding: 13px 16px; border-radius: 10px; font-size: 0.94rem; font-weight: 600; margin-bottom: 18px;">
                <?php echo htmlspecialchars($info); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div style="background: var(--danger-bg); border: 1px solid var(--danger-border); color: var(--danger-text); padding: 12px 16px; border-radius: 10px; font-size: 0.94rem; margin-bottom: 18px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="customer_login.php" method="POST">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <input type="hidden" name="reason" value="<?php echo htmlspecialchars($reason); ?>">

            <div class="form-group">
                <label for="c_login_email">Email Address *</label>
                <input type="email" id="c_login_email" name="email" required placeholder="customer@toufiqcarhub.bd" value="<?php echo htmlspecialchars($_COOKIE['tch_last_email'] ?? ''); ?>" autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="c_login_pass">Password *</label>
                <input type="password" id="c_login_pass" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 13px; font-size: 1.05rem;">
                Sign In to Account &rarr;
            </button>
        </form>

        <div style="text-align: center; margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-color); font-size: 0.96rem; color: var(--text-secondary);">
            নতুন কাস্টমার? 
            <a href="customer_register.php?reason=<?php echo urlencode($reason); ?>&redirect=<?php echo urlencode($redirect); ?>" style="font-weight: 800; color: var(--primary-bright);">
                নতুন অ্যাকাউন্ট তৈরি করুন (Register) &rarr;
            </a>
        </div>

        <div style="background: var(--sky-tint); border: 1px dashed var(--sky-border); border-radius: 10px; padding: 14px; margin-top: 20px; font-size: 0.88rem; color: var(--text-secondary); text-align: center;">
            <strong>Demo Customer Account:</strong><br>
            Email: <code style="font-weight: 700; color: var(--primary-bright);">customer@toufiqcarhub.bd</code> &nbsp;|&nbsp;
            Password: <code style="font-weight: 700; color: var(--primary-bright);">123456</code>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
