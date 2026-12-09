<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

// Enforce Customer Login before Purchase / Reserve
require_customer_login('purchase');

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    $car = $pdo->query("SELECT * FROM cars LIMIT 1")->fetch();
}

if (!$car) {
    header("Location: index.php");
    exit;
}

$page_title = 'Purchase & Reserve — ' . $car['name'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 35px 0 60px;">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php">Home</a> &rsaquo;
        <a href="details.php?id=<?php echo $car['id']; ?>"><?php echo htmlspecialchars($car['name']); ?></a> &rsaquo;
        <span>Purchase &amp; Banking Checkout</span>
    </div>

    <div style="margin-bottom: 25px;">
        <h1 style="color: var(--text-main); font-size: 2.1rem; font-weight: 800;">Vehicle Purchase &amp; Banking Reservation</h1>
        <p style="color: var(--text-muted); font-size: 1.04rem;">Complete your purchase booking securely through verified institutional banking channels (RTGS, BEFTN, Pay Order, or Bank Auto Loan).</p>
    </div>

    <form action="order_success.php" method="POST" class="checkout-grid">
        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
        <input type="hidden" name="car_name" value="<?php echo htmlspecialchars($car['name']); ?>">
        <input type="hidden" name="car_price" value="<?php echo htmlspecialchars($car['price_bdt']); ?>">

        <!-- Left Column: Checkout Forms -->
        <div>
            <!-- Section 1: Buyer Information -->
            <div class="checkout-card">
                <div class="section-legend">
                    <span>1️⃣</span> Buyer / Registered Owner Information
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="c_name">Full Legal Name (as per NID / Passport) *</label>
                        <input type="text" id="c_name" name="customer_name" required placeholder="e.g. Barrister Nafis Hossain" value="<?php echo htmlspecialchars($_SESSION['customer_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="c_phone">Contact Phone Number *</label>
                        <input type="tel" id="c_phone" name="customer_phone" required placeholder="01711-XXXXXX" value="<?php echo htmlspecialchars($_SESSION['customer_phone'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="c_email">Email Address (for Digital Invoice) *</label>
                        <input type="email" id="c_email" name="customer_email" required placeholder="nafis@example.com" value="<?php echo htmlspecialchars($_SESSION['customer_email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="c_nid">NID / Smart Card / Passport Number</label>
                        <input type="text" id="c_nid" name="customer_nid" placeholder="Optional for BRTA ownership transfer">
                    </div>
                </div>

                <div class="form-group">
                    <label for="c_address">Billing &amp; Delivery Address in Bangladesh *</label>
                    <textarea id="c_address" name="customer_address" rows="2" required placeholder="House number, Road, Sector / Area, Police Station, City..."><?php echo htmlspecialchars($_SESSION['customer_address'] ?? ''); ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="c_comment">Special Delivery Instructions / Note</label>
                    <input type="text" id="c_comment" name="customer_comment" placeholder="e.g. Need vehicle registered under corporate company name">
                </div>
            </div>

            <!-- Section 2: 100% Institutional Banking & Payment System -->
            <div class="checkout-card">
                <div class="section-legend">
                    <span>2️⃣</span> Institutional Banking &amp; Payment Method
                </div>

                <p style="font-size: 0.98rem; color: var(--text-muted); margin-bottom: 18px;">
                    Select your preferred banking gateway below, transfer the booking token or full amount to our verified corporate account, and enter your bank reference details.
                </p>

                <!-- 4 Banking Method Radio Options -->
                <div class="payment-methods">
                    <label class="payment-option-label active">
                        <input type="radio" name="payment_method" value="Bank Transfer" checked>
                        <div>
                            <strong>🏦 Bank Wire / RTGS</strong>
                            <div style="font-size: 0.84rem; color: var(--text-muted);">City Bank &amp; BRAC Bank</div>
                        </div>
                    </label>

                    <label class="payment-option-label">
                        <input type="radio" name="payment_method" value="BEFTN / NPSB Transfer">
                        <div>
                            <strong>💳 BEFTN / NPSB Online</strong>
                            <div style="font-size: 0.84rem; color: var(--text-muted);">Inter-Bank App / Online Transfer</div>
                        </div>
                    </label>

                    <label class="payment-option-label">
                        <input type="radio" name="payment_method" value="Pay Order / Bank Draft">
                        <div>
                            <strong>📄 Pay Order / Cheque</strong>
                            <div style="font-size: 0.84rem; color: var(--text-muted);">Corporate Pay Order or DD</div>
                        </div>
                    </label>

                    <label class="payment-option-label">
                        <input type="radio" name="payment_method" value="Auto Loan / Bank EMI">
                        <div>
                            <strong>🏛️ Bank Auto Loan / EMI</strong>
                            <div style="font-size: 0.84rem; color: var(--text-muted);">Up to 70% Bank Financing</div>
                        </div>
                    </label>
                </div>

                <!-- Guide 1: Bank Wire / RTGS -->
                <div id="bank-transfer-details" class="bank-details-box">
                    <h5>🏦 Official Corporate Bank Accounts (RTGS / Wire Transfer)</h5>
                    <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 14px;">
                        Transfer the booking token (min. BDT 500,000) or full vehicle amount to either of our verified corporate accounts:
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 15px;">
                        <div class="bank-account-subcard">
                            <strong style="color: var(--primary); font-size: 1.02rem;">The City Bank Ltd</strong>
                            <table class="bank-info-table" style="margin-top: 6px;">
                                <tr><td class="label">A/C Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                                <tr><td class="label">A/C No:</td><td class="value">110-234-890123 <button type="button" class="copy-ac-btn" data-copy="110-234-890123">📋 Copy</button></td></tr>
                                <tr><td class="label">Branch:</td><td class="value">Gulshan-2 Corporate</td></tr>
                                <tr><td class="label">Routing:</td><td class="value">225272635</td></tr>
                            </table>
                        </div>

                        <div class="bank-account-subcard">
                            <strong style="color: var(--primary); font-size: 1.02rem;">BRAC Bank PLC</strong>
                            <table class="bank-info-table" style="margin-top: 6px;">
                                <tr><td class="label">A/C Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                                <tr><td class="label">A/C No:</td><td class="value">150-120-778899 <button type="button" class="copy-ac-btn" data-copy="150-120-778899">📋 Copy</button></td></tr>
                                <tr><td class="label">Branch:</td><td class="value">Gulshan Branch</td></tr>
                                <tr><td class="label">Routing:</td><td class="value">060271583</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Guide 2: BEFTN / NPSB Inter-Bank Online Transfer -->
                <div id="beftn-details" class="bank-details-box" style="display: none;">
                    <h5>💳 BEFTN / NPSB Instant Inter-Bank Transfer Accounts</h5>
                    <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 14px;">
                        Send via any Bangladeshi Bank Internet Banking or Mobile App (Citytouch, Astha, Skybanking, NexusPay) using BEFTN/NPSB:
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 15px;">
                        <div class="bank-account-subcard">
                            <strong style="color: var(--primary); font-size: 1.02rem;">Eastern Bank PLC (EBL)</strong>
                            <table class="bank-info-table" style="margin-top: 6px;">
                                <tr><td class="label">A/C Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                                <tr><td class="label">A/C No:</td><td class="value">104-106-0458912 <button type="button" class="copy-ac-btn" data-copy="104-106-0458912">📋 Copy</button></td></tr>
                                <tr><td class="label">Branch:</td><td class="value">Gulshan North</td></tr>
                                <tr><td class="label">Routing:</td><td class="value">095261729</td></tr>
                            </table>
                        </div>

                        <div class="bank-account-subcard">
                            <strong style="color: var(--primary); font-size: 1.02rem;">Dutch-Bangla Bank (DBBL)</strong>
                            <table class="bank-info-table" style="margin-top: 6px;">
                                <tr><td class="label">A/C Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                                <tr><td class="label">A/C No:</td><td class="value">116-110-0034921 <button type="button" class="copy-ac-btn" data-copy="116-110-0034921">📋 Copy</button></td></tr>
                                <tr><td class="label">Branch:</td><td class="value">Gulshan Circle-2</td></tr>
                                <tr><td class="label">Routing:</td><td class="value">090261726</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Guide 3: Pay Order / Corporate Cheque / Demand Draft -->
                <div id="payorder-details" class="bank-details-box" style="display: none;">
                    <h5>📄 Bank Pay Order / Demand Draft / Clearing Cheque</h5>
                    <p style="font-size: 0.94rem; color: var(--text-secondary); line-height: 1.7;">
                        Issue your Pay Order or Account-Payee Bank Cheque in favor of:
                    </p>
                    <div class="bank-account-subcard" style="margin-top: 10px;">
                        <table class="bank-info-table">
                            <tr><td class="label">Beneficiary Name:</td><td class="value">TOUFIQ CAR HUB BD</td></tr>
                            <tr><td class="label">Deposited Bank:</td><td class="value">The City Bank Ltd (Gulshan-2)</td></tr>
                            <tr><td class="label">Showroom Handover:</td><td class="value">Plot 14, Road 53, Gulshan-2, Dhaka</td></tr>
                        </table>
                    </div>
                </div>

                <!-- Guide 4: Auto Loan Financing -->
                <div id="autoloan-details" class="bank-details-box" style="display: none;">
                    <h5>🏛️ Institutional Auto Loan Financing (48-Hour Processing)</h5>
                    <p style="font-size: 0.94rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 10px;">
                        Finance up to <strong>70% of the vehicle price</strong> (Minimum 30% down payment) at <strong>8.5% – 10.5% p.a.</strong> for 12–60 months via our partner banks (City Bank, BRAC Bank, EBL, Prime Bank).
                    </p>
                    <p style="font-size: 0.9rem; color: var(--text-muted);">
                        Enter your preferred loan bank name and initial token transfer / sanction ID below. Our Corporate Loan Desk will contact you within 2 hours.
                    </p>
                </div>

                <!-- Unified Customer Banking Input Fields -->
                <div style="background: var(--bg-subtle); border: 1px solid var(--border-color); border-radius: 10px; padding: 20px; margin-bottom: 18px;">
                    <h5 style="color: var(--text-main); font-size: 1.05rem; font-weight: 800; margin-bottom: 14px;">
                        Your Banking Settlement &amp; Reference Details
                    </h5>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bank_name">Your Bank Name *</label>
                            <input type="text" id="bank_name" name="bank_name" required placeholder="e.g. The City Bank Ltd / BRAC Bank PLC / EBL">
                        </div>
                        <div class="form-group">
                            <label for="bank_account_no">Your Bank Account / Pay Order / Loan Ref No *</label>
                            <input type="text" id="bank_account_no" name="bank_account_no" required placeholder="e.g. 205-100-XXXXXX or PO-99812">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="transaction_id">Bank Transaction / RTGS / BEFTN / Deposit Slip ID *</label>
                        <input type="text" id="transaction_id" name="transaction_id" required placeholder="e.g. TXN-CBL-89230491 or RTGS UTR / Cheque No">
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 15px; font-size: 1.08rem; font-weight: 700;">
                    Confirm Banking Reservation &amp; Generate Invoice
                </button>
            </div>
        </div>

        <!-- Right Column: Order Summary Sidebar -->
        <div>
            <div class="order-summary-box">
                <h3 style="color: var(--text-main); font-size: 1.3rem; font-weight: 800; margin-bottom: 16px;">
                    Order &amp; Vehicle Summary
                </h3>

                <div class="summary-car-card">
                    <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>">
                    <div>
                        <h4 style="font-size: 1.08rem; color: var(--text-main); font-weight: 700; line-height: 1.25;">
                            <?php echo htmlspecialchars($car['name']); ?>
                        </h4>
                        <span class="section-pill-badge" style="font-size: 0.78rem; padding: 3px 10px; margin-top: 6px;">
                            <?php echo htmlspecialchars($car['series']); ?> · <?php echo $car['year']; ?>
                        </span>
                    </div>
                </div>

                <div class="summary-row">
                    <span>Vehicle Showroom Price:</span>
                    <strong style="color: var(--text-main);"><?php echo htmlspecialchars($car['price_bdt']); ?></strong>
                </div>

                <div class="summary-row">
                    <span>Inspection &amp; Verification:</span>
                    <span style="color: var(--primary-bright); font-weight: 700;">FREE (Included)</span>
                </div>

                <div class="summary-row">
                    <span>BRTA Registration Assistance:</span>
                    <span style="color: var(--primary-bright); font-weight: 700;">Complimentary</span>
                </div>

                <div class="summary-row total">
                    <span>Payable Vehicle Total:</span>
                    <span style="color: var(--primary);"><?php echo htmlspecialchars($car['price_bdt']); ?></span>
                </div>

                <div style="background: var(--sky-tint); border: 1px solid var(--sky-border); border-radius: 10px; padding: 14px; margin-top: 20px; font-size: 0.9rem; color: var(--text-secondary);">
                    🔒 <strong>100% Bank Safe Escrow Guarantee:</strong> All wire transfers, BEFTN &amp; Pay Orders are protected in our corporate escrow account until BRTA ownership handover.
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
