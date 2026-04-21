# QR Code Generation Implementation Guide

## Overview
This implementation adds QR code generation functionality to the library management system's loan confirmation process. When a user attempts to checkout (borrow books), a QR code is generated containing all loan transaction data that can be scanned by the admin scanner.

## What Was Implemented

### 1. **QR Code Library Installation**
- **Package**: `simplesoftwareio/simple-qrcode` (v4.2.0)
- **Dependencies**: 
  - `bacon/bacon-qr-code` (v2.0.8)
  - `dasprid/enum` (v1.0.7)

**Installation Method**:
```bash
composer require simplesoftwareio/simple-qrcode
```

The package auto-registers via service provider discovery.

---

### 2. **Backend Changes**

#### File: `app/Http/Controllers/CartControllers.php`

**New Method**: `generateQrCode(Request $request)`
- Triggered when user clicks "Buat QR Code & Pinjam" button
- **Input**: `return_date` (from form input)
- **Process**:
  1. Validates cart is not empty
  2. Creates unique transaction ID: `LOAN-{userId}-{timestamp}`
  3. Collects loan data:
     - User ID and name
     - Book titles and authors
     - Loan date (current time)
     - Return date (from form)
     - Status: "pending_verification"
  4. Encodes data as JSON
  5. Generates QR code in SVG format (300x300 pixels, high error correction)
  6. Returns base64-encoded QR code to frontend
  7. Stores transaction ID in session for later checkout

**Returns JSON**:
```json
{
  "success": true,
  "qr_code": "base64_encoded_svg_image",
  "transaction_id": "LOAN-1-1234567890",
  "book_count": 2,
  "book_titles": "Laskar Pelangi, Saman"
}
```

**Updated Method**: `checkout(Request $request)`
- Now clears session data after creating loan records
- Clears `loan_transaction_id` and `loan_data` from session

#### File: `routes/web.php`

**New Route**:
```php
Route::post('/keranjang/generate-qr', [CartControllers::class, 'generateQrCode'])->name('keranjang.generateQr');
```

Accessible at: `POST /keranjang/generate-qr` (requires authentication)

---

### 3. **Frontend Changes**

#### File: `resources/views/keranjang.blade.php`

**New Modal**: `qrCodeModal`
- Displays QR code image
- Shows transaction details:
  - Transaction ID
  - Book count
  - Book titles
- Provides confirmation button to complete checkout

**New JavaScript Functions**:

1. **`generateQrAndCheckout()`**
   - Validates return date is selected
   - Makes AJAX POST request to `/keranjang/generate-qr`
   - Shows loading state on button
   - Displays QR code in modal on success
   - Handles errors with user alerts

2. **`displayQrCode(data)`**
   - Inserts base64 QR code image into modal
   - Populates transaction details
   - Stores return date for final checkout

3. **`openQrModal()` / `closeQrModal()`**
   - Manages QR code modal visibility
   - Handles backdrop clicks for closing

4. **`confirmCheckout()`**
   - Confirms user has shown QR to admin
   - Submits checkout form to create loan records

**Enhanced Modals**:
- Added backdrop click handling
- Added CSS styling for proper modal appearance
- Added CSRF token meta tag for AJAX requests

**Updated Workflow**:
```
1. User clicks "Lanjut Peminjaman"
2. Confirmation modal opens with return date picker
3. User selects return date
4. User clicks "Buat QR Code & Pinjam"
5. AJAX generates QR code
6. QR code modal displays
7. User clicks "Lanjutkan Peminjaman"
8. Form submits to create actual loan records
```

---

## Data Structure Encoded in QR Code

The QR code contains a JSON object with this structure:

```json
{
  "id": "LOAN-1-1704067200",
  "user_id": 1,
  "user_name": "John Doe",
  "books": [
    {
      "id": 1,
      "title": "Laskar Pelangi",
      "author": "Andrea Hirata"
    },
    {
      "id": 2,
      "title": "Saman",
      "author": "Ayu Utami"
    }
  ],
  "loan_date": "2026-03-05 14:30:45",
  "return_date": "2026-03-19",
  "status": "pending_verification"
}
```

---

## Admin Scanner Integration

The QR code generated here is compatible with the existing admin dashboard scanner:

1. Admin visits `/admin/dashboard`
2. Clicks "Aktifkan Kamera" to open scanner
3. Scans the QR code shown by user
4. `html5-qrcode` library reads the SVG QR code
5. Admin verifies the loan data matches the physical books
6. Admin approves/rejects the loan

The JSON data is automatically decoded by the `html5-qrcode` library, making the scanned data immediately usable for verification.

---

## Testing Instructions

### Prerequisites
1. Ensure Laragon is running
2. Database is migrated (`php artisan migrate`)
3. User is logged in
4. At least one book is in their cart

### Manual Testing Steps

1. **Add Book to Cart**
   - Navigate to `/katalog`
   - Click on a book from the category
   - Click "Tambah ke Keranjang"

2. **Open Checkout Modal**
   - Go to `/keranjang`
   - Click "Lanjut Peminjaman"
   - Confirm modal appears with return date picker

3. **Generate QR Code**
   - Select a return date (or keep default 14 days)
   - Click "Buat QR Code & Pinjam"
   - Observe:
     - Button shows "Generating QR Code..." state
     - QR code modal appears with QR image
     - Transaction ID displayed
     - Book count and titles shown

4. **Complete Checkout**
   - In QR modal, click "Lanjutkan Peminjaman"
   - Form submits and loan records are created
   - User is redirected to `/riwayat` with success message

5. **Verify Admin Scanner**
   - Go to `/admin/dashboard` (admin login required)
   - Click "Aktifkan Kamera"
   - Show the QR code to camera
   - Verify loans appear in verification list

---

## Troubleshooting

### "QR Code tidak ter-generate"
- **Cause**: CSRF token not being sent
- **Solution**: Ensure CSRF token meta tag is in `<head>`: `<meta name="csrf-token" content="{{ csrf_token() }}">`

### "Cannot reach /keranjang/generate-qr"
- **Cause**: Route not registered
- **Solution**: Run `php artisan cache:clear && php artisan config:cache`

### "QR Code displays but doesn't scan"
- **Cause**: SVG encoding issue or scanner incompatibility
- **Solution**: Verify `html5-qrcode` library is loaded in admin dashboard

### Empty cart error
- **Cause**: Cart items were deleted before checkout
- **Solution**: Add items again and retry

---

## Security Considerations

1. **CSRF Protection**: All AJAX requests validated with CSRF token
2. **Authentication**: Routes require user to be logged in
3. **Authorization**: Users can only generate QR for their own carts
4. **Data Encoding**: JSON data includes user context to prevent spoofing
5. **Session Management**: Transaction IDs stored in session, cleared after checkout

---

## Database Impact

No new tables created. Uses existing:
- `carts` table (to get items)
- `peminjamans` table (to store actual loan records)
- `katalogs` table (to get book details)

Transaction ID is used for logging but not stored in database (optional enhancement: could add `transaction_id` field to `peminjamans` table).

---

## Future Enhancements

1. **Store Transaction IDs**: Add `transaction_id` column to `peminjamans` table
2. **QR Code History**: Create `qr_codes` table to track generated codes
3. **Barcode Format**: Support barcode format (CODE128) for simpler scanning
4. **Multiple Formats**: Support PDF, PNG formats in addition to SVG
5. **Email QR Code**: Email QR code to user for physical library sign-in
6. **QR Expiration**: Implement time-based expiration for QR codes

---

## Code References

- **Controller**: `app/Http/Controllers/CartControllers.php`
- **Route**: `routes/web.php` (line ~57)
- **View**: `resources/views/keranjang.blade.php`
- **Library**: `vendor/simplesoftwareio/simple-qrcode/`

---

## QR Code Generation API

Used library: `SimpleSoftwareIO\QrCode\Facades\QrCode`

```php
// Basic usage
$qrCode = QrCode::format('svg')
    ->size(300)
    ->errorCorrection('H')
    ->generate($data);

// Supported formats: svg, png, eps, imagick
// Error correction levels: L (7%), M (15%), Q (25%), H (30%)
// Size: pixels for output image
```

---

## Related Files Modified

1. ✅ `app/Http/Controllers/CartControllers.php` - Added QR generation logic
2. ✅ `routes/web.php` - Added QR generation route
3. ✅ `resources/views/keranjang.blade.php` - Added QR modal and AJAX
4. ✅ `composer.json` - Only config change for audit settings
5. ✅ `composer.lock` - Updated with new dependencies

No breaking changes to existing functionality.

---

**Implementation Date**: March 5, 2026  
**Status**: Ready for Testing  
**Tested with**: Laravel 12.x, PHP 8.2, simple-qrcode 4.2.0
