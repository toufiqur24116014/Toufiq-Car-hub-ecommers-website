<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/customer_auth.php';

$page_title = 'Premier BMW & Automobile Marketplace in Bangladesh';

// Read query filters safely
$selected_series = isset($_GET['series']) ? trim($_GET['series']) : '';
$search          = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort            = isset($_GET['sort']) ? trim($_GET['sort']) : '';

// Calculate counts per series
$series_counts = [
    'All'      => $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn(),
    '3 Series' => $pdo->query("SELECT COUNT(*) FROM cars WHERE series='3 Series'")->fetchColumn(),
    '5 Series' => $pdo->query("SELECT COUNT(*) FROM cars WHERE series='5 Series'")->fetchColumn(),
    '7 Series' => $pdo->query("SELECT COUNT(*) FROM cars WHERE series='7 Series'")->fetchColumn(),
    'X Series' => $pdo->query("SELECT COUNT(*) FROM cars WHERE series='X Series'")->fetchColumn(),
    'M Power'  => $pdo->query("SELECT COUNT(*) FROM cars WHERE series='M Power'")->fetchColumn(),
];

// Query cars
$sql = "SELECT * FROM cars WHERE 1=1";
$params = [];

if (!empty($selected_series) && $selected_series !== 'All') {
    $sql .= " AND series = :series";
    $params[':series'] = $selected_series;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE :search OR engine LIKE :search OR fuel LIKE :search OR description LIKE :search OR color LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

$orderBy = match ($sort) {
    'price_asc'  => 'price_number ASC, id ASC',
    'price_desc' => 'price_number DESC, id ASC',
    'year_desc'  => 'year DESC, id ASC',
    default      => 'id ASC',
};

$sql .= " ORDER BY " . $orderBy;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Query approved customer reviews for testimonials
$reviews = $pdo->query("SELECT * FROM reviews WHERE status = 'Approved' ORDER BY id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Full-Screen Hero Section -->
<header class="hero">
    <div class="container">
        <span class="hero-badge">✦ Official Automobile Marketplace · Dhaka, BD</span>
        <h2>Experience <span class="highlight">Pure Driving Luxury</span> &amp; Performance</h2>
        <p>Explore Bangladesh's premier collection of certified BMW sedans, executive limousines, SAVs, and track-engineered M Power machines with official banking financing.</p>

        <form action="index.php#inventory" method="GET" class="hero-search-box">
            <input type="text" name="search" id="live-search-input" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search model, series, color (e.g. M340i, X5, 730Li, Electric)...">
            <select name="series" onchange="this.form.submit()">
                <option value="All">All Series</option>
                <option value="3 Series" <?php echo $selected_series === '3 Series' ? 'selected' : ''; ?>>3 Series (Executive Sedan)</option>
                <option value="5 Series" <?php echo $selected_series === '5 Series' ? 'selected' : ''; ?>>5 Series (Business Saloon)</option>
                <option value="7 Series" <?php echo $selected_series === '7 Series' ? 'selected' : ''; ?>>7 Series (Flagship Limousine)</option>
                <option value="X Series" <?php echo $selected_series === 'X Series' ? 'selected' : ''; ?>>X Series (Luxury SAV / SUV)</option>
                <option value="M Power" <?php echo $selected_series === 'M Power' ? 'selected' : ''; ?>>M Power &amp; Electric Performance</option>
            </select>
            <button type="submit">Find Vehicle</button>
        </form>

        <!-- Quick User-Friendly Navigation Shortcuts -->
        <div class="hero-quick-actions">
            <a href="#inventory" class="quick-action-pill">🏎️ Browse All <?php echo $series_counts['All']; ?> Cars</a>
            <a href="#test-drive-modal" class="quick-action-pill open-test-drive-modal" data-vehicle="BMW 3 Series / 5 Series / X Series">🗓️ Book Free Test Drive</a>
            <a href="sell.php" class="quick-action-pill">➕ Sell Your Car</a>
            <a href="#banking-info" class="quick-action-pill">🏦 Banking &amp; Auto Loan</a>
            <a href="#reviews" class="quick-action-pill">⭐ Buyer Reviews</a>
        </div>
    </div>
</header>

<!-- Highlights Feature Bar -->
<section class="highlights-bar">
    <div class="container">
        <div class="highlights-grid">
            <div class="highlight-item">
                <div class="highlight-icon">🏎️</div>
                <div class="highlight-text">
                    <h4>25+ Certified Vehicles</h4>
                    <p>150-point diagnostic inspection</p>
                </div>
            </div>
            <div class="highlight-item">
                <div class="highlight-icon">🏦</div>
                <div class="highlight-text">
                    <h4>Official Bank Financing</h4>
                    <p>City Bank, BRAC Bank &amp; EBL loans</p>
                </div>
            </div>
            <div class="highlight-item">
                <div class="highlight-icon">🛡️</div>
                <div class="highlight-text">
                    <h4>Verified Ownership</h4>
                    <p>100% genuine BRTA registration</p>
                </div>
            </div>
            <div class="highlight-item">
                <div class="highlight-icon">📍</div>
                <div class="highlight-text">
                    <h4>Gulshan-2 Showroom</h4>
                    <p>Physical test-drives &amp; delivery</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Inventory & Filter Section -->
<main class="container" id="inventory">
    <div class="filter-section">
        <div class="filter-header">
            <div class="filter-title">
                <h3>Browse Showroom Fleet</h3>
                <p id="results-count">Displaying <?php echo count($cars); ?> premium automobile listings</p>
            </div>

            <div class="fleet-toolbar">
                <label for="sort-select" style="font-weight: 700; font-size: 0.96rem; color: var(--text-secondary);">Sort By:</label>
                <select id="sort-select" class="sort-select" aria-label="Sort vehicles">
                    <option value="default" <?php echo $sort === '' || $sort === 'default' ? 'selected' : ''; ?>>Featured Order</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="year_desc" <?php echo $sort === 'year_desc' ? 'selected' : ''; ?>>Newest Model Year</option>
                </select>
                <button type="button" id="reset-filters-btn" class="btn-secondary" style="padding: 9px 15px; font-size: 0.92rem;">
                    ↺ Show All
                </button>
            </div>
        </div>

        <!-- Series Pills / Filter Tabs -->
        <div class="series-pills">
            <a href="index.php#inventory" 
               class="series-pill <?php echo (empty($selected_series) || $selected_series === 'All') ? 'active' : ''; ?>" 
               data-series="" data-ajax="true">
                All Series <span class="count"><?php echo $series_counts['All']; ?></span>
            </a>
            <a href="index.php?series=3+Series#inventory" 
               class="series-pill <?php echo $selected_series === '3 Series' ? 'active' : ''; ?>" 
               data-series="3 Series" data-ajax="true">
                3 Series <span class="count"><?php echo $series_counts['3 Series']; ?></span>
            </a>
            <a href="index.php?series=5+Series#inventory" 
               class="series-pill <?php echo $selected_series === '5 Series' ? 'active' : ''; ?>" 
               data-series="5 Series" data-ajax="true">
                5 Series <span class="count"><?php echo $series_counts['5 Series']; ?></span>
            </a>
            <a href="index.php?series=7+Series#inventory" 
               class="series-pill <?php echo $selected_series === '7 Series' ? 'active' : ''; ?>" 
               data-series="7 Series" data-ajax="true">
                7 Series <span class="count"><?php echo $series_counts['7 Series']; ?></span>
            </a>
            <a href="index.php?series=X+Series#inventory" 
               class="series-pill <?php echo $selected_series === 'X Series' ? 'active' : ''; ?>" 
               data-series="X Series" data-ajax="true">
                X Series (SUVs) <span class="count"><?php echo $series_counts['X Series']; ?></span>
            </a>
            <a href="index.php?series=M+Power#inventory" 
               class="series-pill <?php echo $selected_series === 'M Power' ? 'active' : ''; ?>" 
               data-series="M Power" data-ajax="true">
                M Power / EV <span class="count"><?php echo $series_counts['M Power']; ?></span>
            </a>
        </div>

        <!-- Vehicle Grid -->
        <div class="cars-grid" id="cars-grid-container">
            <?php if (empty($cars)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 70px 20px; background: var(--bg-card); border-radius: 16px; border: 1.5px solid var(--border-color);">
                    <h3 style="color: var(--text-main); margin-bottom: 10px; font-size: 1.65rem;">No vehicles found</h3>
                    <p style="color: var(--text-muted); margin-bottom: 24px; font-size: 1.05rem;">No match for "<?php echo htmlspecialchars($search); ?>". Try adjusting your filter.</p>
                    <a href="index.php#inventory" class="btn-primary">View All Vehicles</a>
                </div>
            <?php else: ?>
                <?php foreach ($cars as $car): 
                    $clean_price = trim(str_ireplace(['BDT', '৳'], '', $car['price_bdt']));
                ?>
                    <div class="car-card">
                        <div class="car-image-box">
                            <img src="<?php echo htmlspecialchars($car['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($car['name']); ?>" 
                                 loading="lazy">
                            <span class="badge-series"><?php echo htmlspecialchars($car['series']); ?></span>
                            <span class="badge-year"><?php echo htmlspecialchars($car['year']); ?></span>
                            <span class="badge-fuel"><?php echo htmlspecialchars($car['fuel']); ?></span>
                        </div>

                        <div class="car-content">
                            <h3 class="car-title"><?php echo htmlspecialchars($car['name']); ?></h3>
                            
                            <div class="car-price-row">
                                <div class="car-price">
                                    <span class="currency">BDT</span> <?php echo htmlspecialchars($clean_price); ?>
                                </div>
                                <span class="emi-tag">Bank EMI Available</span>
                            </div>

                            <div class="car-specs-grid">
                                <div class="spec-item" title="<?php echo htmlspecialchars($car['engine']); ?>">
                                    ⚙️ <strong>Eng:</strong> <?php echo htmlspecialchars(mb_strimwidth($car['engine'], 0, 18, '...')); ?>
                                </div>
                                <div class="spec-item">
                                    🛣️ <strong>Odo:</strong> <?php echo htmlspecialchars($car['mileage']); ?>
                                </div>
                                <div class="spec-item" title="<?php echo htmlspecialchars($car['transmission']); ?>">
                                    🕹️ <strong>Trans:</strong> <?php echo htmlspecialchars(mb_strimwidth($car['transmission'], 0, 14, '...')); ?>
                                </div>
                                <div class="spec-item">
                                    🎨 <strong>Color:</strong> <?php echo htmlspecialchars(mb_strimwidth($car['color'], 0, 14, '...')); ?>
                                </div>
                            </div>

                            <div class="card-actions">
                                <a href="buy.php?id=<?php echo $car['id']; ?>" class="btn-buy">
                                    Reserve Vehicle &rarr;
                                </a>
                                <a href="details.php?id=<?php echo $car['id']; ?>" class="btn-details">
                                    Explore Specs
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Verified Customer Reviews & Testimonials Section -->
<section class="container" id="reviews" style="margin-bottom: 65px;">
    <div class="section-card-box">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px; margin-bottom: 35px; border-bottom: 1.5px solid var(--sky-border); padding-bottom: 25px;">
            <div style="max-width: 740px;">
                <span class="section-pill-badge">
                    ⭐ Verified Buyer Experiences &amp; Stories
                </span>
                <h3 style="color: var(--text-main); font-size: 2.25rem; font-weight: 800; margin-top: 12px; line-height: 1.2;">
                    সম্মানিত ক্রেতাদের রিভিউ ও গাড়ি কেনার অভিজ্ঞতা
                </h3>
                <p style="color: var(--text-muted); font-size: 1.06rem; margin-top: 8px; line-height: 1.65;">
                    ব্যাংকিং ওয়্যার ট্রান্সফার ও শোরুম টেস্ট ড্রাইভের মাধ্যমে Toufiq Car Hub BD থেকে গাড়ি নেওয়া বিশিষ্ট ব্যক্তিত্বদের বাস্তব অভিজ্ঞতা ও মূল্যায়ন।
                </p>
            </div>
            <div>
                <?php if (is_customer_logged_in()): ?>
                    <a href="#review-modal" class="btn-primary open-review-modal" style="padding: 14px 28px; font-size: 1.02rem;">
                        <span>✍️</span> আপনার রিভিউ দিন
                    </a>
                <?php else: ?>
                    <a href="customer_login.php?reason=review&redirect=index.php%23reviews" class="btn-primary" style="padding: 14px 28px; font-size: 1.02rem;">
                        <span>🔒</span> রিভিউ দিতে লগইন করুন
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reviews Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 26px;">
            <?php foreach ($reviews as $rev): ?>
                <div class="review-card">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <div style="color: #eab308; font-size: 1.25rem; letter-spacing: 2px;">
                                <?php echo str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']); ?>
                            </div>
                            <?php if ($rev['verified_purchase']): ?>
                                <span class="verified-buyer-badge">
                                    <span>✓</span> Verified Buyer
                                </span>
                            <?php endif; ?>
                        </div>

                        <p style="color: var(--text-secondary); font-size: 1.04rem; line-height: 1.75; margin-bottom: 20px; font-style: italic;">
                            "<?php echo htmlspecialchars($rev['review_text']); ?>"
                        </p>
                    </div>

                    <div>
                        <div class="review-vehicle-tag">
                            <span>🏎️</span>
                            <span><strong>Vehicle:</strong> <?php echo htmlspecialchars($rev['car_name']); ?></span>
                        </div>

                        <div style="border-top: 1px solid var(--border-color); padding-top: 14px;">
                            <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin: 0; line-height: 1.25;">
                                <?php echo htmlspecialchars($rev['customer_name']); ?>
                            </h4>
                            <span style="font-size: 0.92rem; color: var(--text-muted); display: block; margin-top: 3px;">
                                <?php echo htmlspecialchars($rev['customer_designation']); ?>
                            </span>
                            <small style="font-size: 0.88rem; color: var(--primary-bright); font-weight: 700; display: inline-block; margin-top: 4px;">
                                📍 <?php echo htmlspecialchars($rev['customer_location']); ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Full-Width Sell Your Car Promotional CTA Section -->
<section class="sell-cta-banner">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 28px;">
        <div style="max-width: 720px;">
            <span style="color: #bae6fd; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.95rem;">Consignment &amp; Trade-In</span>
            <h3 style="font-size: 2.35rem; font-weight: 800; margin: 10px 0 14px; line-height: 1.2; color: #ffffff;">Want to Sell Your Automobile?</h3>
            <p style="color: #e0f2fe; font-size: 1.12rem; line-height: 1.65;">
                List your vehicle on Toufiq Car Hub BD marketplace. Reach thousands of verified buyers in Dhaka. Provide your bank account details and receive direct wire transfer payout upon sale.
            </p>
        </div>
        <div>
            <a href="sell.php" class="sell-cta-btn">
                <span>➕</span> Post Your Car For Sale
            </a>
        </div>
    </div>
</section>

<!-- Official Banking & Auto Financing Guide Section -->
<section class="container" id="banking-info" style="margin-bottom: 70px;">
    <div class="section-card-box">
        <div style="text-align: center; max-width: 760px; margin: 0 auto 38px;">
            <span class="section-pill-badge">Institutional Banking Partnerships</span>
            <h3 style="color: var(--text-main); font-size: 2.15rem; font-weight: 800; margin-top: 12px;">Direct Bank Wire, RTGS &amp; Auto Loan Facilities</h3>
            <p style="color: var(--text-muted); font-size: 1.05rem; margin-top: 8px;">
                All transactions are settled through institutional banking channels. Click <strong>Copy</strong> next to any account number for quick transfers.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(330px, 1fr)); gap: 26px;">
            <!-- Bank 1: The City Bank Ltd -->
            <div class="bank-partner-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 14px; gap: 8px; flex-wrap: wrap;">
                    <h4 style="color: var(--primary); font-size: 1.28rem; font-weight: 800;">The City Bank Ltd</h4>
                    <span class="section-pill-badge" style="font-size: 0.78rem; padding: 4px 12px;">Primary Dealership A/C</span>
                </div>
                <table class="bank-info-table">
                    <tr><td class="label">Account Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                    <tr>
                        <td class="label">Account Number:</td>
                        <td class="value">
                            110-234-890123
                            <button type="button" class="copy-ac-btn" data-copy="110-234-890123">📋 Copy</button>
                        </td>
                    </tr>
                    <tr><td class="label">Branch Name:</td><td class="value">Gulshan-2 Corporate Branch</td></tr>
                    <tr><td class="label">Routing Number:</td><td class="value">225272635</td></tr>
                    <tr><td class="label">SWIFT Code:</td><td class="value">CIBLBDDH</td></tr>
                </table>
            </div>

            <!-- Bank 2: BRAC Bank PLC -->
            <div class="bank-partner-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 14px; gap: 8px; flex-wrap: wrap;">
                    <h4 style="color: var(--primary); font-size: 1.28rem; font-weight: 800;">BRAC Bank PLC</h4>
                    <span class="section-pill-badge" style="font-size: 0.78rem; padding: 4px 12px;">RTGS &amp; Wire Transfer</span>
                </div>
                <table class="bank-info-table">
                    <tr><td class="label">Account Name:</td><td class="value">Toufiq Car Hub BD</td></tr>
                    <tr>
                        <td class="label">Account Number:</td>
                        <td class="value">
                            150-120-778899
                            <button type="button" class="copy-ac-btn" data-copy="150-120-778899">📋 Copy</button>
                        </td>
                    </tr>
                    <tr><td class="label">Branch Name:</td><td class="value">Gulshan Branch, Dhaka</td></tr>
                    <tr><td class="label">Routing Number:</td><td class="value">060271583</td></tr>
                    <tr><td class="label">SWIFT Code:</td><td class="value">BRAKBDDH</td></tr>
                </table>
            </div>

            <!-- Bank 3: Auto Loan Financing Info -->
            <div class="bank-partner-card" style="background: var(--bg-card);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 14px; gap: 8px; flex-wrap: wrap;">
                    <h4 style="color: var(--primary); font-size: 1.28rem; font-weight: 800;">Auto Loan &amp; EMI Facility</h4>
                    <span class="section-pill-badge" style="font-size: 0.78rem; padding: 4px 12px;">Up to 70% Loan</span>
                </div>
                <p style="font-size: 0.98rem; color: var(--text-muted); margin-bottom: 12px;">
                    Fast-track 48-hour approvals through our dealership corporate relationship managers.
                </p>
                <ul style="font-size: 0.96rem; color: var(--text-secondary); padding-left: 20px; line-height: 1.8;">
                    <li><strong>Interest Rate:</strong> 8.5% – 10.5% p.a.</li>
                    <li><strong>Tenure:</strong> 12 to 60 Months (Flexible)</li>
                    <li><strong>Down Payment:</strong> Minimum 30%</li>
                    <li><strong>Bank Partners:</strong> City Bank, BRAC Bank, EBL</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
