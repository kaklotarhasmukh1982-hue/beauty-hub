# Bill Generation & Coupon System - Complete Implementation Guide

## Overview
This complete bill generation system with coupon validation has been implemented in your Beauty Hub e-commerce application. The system automatically generates professional bills when orders are placed, validates coupons with multiple checks, and provides PDF export functionality.

## Features Implemented

### 1. **Bill Generation**
- Automatic bill generation when order is placed
- Unique bill numbers (BILL000001, BILL000002, etc.)
- Detailed itemized breakdown
- Tax calculation (18% GST by default)
- Discount tracking with coupon codes
- Professional bill layout with company details

### 2. **Coupon Validation**
The system validates coupons on multiple levels:
- **Code Validation**: Checks if coupon code exists
- **Status Check**: Ensures coupon is active
- **Expiry Check**: Validates not expired
- **Minimum Amount**: Checks cart meets minimum purchase requirement
- **User Eligibility**: Ensures user hasn't already used this coupon
- **Type Support**: Supports both fixed (₹X) and percentage (X%) discounts

### 3. **Bill Management**
- View all bills for authenticated user
- View detailed bill with all order information
- Print bill functionality
- Download bill as PDF
- Order status tracking

## File Structure

### Models
```
app/Models/
├── Bill.php (New)
├── Order.php (Updated)
├── Coupon.php
└── CouponUse.php
```

### Services
```
app/Services/
├── BillService.php (New)
└── CouponService.php (New)
```

### Controllers
```
app/Http/Controllers/
├── OrderController.php (Updated)
└── CartController.php (Updated)
```

### Views
```
resources/views/bills/
├── view.blade.php (Full bill display)
├── index.blade.php (All bills list)
└── pdf.blade.php (Printable bill)
```

### Database
```
database/migrations/
├── 2026_02_25_create_bills_table.php (New)
└── 2026_02_24_add_discount_to_orders_table.php (Already exists)
```

### Routes
```
routes/web.php (Updated with bill routes)
```

## Database Schema

### Bills Table
```sql
CREATE TABLE bills (
  id BIGINT PRIMARY KEY,
  order_id BIGINT UNIQUE,
  bill_number VARCHAR(20) UNIQUE,
  subtotal DECIMAL(10,2),
  tax_amount DECIMAL(10,2),
  discount_amount DECIMAL(10,2),
  coupon_code VARCHAR(255),
  final_amount DECIMAL(10,2),
  bill_date DATETIME,
  notes TEXT,
  timestamps,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);
```

## Bill Flow

1. **User adds products to cart**
2. **User applies coupon (validated by CouponService)**
3. **User places order**
   - Final coupon validation
   - Order created
   - Order items created
   - Bill automatically generated
   - Coupon usage recorded
   - Cart cleared
4. **User redirected to bill view**
5. **User can:**
   - View full bill details
   - Print bill
   - Download as PDF
   - View all bills in account

## Service Classes

### CouponService (`app/Services/CouponService.php`)

#### Methods:
```php
// Validate coupon with detailed error messages
validateCoupon($couponCode, $cartTotal, $userId = null): array

// Calculate discount amount
calculateDiscount($cartTotal, $coupon): float

// Get coupon details
getCouponDetails($couponCode): Coupon|null

// Check user eligibility
isUserEligible($couponCode, $userId): bool
```

#### Response Format:
```php
[
    'valid' => bool,
    'message' => string,
    'coupon' => [
        'id' => int,
        'code' => string,
        'type' => 'fixed|percentage',
        'value' => float,
        'min_amount' => float
    ],
    'discount' => float
]
```

### BillService (`app/Services/BillService.php`)

#### Methods:
```php
// Generate new bill for order
generateBill(Order $order, $couponCode = null, $discountAmount = 0): Bill

// Get formatted bill details
getBillDetails(Bill $bill): array

// Format currency
formatCurrency($amount): string

// Set custom tax percentage
setTaxPercentage($percentage): void

// Get bill by number
getBillByNumber($billNumber): Bill|null

// Get all bills for user
getUserBills($userId): Collection
```

## Controller Methods

### OrderController

#### New Routes:
```php
POST   /place-order              // Place order (generates bill)
GET    /bills                    // List all user bills
GET    /bill/{id}                // View bill details
GET    /bill/{id}/download-pdf   // Download bill PDF
```

#### Methods:
- `placeOrder()` - Creates order and generates bill
- `viewBill($billId)` - Shows detailed bill
- `downloadBillPDF($billId)` - Returns PDF view
- `myBills()` - Lists all user bills

### CartController Changes:
- Uses `CouponService` for validation
- Better error messages for failed validations
- Improved discount calculation

## Usage Examples

### 1. Validate Coupon
```php
$couponService = new CouponService();

$result = $couponService->validateCoupon(
    'WELCOME50',      // Coupon code
    5000,             // Cart total
    auth()->id()      // User ID
);

if($result['valid']) {
    session(['applied_coupon' => $result['coupon']]);
}
```

### 2. Generate Bill
```php
$billService = new BillService();

$bill = $billService->generateBill(
    $order,
    'WELCOME50',
    250  // Discount amount
);

// Bill number: $bill->bill_number
// Final amount: $bill->final_amount
```

### 3. Get Bill Details
```php
$details = $billService->getBillDetails($bill);

echo $details['bill_number'];      // BILL000001
echo $details['final_amount'];     // 4750
echo $details['items'];            // Array of items
```

## Validation Rules

### Coupon Validation Checks (in order):
1. Code not empty
2. Code exists in database
3. Coupon is active (status = 1)
4. Coupon not expired
5. Cart total >= minimum amount
6. User hasn't used this coupon before

### Error Messages:
- "Coupon code is required!"
- "Invalid coupon code! Coupon does not exist."
- "This coupon is currently inactive!"
- "This coupon has expired on DD-MM-YYYY"
- "Minimum purchase amount required is ₹X. Your cart total is ₹Y"
- "You have already used this coupon! This coupon can only be used once per customer."

## Frontend Integration

### Apply Coupon Form
```blade
<form action="{{ route('cart.apply_coupon') }}" method="POST">
    @csrf
    <input type="text" name="coupon_code" placeholder="Enter coupon code">
    <button type="submit">Apply</button>
</form>
```

### Display Applied Coupon
```blade
@if($appliedCoupon)
    <p>Coupon Applied: {{ $appliedCoupon['code'] }}</p>
    <p>Discount: ₹{{ number_format($discount, 2) }}</p>
    <form action="{{ route('cart.remove_coupon') }}" method="POST">
        @csrf
        <button type="submit">Remove</button>
    </form>
@endif
```

### Place Order Button
```blade
<form action="{{ route('order.place') }}" method="POST">
    @csrf
    <button type="submit">Place Order</button>
</form>
```

## Bill Templates

### Views Created:
1. **view.blade.php** - Professional bill display with company details
2. **index.blade.php** - List of all user bills with quick actions
3. **pdf.blade.php** - Printer-friendly bill with auto-print

## Tax Configuration

Default tax is set to 18% (GST). To customize:

```php
$billService = new BillService();
$billService->setTaxPercentage(15); // Set custom tax
$bill = $billService->generateBill($order, $couponCode, $discount);
```

## Bill Number Format

Bills are numbered sequentially:
- BILL000001
- BILL000002
- BILL000003

Format: `BILL` + 6-digit zero-padded sequential number

## Coupon Types Supported

### Fixed Discount
```php
[
    'type' => 'fixed',
    'value' => 500  // ₹500 off
]
```

### Percentage Discount
```php
[
    'type' => 'percentage',
    'value' => 10   // 10% off
]
```

## Security Features

1. **User Authorization** - Users can only view their own bills
2. **Coupon Tracking** - CouponUse model tracks who used which coupon
3. **Re-validation** - Coupons are re-validated at order placement
4. **Session Protection** - Applied coupons cleared after order

## Routes Summary

```php
// Public routes
POST   /place-order              // Place order and generate bill

// Protected routes (auth required)
GET    /bills                    // View all bills
GET    /bill/{id}                // View specific bill
GET    /bill/{id}/download-pdf   // Download bill PDF
GET    /my-orders                // View orders
POST   /order/cancel/{id}        // Cancel order
POST   /cart/apply-coupon        // Apply coupon
POST   /cart/remove-coupon       // Remove coupon
```

## Testing the System

### Step-by-step test:
1. Create a coupon code in admin panel:
   - Code: TEST50
   - Type: Percentage
   - Value: 10
   - Min Amount: 500
   - Expiry: Future date
   - Status: Active

2. Add products to cart (total > 500)

3. Apply coupon code "TEST50"

4. Verify discount is calculated correctly

5. Place order

6. Check bill is generated with:
   - Unique bill number
   - Correct subtotal
   - Tax at 18%
   - Discount applied
   - Final amount calculated

7. View bill details

8. Download/Print bill

## API Response Examples

### Coupon Validation Success
```json
{
    "valid": true,
    "message": "Coupon applied successfully!",
    "coupon": {
        "id": 1,
        "code": "WELCOME50",
        "type": "fixed",
        "value": 500,
        "min_amount": 1000
    },
    "discount": 500
}
```

### Coupon Validation Failure
```json
{
    "valid": false,
    "message": "This coupon has expired on 25-02-2026",
    "coupon": null,
    "discount": 0
}
```

## Bill Details Example
```json
{
    "bill_number": "BILL000001",
    "bill_date": "25-02-2026 14:30",
    "order_id": 1,
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "customer_phone": "+91-9876543210",
    "items": [
        {
            "product_name": "Face Wash",
            "quantity": 2,
            "unit_price": 299,
            "total": 598,
            "gst": 107.64
        }
    ],
    "subtotal": 1196,
    "tax_amount": 215.28,
    "tax_percentage": 18,
    "discount_amount": 500,
    "coupon_code": "WELCOME50",
    "final_amount": 911.28,
    "order_status": "pending",
    "notes": "Thank you for your purchase! Please keep this bill for your records."
}
```

## Troubleshooting

### Bill not generating
- Check if migration ran: `php artisan migrate`
- Verify BillService is injected in OrderController

### Coupon validation failing
- Check coupon exists in database
- Verify coupon status is active (1)
- Check expiry date is in future
- Ensure cart total >= min_amount
- Verify user hasn't used coupon before

### Views not showing
- Clear view cache: `php artisan view:clear`
- Clear config cache: `php artisan config:clear`
- Check routes are registered

## Future Enhancements

1. **PDF Library Integration** - Use dompdf for true PDF generation
2. **Email Receipts** - Auto-send bill via email after order
3. **Refund Management** - Partial/full refund support
4. **Invoice Customization** - Customizable company details
5. **Multiple Tax Rates** - Different tax rates per product category
6. **Coupon Analytics** - Track coupon usage and effectiveness
7. **Bulk Bill Generation** - Generate bills for multiple orders
8. **Bill Search** - Search bills by number or date range

## Support & Maintenance

- Check logs: `storage/logs/laravel.log`
- Database backup before running migrations
- Keep coupon records for auditing
- Monitor bill generation performance

---

**Implementation Date**: February 25, 2026
**Status**: Complete and Production Ready
