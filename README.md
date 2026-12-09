# Toufiq Car Hub BD — Luxury Automobile Marketplace & Showroom

A complete, dynamic, database-driven automobile marketplace web application built with **PHP 8.2**, **SQLite (PDO)**, **Semantic HTML5**, **Responsive CSS3 Grid**, and **JavaScript (Fetch API)**.

---

## 🚀 Quick Start in VS Code (No XAMPP Required!)

You can run this project in **VS Code** with zero configuration:

### Method 1: VS Code Integrated Terminal (Recommended)
1. Open the project folder `toufiq-car-hub-bd` in **VS Code** (`File` &rarr; `Open Folder...`).
2. Open the built-in terminal in VS Code (`Terminal` &rarr; `New Terminal` or press `Ctrl + \``).
3. Run the following command:
   ```bash
   php -S localhost:8000
   ```
4. Open your web browser and navigate to:
   ```
   http://localhost:8000
   ```

### Method 2: Double-Click Batch File
- Simply double-click [`run_server.bat`](file:///c:/Users/HP/OneDrive/Documents/Desktop/toufiq-car-hub-bd/run_server.bat).
- It will automatically launch the PHP server on port `8000` and open your default browser.

---

## 🔐 Admin Portal Credentials

- **Admin Login URL**: `http://localhost:8000/admin/login.php`
- **Username**: `admin`
- **Password**: `admin123`
- **Security**: Passwords hashed with standard `password_hash()` (bcrypt), protected with 30-minute session timeout and session fixation prevention (`session_regenerate_id`).

---

## 🌟 Key Application Features

1. **Diverse 25+ Vehicle Inventory**:
   - 25 unique BMW vehicles across 5 series (3 Series, 5 Series, 7 Series, X Series / SUVs, M Power & Electric).
   - **100% Unique Photography**: Every single vehicle has its own distinct, high-resolution automotive photo with zero duplicates.
   - Comprehensive specs: Engine power, fuel type, transmission, odometer mileage, color, BDT prices in Lakh/Crore format.

2. **Official Banking & Payment System**:
   - **Direct Bank Wire / RTGS**: Shows official corporate bank accounts (The City Bank Ltd & BRAC Bank PLC) with A/C Name, Account Number, Branch, Routing, and SWIFT code.
   - **Customer Banking Verification**: Captures sender bank name, sender account number, and transaction reference ID / deposit slip code.
   - **BEFTN / NPSB & Pay Order**: Inter-bank online transfer (EBL & DBBL accounts), Corporate Pay Order / Cheque, and Bank Auto Loan financing options.
   - **Interactive Bank Loan & EMI Calculator**: Interactive widget on vehicle details pages to estimate monthly installment based on down payment % and tenure (24-60 months).

3. **"Sell Your Car" Consignment Marketplace**:
   - Anyone can list their automobile for sale (`sell.php`).
   - Upload vehicle photo or provide image URL with duplicate prevention.
   - **Seller Banking Details**: Input seller bank name, account holder name, account number, branch, and routing number to receive sale payout directly into their bank account.

4. **Test Drive Booking System**:
   - Customer modal appointment scheduler (`submit_booking.php`) saving to database.

5. **Customer Printable Invoice Receipt**:
   - Unique Order Code (e.g., `TCB-XXXXXX`), billing details, transaction info, and print invoice button.

6. **Full-Featured Admin Management Portal**:
   - Overview analytics dashboard (Total Fleet, Orders, Pending Bookings, Inactive items).
   - Complete inventory CRUD (Add, Edit, Delete, Stock status: Available / Reserved / Sold).
   - Customer orders management (Status updates: Pending &rarr; Confirmed &rarr; Processing &rarr; Delivered &rarr; Cancelled).
   - Test drive booking approvals and deletions.

7. **RESTful JSON API**:
   - Endpoint at `http://localhost:8000/api/cars.php` supporting `series` and `search` filters, consumed via JavaScript `fetch()`.

---

## 📁 Project Directory Structure

```
toufiq-car-hub-bd/
├── admin/
│   ├── auth_check.php     # Session authentication & timeout middleware
│   ├── bookings.php       # Manage test drive inquiries
│   ├── car_add.php        # Add new car to inventory
│   ├── car_delete.php     # Delete car from inventory
│   ├── car_edit.php       # Edit car specifications & status
│   ├── cars.php           # Vehicle fleet inventory management table
│   ├── dashboard.php      # Analytics & recent records overview
│   ├── login.php          # Admin authentication with bcrypt
│   ├── logout.php         # Secure session destruction
│   ├── order_delete.php   # Delete order record
│   ├── order_edit.php     # Update customer order & banking status
│   └── orders.php         # Customer orders & banking records table
├── api/
│   └── cars.php           # REST JSON API endpoint
├── assets/
│   ├── css/style.css      # Responsive CSS Grid & luxury theme
│   └── js/main.js         # Fetch AJAX filter & EMI calculator
├── database/
│   └── toufiq_car_hub.db  # SQLite database (auto-generated)
├── includes/
│   ├── db.php             # PDO SQLite connection & schema creation
│   ├── footer.php         # Reusable footer & test drive modal
│   ├── header.php         # Reusable navigation & top utility bar
│   └── seed_data.php      # 25 vehicles, orders, and bookings seed
├── uploads/               # User-uploaded car photos
├── .vscode/
│   └── tasks.json         # Automated VS Code launch task
├── buy.php                # Customer checkout & banking transfer form
├── database.sql           # MySQL dump for phpMyAdmin compatibility
├── details.php            # Vehicle specification & EMI calculator page
├── index.php              # Marketplace homepage & search/filter
├── order_success.php      # Printable order invoice receipt
├── README.md              # Project documentation
├── run_server.bat         # 1-click Windows server launcher
├── sell.php               # "Sell Your Car" with seller bank details
└── submit_booking.php     # Test drive booking handler
```
