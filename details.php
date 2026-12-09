<?php
require_once __DIR__ . '/includes/db.php';

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    header("Location: index.php");
    exit;
}

// Fetch verified buyer reviews for this car
$car_reviews_stmt = $pdo->prepare("SELECT * FROM reviews WHERE (car_name LIKE :cname OR car_id = :cid) AND status = 'Approved' ORDER BY id DESC");
$car_reviews_stmt->execute([':cname' => '%' . $car['name'] . '%', ':cid' => $car['id']]);
$matching_reviews = $car_reviews_stmt->fetchAll();

$page_title = $car['name'] . ' — Specifications & Pricing';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container details-page">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php">Home</a> &rsaquo;
        <a href="index.php?series=<?php echo urlencode($car['series']); ?>#inventory"><?php echo htmlspecialchars($car['series']); ?></a> &rsaquo;
        <span><?php echo htmlspecialchars($car['name']); ?></span>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'listed'): ?>
        <div style="background: var(--success-bg); border: 1px solid var(--success-border); color: var(--success-text); padding: 14px 18px; border-radius: 10px; margin-bottom: 22px; font-weight: 600;">
            ✅ Congratulations! Your vehicle has been listed on Toufiq Car Hub BD marketplace.
        </div>
    <?php endif; ?>

    <div class="details-grid">
        <!-- Left Column: Media & Specifications -->
        <div>
            <div class="details-media-box">
                <img src="<?php echo htmlspecialchars($car['image']); ?>" 
                     alt="<?php echo htmlspecialchars($car['name']); ?>" 
                     class="main-image">
            </div>

            <!-- Vehicle Detailed Description -->
            <div class="details-card" style="margin-top: 25px;">
                <h3 style="color: var(--text-main); font-size: 1.3rem; font-weight: 800; margin-bottom: 12px;">
                    Vehicle Overview &amp; Key Highlights
                </h3>
                <p style="color: var(--text-secondary); font-size: 0.98rem; line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($car['description'])); ?>
                </p>

                <div class="inspection-box">
                    <h5 style="color: var(--text-main); font-size: 0.95rem; font-weight: 700; margin-bottom: 4px;">Showroom Inspection Certificate:</h5>
                    <p style="color: var(--text-muted); font-size: 0.86rem;">
                        This vehicle has passed our rigorous 150-point mechanical, electrical, and chassis inspection. Free from accident history, flood damage, and tampering. Genuine BRTA registration documentation guaranteed.
                    </p>
                </div>
            </div>

            <!-- Seller Information & Verification -->
            <div class="details-card" style="margin-top: 25px;">
                <h3 style="color: var(--text-main); font-size: 1.2rem; font-weight: 800; margin-bottom: 14px;">
                    Seller &amp; Verification Details
                </h3>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 50px; height: 50px; background: var(--sky-tint-strong); color: var(--primary); border: 1px solid var(--sky-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                        🏢
                    </div>
                    <div>
                        <h4 style="color: var(--text-main); font-size: 1.05rem; font-weight: 700;">
                            <?php echo htmlspecialchars($car['seller_name'] ?: 'Toufiq Car Hub Showroom'); ?>
                            <span class="verified-buyer-badge" style="margin-left: 6px; font-size: 0.72rem; padding: 2px 8px;">Verified Seller</span>
                        </h4>
                        <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 3px;">
                            📞 Contact: <?php echo htmlspecialchars($car['seller_phone'] ?: '+880 1712-345678'); ?> · Plot 14, Road 53, Gulshan-2, Dhaka
                        </p>
                    </div>
                </div>
            </div>

            <!-- Verified Owner Review Showcase (if available) -->
            <?php if (!empty($matching_reviews)): ?>
                <div class="details-card" style="margin-top: 25px; border-color: var(--sky-border);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                        <h3 style="color: var(--text-main); font-size: 1.15rem; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span>⭐</span> Verified Buyer Review &amp; Experience
                        </h3>
                        <span class="verified-buyer-badge">
                            ✓ Verified Delivery
                        </span>
                    </div>

                    <?php foreach ($matching_reviews as $m_rev): ?>
                        <div style="background: var(--sky-tint); border-radius: 10px; padding: 18px; margin-bottom: 12px; border: 1px solid var(--sky-border);">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <div style="color: #eab308; font-size: 1rem; letter-spacing: 1px;">
                                    <?php echo str_repeat('★', $m_rev['rating']); ?>
                                </div>
                                <small style="color: var(--primary); font-weight: 700;">Showroom Verified Purchase</small>
                            </div>
                            <p style="font-size: 0.92rem; color: var(--text-secondary); line-height: 1.6; font-style: italic; margin-bottom: 12px;">
                                "<?php echo htmlspecialchars($m_rev['review_text']); ?>"
                            </p>
                            <div style="border-top: 1px solid var(--sky-border); padding-top: 10px; margin-top: 10px;">
                                <strong style="font-size: 0.94rem; color: var(--text-main);"><?php echo htmlspecialchars($m_rev['customer_name']); ?></strong>
                                <span style="font-size: 0.78rem; color: var(--text-muted); display: block;"><?php echo htmlspecialchars($m_rev['customer_designation']); ?> · <?php echo htmlspecialchars($m_rev['customer_location']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Pricing, Specs Table, Financing & CTAs -->
        <div>
            <div class="details-card">
                <div class="details-header">
                    <span class="section-pill-badge" style="font-size: 0.78rem; padding: 4px 12px;">
                        <?php echo htmlspecialchars($car['series']); ?> · Model Year <?php echo $car['year']; ?>
                    </span>
                    <h1 style="margin-top: 10px;"><?php echo htmlspecialchars($car['name']); ?></h1>
                    <div class="details-price-tag">
                        <span class="currency">BDT</span> <?php echo htmlspecialchars(trim(str_ireplace(['BDT', '৳'], '', $car['price_bdt']))); ?>
                        <span style="font-size: 0.88rem; color: var(--text-muted); font-weight: 500;">(Showroom Asking Price)</span>
                    </div>
                </div>

                <!-- Full Specifications Table -->
                <table class="specs-table">
                    <tr>
                        <th>Brand / Make</th>
                        <td><?php echo htmlspecialchars($car['brand']); ?></td>
                    </tr>
                    <tr>
                        <th>Model Name</th>
                        <td><?php echo htmlspecialchars($car['name']); ?></td>
                    </tr>
                    <tr>
                        <th>Series / Category</th>
                        <td><?php echo htmlspecialchars($car['series']); ?></td>
                    </tr>
                    <tr>
                        <th>Model Year</th>
                        <td><?php echo $car['year']; ?></td>
                    </tr>
                    <tr>
                        <th>Engine &amp; Powertrain</th>
                        <td><?php echo htmlspecialchars($car['engine']); ?></td>
                    </tr>
                    <tr>
                        <th>Fuel Type</th>
                        <td><?php echo htmlspecialchars($car['fuel']); ?></td>
                    </tr>
                    <tr>
                        <th>Transmission</th>
                        <td><?php echo htmlspecialchars($car['transmission']); ?></td>
                    </tr>
                    <tr>
                        <th>Odometer / Mileage</th>
                        <td><?php echo htmlspecialchars($car['mileage']); ?></td>
                    </tr>
                    <tr>
                        <th>Exterior Color</th>
                        <td><?php echo htmlspecialchars($car['color']); ?></td>
                    </tr>
                    <tr>
                        <th>Stock Status</th>
                        <td>
                            <span style="color: var(--primary-bright); font-weight: 700;">● <?php echo htmlspecialchars($car['status']); ?> in Gulshan Showroom</span>
                        </td>
                    </tr>
                </table>

                <!-- Action Buttons -->
                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 25px;">
                    <a href="buy.php?id=<?php echo $car['id']; ?>" class="btn-buy" style="font-size: 1.05rem; padding: 14px;">
                        Proceed to Purchase / Reserve Vehicle &rarr;
                    </a>
                    <button type="button" class="btn-details open-test-drive-modal" data-vehicle="<?php echo htmlspecialchars($car['name']); ?>" style="padding: 13px; font-size: 0.95rem; cursor: pointer;">
                        🗓️ Schedule A Showroom Test Drive
                    </button>
                </div>

                <!-- Bank Loan & Monthly EMI Calculator Widget -->
                <div class="emi-widget">
                    <h4>🏦 Auto Loan &amp; Bank EMI Calculator</h4>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 12px;">
                        Estimate your monthly installment with City Bank, BRAC Bank or EBL:
                    </p>

                    <input type="hidden" id="emi-car-price" value="<?php echo $car['price_number']; ?>">

                    <div style="margin-bottom: 10px;">
                        <div style="display:flex; justify-content:space-between; font-size: 0.82rem; font-weight: 600; color: var(--text-secondary);">
                            <span>Down Payment (%):</span>
                            <span id="down-payment-label">30%</span>
                        </div>
                        <input type="range" id="emi-down-payment" min="20" max="60" value="30" step="5" style="width: 100%; accent-color: var(--primary-bright);" oninput="document.getElementById('down-payment-label').textContent = this.value + '%'">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                        <div>
                            <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-secondary);">Tenure (Months):</label>
                            <select id="emi-tenure" style="width: 100%; padding: 6px 8px; border-radius: 6px; border: 1px solid var(--border-color); background: var(--bg-input); color: var(--text-main); font-size: 0.85rem;">
                                <option value="24">24 Months (2 Yrs)</option>
                                <option value="36">36 Months (3 Yrs)</option>
                                <option value="48">48 Months (4 Yrs)</option>
                                <option value="60" selected>60 Months (5 Yrs)</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size: 0.8rem; font-weight: 600; color: var(--text-secondary);">Bank Interest (%):</label>
                            <input type="number" id="emi-interest" value="9.5" step="0.5" min="6" max="15" style="width: 100%; padding: 6px 8px; border-radius: 6px; border: 1px solid var(--border-color); background: var(--bg-input); color: var(--text-main); font-size: 0.85rem;">
                        </div>
                    </div>

                    <div class="emi-result-box">
                        <div style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Estimated Monthly EMI</div>
                        <div class="emi-amount" id="emi-monthly-output">Calculating...</div>
                        <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 4px;">
                            Financed Loan Amount: <strong id="emi-loan-output" style="color: var(--text-main);">BDT 0</strong>
                        </div>
                    </div>
                </div>

                <!-- Assistance box -->
                <div style="font-size: 0.85rem; color: var(--text-muted); text-align: center; border-top: 1px solid var(--border-color); padding-top: 15px;">
                    Need assistance or custom pricing inquiry?<br>
                    <strong>Call our Senior Sales Executive:</strong> <a href="tel:+8801712345678" style="color: var(--primary-bright); font-weight: 700;">+880 1712-345678</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
