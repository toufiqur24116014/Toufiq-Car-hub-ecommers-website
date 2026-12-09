<?php
require_once __DIR__ . '/includes/db.php';

$page_title = 'Sell Your Car — List Your Automobile on Toufiq Car Hub BD';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand        = trim($_POST['brand'] ?? 'BMW');
    $name         = trim($_POST['name'] ?? '');
    $series       = trim($_POST['series'] ?? '3 Series');
    $year         = intval($_POST['year'] ?? date('Y'));
    $price_raw    = floatval($_POST['price_number'] ?? 0);
    $price_bdt    = trim($_POST['price_bdt'] ?? '');
    $engine       = trim($_POST['engine'] ?? '');
    $fuel         = trim($_POST['fuel'] ?? 'Octane');
    $transmission = trim($_POST['transmission'] ?? 'Automatic');
    $mileage      = trim($_POST['mileage'] ?? 'Brand New');
    $color        = trim($_POST['color'] ?? 'Black');
    $description  = trim($_POST['description'] ?? '');

    // Seller & Banking Information
    $seller_name  = trim($_POST['seller_name'] ?? '');
    $seller_phone = trim($_POST['seller_phone'] ?? '');
    $bank_name    = trim($_POST['bank_name'] ?? '');
    $bank_acc_name= trim($_POST['bank_acc_name'] ?? '');
    $bank_acc_no  = trim($_POST['bank_acc_no'] ?? '');
    $bank_branch  = trim($_POST['bank_branch'] ?? '');

    $seller_bank_info = "Bank: $bank_name | A/C: $bank_acc_no ($bank_acc_name) | Branch: $bank_branch";

    // Handle Photo (Upload OR URL)
    $image_url = '';
    $uploads_dir = __DIR__ . '/uploads';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0777, true);
    }

    if (isset($_FILES['car_image_file']) && $_FILES['car_image_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['car_image_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['car_image_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($file_ext, $allowed, true) && @getimagesize($file_tmp) !== false) {
            $unique_name = 'car_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $dest = $uploads_dir . '/' . $unique_name;
            if (move_uploaded_file($file_tmp, $dest)) {
                $image_url = 'uploads/' . $unique_name;
            }
        } else {
            $error = 'Invalid image file uploaded. Please use a genuine JPG, PNG, or WebP image.';
        }
    }

    if (empty($error) && empty($image_url) && !empty($_POST['image_url'])) {
        $candidate = trim($_POST['image_url']);
        if (filter_var($candidate, FILTER_VALIDATE_URL)) {
            $image_url = $candidate;
        } else {
            $error = 'Please enter a valid photo URL starting with https:// or upload a photo file.';
        }
    }

    // Unique local fallback photo if none provided
    if (empty($error) && empty($image_url)) {
        $image_url = 'car_photos/06_BMW_520i_Luxury_Line.jpg';
    }

    // Format English BDT price display if empty
    if (empty($price_bdt) && $price_raw > 0) {
        $price_bdt = 'BDT ' . number_format($price_raw, 0, '.', ',');
    }

    // Enforce unique photo check on external URLs
    $isLocalFile = str_starts_with($image_url, 'uploads/') || str_starts_with($image_url, 'car_photos/');
    if (empty($error) && !$isLocalFile) {
        $checkImg = $pdo->prepare("SELECT COUNT(*) FROM cars WHERE image = ?");
        $checkImg->execute([$image_url]);
        if ($checkImg->fetchColumn() > 0) {
            $image_url .= (str_contains($image_url, '?') ? '&' : '?') . 'uid=' . uniqid();
        }
    }

    if (empty($error) && (empty($name) || empty($seller_name) || empty($seller_phone) || $price_raw <= 0)) {
        $error = 'Please fill in the required vehicle model name, asking price, and your contact phone number.';
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO cars 
                (brand, name, series, price_bdt, price_number, year, engine, fuel, transmission, mileage, color, image, description, seller_name, seller_phone, seller_bank_info, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Available')");

            $stmt->execute([
                $brand, $name, $series, $price_bdt, $price_raw, $year,
                $engine, $fuel, $transmission, $mileage, $color, $image_url,
                $description, $seller_name, $seller_phone, $seller_bank_info
            ]);

            $new_id = $pdo->lastInsertId();
            header("Location: details.php?id=" . $new_id . "&msg=listed");
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to submit vehicle listing: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 35px 0 60px;">
    <div class="breadcrumb">
        <a href="index.php">Home</a> &rsaquo;
        <span>Sell Your Automobile</span>
    </div>

    <div style="max-width: 860px; margin: 0 auto;">
        <div style="background: linear-gradient(135deg, #0369a1 0%, #0284c7 50%, #0ea5e9 100%); color: #ffffff; padding: 32px; border-radius: 14px; margin-bottom: 30px; box-shadow: 0 10px 28px rgba(2,132,199,0.22);">
            <span style="color: #bae6fd; font-weight: 800; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">Marketplace Consignment &amp; Sale</span>
            <h1 style="font-size: 2.1rem; font-weight: 800; margin: 8px 0; color: #ffffff;">Post Your Car For Sale</h1>
            <p style="color: #e0f2fe; font-size: 0.95rem;">
                Sell your vehicle to verified buyers across Dhaka. Our showroom handles buyer screening, documentation, and transfers payout directly into your bank account.
            </p>
        </div>

        <?php if (!empty($error)): ?>
            <div style="background: var(--danger-bg); border: 1px solid var(--danger-border); color: var(--danger-text); padding: 14px 18px; border-radius: 8px; margin-bottom: 24px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="sell.php" method="POST" enctype="multipart/form-data" class="checkout-card" style="padding: 35px;">
            <!-- Section 1: Vehicle Specifications -->
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 24px;">
                <h3 style="color: var(--text-main); font-size: 1.25rem; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <span>🏎️</span> 1. Vehicle Details &amp; Specifications
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_brand">Make / Brand *</label>
                        <select id="car_brand" name="brand" required>
                            <option value="BMW" selected>BMW</option>
                            <option value="Mercedes-Benz">Mercedes-Benz</option>
                            <option value="Audi">Audi</option>
                            <option value="Porsche">Porsche</option>
                            <option value="Toyota">Toyota (Harrier / Crown)</option>
                            <option value="Land Rover">Land Rover / Range Rover</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="car_series">Category / Series *</label>
                        <select id="car_series" name="series" required>
                            <option value="3 Series">3 Series (Compact Executive)</option>
                            <option value="5 Series">5 Series (Business Saloon)</option>
                            <option value="7 Series">7 Series (Flagship Luxury)</option>
                            <option value="X Series">X Series (SUV / SAV)</option>
                            <option value="M Power">M Power &amp; Performance / EV</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_name">Full Model Name *</label>
                        <input type="text" id="car_name" name="name" required placeholder="e.g. BMW 530e M Sport or BMW X5 xDrive40i">
                    </div>

                    <div class="form-group">
                        <label for="car_year">Model Year *</label>
                        <input type="number" id="car_year" name="year" min="2000" max="2027" value="2022" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_price_number">Asking Price (BDT Numbers Only) *</label>
                        <input type="number" id="car_price_number" name="price_number" required placeholder="e.g. 8500000" oninput="updatePriceBDT(this.value)">
                    </div>

                    <div class="form-group">
                        <label for="car_price_bdt">Formatted Price Display</label>
                        <input type="text" id="car_price_bdt" name="price_bdt" placeholder="e.g. BDT 8,500,000">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_engine">Engine &amp; Horsepower *</label>
                        <input type="text" id="car_engine" name="engine" required placeholder="e.g. 2.0L TwinPower Turbo 258 HP">
                    </div>

                    <div class="form-group">
                        <label for="car_mileage">Odometer Mileage *</label>
                        <input type="text" id="car_mileage" name="mileage" required placeholder="e.g. 14,000 km or Brand New">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_fuel">Fuel Type *</label>
                        <select id="car_fuel" name="fuel">
                            <option value="Octane" selected>Octane</option>
                            <option value="Hybrid / Octane">Plug-in Hybrid (PHEV)</option>
                            <option value="100% Electric">100% Electric (EV)</option>
                            <option value="Diesel">Diesel</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="car_transmission">Transmission *</label>
                        <input type="text" id="car_transmission" name="transmission" value="8-Speed Steptronic Automatic" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="car_color">Exterior Color *</label>
                    <input type="text" id="car_color" name="color" placeholder="e.g. Alpine White / Black Sapphire" value="Alpine White">
                </div>

                <div class="form-group">
                    <label for="car_desc">Vehicle Features &amp; Condition Details</label>
                    <textarea id="car_desc" name="description" rows="3" placeholder="Describe options (sunroof, Harman Kardon, service history, accident status)..."></textarea>
                </div>
            </div>

            <!-- Section 2: Unique Car Image -->
            <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 24px;">
                <h3 style="color: var(--text-main); font-size: 1.25rem; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <span>📸</span> 2. Unique Vehicle Photography
                </h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">
                    Every car on our marketplace must feature its own unique photo. You can upload an image file or provide a high-resolution URL.
                </p>

                <div class="form-row">
                    <div class="form-group">
                        <label for="car_image_file">Upload Car Photo (JPG, PNG, WebP)</label>
                        <input type="file" id="car_image_file" name="car_image_file" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label for="image_url">OR Enter High-Resolution Image URL</label>
                        <input type="url" id="image_url" name="image_url" placeholder="https://images.unsplash.com/...">
                    </div>
                </div>
            </div>

            <!-- Section 3: Seller Contact & Banking Payout System -->
            <div style="margin-bottom: 24px;">
                <h3 style="color: var(--text-main); font-size: 1.25rem; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <span>🏦</span> 3. Seller Contact &amp; Banking Payout Information
                </h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">
                    When your car is sold through Toufiq Car Hub, funds will be directly wired into this bank account:
                </p>

                <div class="form-row">
                    <div class="form-group">
                        <label for="seller_name">Seller Full Name / Company Name *</label>
                        <input type="text" id="seller_name" name="seller_name" required placeholder="e.g. Toufiq Ahmed">
                    </div>

                    <div class="form-group">
                        <label for="seller_phone">Seller Contact Phone Number *</label>
                        <input type="tel" id="seller_phone" name="seller_phone" required placeholder="01712-XXXXXX">
                    </div>
                </div>

                <div class="bank-details-box" style="margin-top: 15px;">
                    <h4 style="color: var(--primary); font-size: 1rem; font-weight: 700; margin-bottom: 12px;">
                        Seller Bank Account Details (For Sale Proceeds Transfer)
                    </h4>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bank_name">Bank Name in Bangladesh *</label>
                            <input type="text" id="bank_name" name="bank_name" required placeholder="e.g. The City Bank Ltd / BRAC Bank PLC">
                        </div>

                        <div class="form-group">
                            <label for="bank_acc_name">Account Holder Name *</label>
                            <input type="text" id="bank_acc_name" name="bank_acc_name" required placeholder="Must match your official NID">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="bank_acc_no">Bank Account Number *</label>
                            <input type="text" id="bank_acc_no" name="bank_acc_no" required placeholder="e.g. 110-234-890123">
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="bank_branch">Branch Name &amp; Routing Number</label>
                            <input type="text" id="bank_branch" name="bank_branch" placeholder="e.g. Gulshan Branch (Routing: 225272635)">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 15px; font-size: 1.1rem; font-weight: 700;">
                🚀 List My Car On Marketplace Now
            </button>
        </form>
    </div>
</div>

<script>
function updatePriceBDT(val) {
    const num = parseFloat(val);
    const bdtInput = document.getElementById('car_price_bdt');
    if (!bdtInput || isNaN(num) || num <= 0) return;
    bdtInput.value = 'BDT ' + Math.round(num).toLocaleString('en-US');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
