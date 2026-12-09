<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

require_customer_login('purchase', 'index.php#inventory');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$logged_customer_id = (int) $_SESSION['customer_id'];

// Read & trim inputs (escaping happens strictly on HTML output)
$raw_car_id       = intval($_POST['car_id'] ?? 0);
$car_id           = $raw_car_id > 0 ? $raw_car_id : null;
$car_name         = trim($_POST['car_name'] ?? 'BMW Automobile');
$car_price        = trim($_POST['car_price'] ?? 'BDT 0');
$customer_name    = trim($_POST['customer_name'] ?? 'Valued Client');
$customer_phone   = trim($_POST['customer_phone'] ?? '');
$customer_email   = trim($_POST['customer_email'] ?? '');
$customer_address = trim($_POST['customer_address'] ?? 'Dhaka, Bangladesh');
$payment_method   = trim($_POST['payment_method'] ?? 'Bank Transfer');
$bank_name        = trim($_POST['bank_name'] ?? '');
$bank_account_no  = trim($_POST['bank_account_no'] ?? '');
$bank_trx         = trim($_POST['transaction_id'] ?? '');
$transaction_id   = $bank_trx !== '' ? $bank_trx : 'Pending Bank Verification';
$customer_comment = trim($_POST['customer_comment'] ?? '');

if ($customer_name === '' || $customer_phone === '') {
    header("Location: buy.php" . ($car_id ? "?id=" . $car_id : ""));
    exit;
}

// Generate unique invoice order code
try {
    $order_code = 'TCB-' . random_int(100000, 999999);
} catch (Exception $e) {
    $order_code = 'TCB-' . strtoupper(substr(uniqid(), 7, 6));
}

try {
    // Verify car_id exists before inserting to avoid FK failure
    if ($car_id !== null) {
        $chkCar = $pdo->prepare("SELECT id FROM cars WHERE id = ?");
        $chkCar->execute([$car_id]);
        if (!$chkCar->fetch()) {
            $car_id = null;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO orders 
        (order_code, customer_id, car_id, car_name, car_price, customer_name, customer_phone, customer_email, customer_address, payment_method, bank_name, bank_account_no, transaction_id, customer_comment, order_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");

    $stmt->execute([
        $order_code, $logged_customer_id, $car_id, $car_name, $car_price, $customer_name,
        $customer_phone, $customer_email, $customer_address, $payment_method,
        $bank_name, $bank_account_no, $transaction_id, $customer_comment
    ]);
} catch (PDOException $e) {
    die("Error recording order: " . htmlspecialchars($e->getMessage()));
}

$page_title = 'Order Confirmation — Invoice #' . $order_code;
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="invoice-wrapper">
        <div class="invoice-header">
            <div>
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                    <span style="width:32px; height:32px; background:linear-gradient(135deg, #0284c7, #38bdf8); color:#fff; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-weight:800; font-size:1rem;">T</span>
                    <strong style="color: var(--primary); font-size: 1.35rem;">TOUFIQ CAR HUB BD</strong>
                </div>
                <p style="font-size: 0.92rem; color: var(--text-muted);">
                    Plot 14, Road 53, Gulshan-2, Dhaka-1212<br>
                    Hotline: +880 1712-345678 · sales@toufiqcarhub.com.bd
                </p>
            </div>
            <div style="text-align: right;">
                <span class="invoice-badge">Banking Reservation Logged</span>
                <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin-top: 8px;">
                    Invoice #<?php echo htmlspecialchars($order_code); ?>
                </div>
                <div style="font-size: 0.9rem; color: var(--text-muted);">
                    Date: <?php echo date('F d, Y · h:i A'); ?>
                </div>
            </div>
        </div>

        <!-- Success notification -->
        <div style="background: var(--sky-tint); border: 1px solid var(--sky-border); border-radius: 10px; padding: 20px; margin-bottom: 25px;">
            <h4 style="color: var(--primary-dark); font-size: 1.18rem; font-weight: 800; margin-bottom: 4px;">
                🎉 Congratulations, <?php echo htmlspecialchars($customer_name); ?>!
            </h4>
            <p style="color: var(--text-secondary); font-size: 0.98rem;">
                Your vehicle reservation and banking settlement reference have been successfully recorded in our dealership system.
            </p>
        </div>

        <!-- Information Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 25px;">
            <!-- Customer Bill-To -->
            <div style="background: var(--bg-subtle); padding: 20px; border-radius: 10px; border: 1px solid var(--border-color);">
                <h5 style="color: var(--text-main); font-size: 1rem; font-weight: 700; margin-bottom: 10px; text-transform: uppercase;">
                    Client / Billing Details:
                </h5>
                <p style="font-size: 0.96rem; color: var(--text-secondary); line-height: 1.7;">
                    <strong>Name:</strong> <?php echo htmlspecialchars($customer_name); ?><br>
                    <strong>Phone:</strong> <?php echo htmlspecialchars($customer_phone); ?><br>
                    <strong>Email:</strong> <?php echo htmlspecialchars($customer_email); ?><br>
                    <strong>Address:</strong> <?php echo nl2br(htmlspecialchars($customer_address)); ?>
                </p>
            </div>

            <!-- Payment Details -->
            <div style="background: var(--bg-subtle); padding: 20px; border-radius: 10px; border: 1px solid var(--border-color);">
                <h5 style="color: var(--text-main); font-size: 1rem; font-weight: 700; margin-bottom: 10px; text-transform: uppercase;">
                    Banking &amp; Settlement Info:
                </h5>
                <p style="font-size: 0.96rem; color: var(--text-secondary); line-height: 1.7;">
                    <strong>Banking Channel:</strong> <?php echo htmlspecialchars($payment_method); ?><br>
                    <?php if (!empty($bank_name)): ?>
                        <strong>Bank Name:</strong> <?php echo htmlspecialchars($bank_name); ?><br>
                    <?php endif; ?>
                    <?php if (!empty($bank_account_no)): ?>
                        <strong>Account / Ref No:</strong> <?php echo htmlspecialchars($bank_account_no); ?><br>
                    <?php endif; ?>
                    <strong>Transaction Reference:</strong> <code style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 2px 7px; border-radius: 4px; color: var(--primary-bright);"><?php echo htmlspecialchars($transaction_id); ?></code><br>
                    <strong>Status:</strong> <span style="color: var(--primary-bright); font-weight: 700;">Pending Bank Verification</span>
                </p>
            </div>
        </div>

        <!-- Invoice Table -->
        <table class="specs-table" style="margin-bottom: 25px;">
            <thead>
                <tr>
                    <th style="width: 60%;">Vehicle Description</th>
                    <th>Category</th>
                    <th style="text-align: right;">Amount (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong style="font-size: 1.12rem; color: var(--text-main);"><?php echo htmlspecialchars($car_name); ?></strong><br>
                        <span style="font-size: 0.9rem; color: var(--text-muted);">Includes 150-point diagnostic certification &amp; BRTA transfer support</span>
                    </td>
                    <td>Official Fleet</td>
                    <td style="text-align: right; font-size: 1.25rem; font-weight: 800; color: var(--primary);">
                        <?php echo htmlspecialchars($car_price); ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Next Steps -->
        <div style="background: var(--bg-subtle); border: 1px dashed var(--sky-border); border-radius: 10px; padding: 20px; margin-bottom: 30px; font-size: 0.94rem; color: var(--text-secondary);">
            <strong style="color: var(--text-main);">Important Next Steps:</strong>
            <ol style="margin-left: 20px; margin-top: 8px; line-height: 1.75;">
                <li>Please keep this official invoice code <strong><?php echo htmlspecialchars($order_code); ?></strong> handy for your showroom visit.</li>
                <li>Our banking settlement desk will verify your transaction and call <strong><?php echo htmlspecialchars($customer_phone); ?></strong> within 2 hours.</li>
                <li>Bring your National ID (NID) and 2 passport-size photographs to complete official BRTA smart card registration transfer at our Gulshan-2 showroom.</li>
            </ol>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
            <button onclick="window.print()" class="btn-primary" style="padding: 13px 26px;">
                🖨️ Print Official Invoice Receipt
            </button>
            <a href="index.php" class="btn-secondary" style="padding: 13px 26px;">
                &larr; Return to Showroom Fleet
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
