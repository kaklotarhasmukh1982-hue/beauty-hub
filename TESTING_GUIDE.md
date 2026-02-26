# 🧪 TESTING GUIDE - Bill Generation & Coupon System

## Quick Test Walkthrough

### Setup (Already Done ✅)
- ✅ Migration executed
- ✅ Test coupons created  
- ✅ Code deployed
- ✅ Routes registered

---

## 🧪 Test Scenario 1: Apply Coupon & Place Order

### Step 1: Login
```
Go to: http://localhost/beauty-hub/login
Login with test user credentials
```

### Step 2: Add Products to Cart
```
1. Click "Add to Cart" on products
2. Add at least 2 different products
3. Ensure cart total > ₹1,000
```

### Step 3: Apply Coupon "WELCOME50"
```
1. Go to: http://localhost/beauty-hub/cart
2. Find coupon input field
3. Enter: WELCOME50
4. Click "Apply"
5. Verify:
   - Discount shown: ₹500 off
   - Cart total reduced by ₹500
   - "Coupon applied successfully!" message
```

### Step 4: Place Order
```
1. Click "Place Order" button
2. Wait for confirmation
3. Verify message: "Order placed successfully! Bill ID: BILL000001"
4. Should redirect to bill view automatically
```

### Step 5: Verify Bill
```
Bill should show:
├─ Bill Number: BILL000001
├─ Order ID: #1
├─ Subtotal: Correct amount
├─ Tax (18%): Calculated correctly
├─ Discount: ₹500 (WELCOME50)
└─ Final Amount: Subtotal + Tax - 500

Example:
Products: ₹2,000
Tax: ₹360 (18%)
Discount: -₹500
Final: ₹1,860
```

---

## 🧪 Test Scenario 2: Test All Coupons

### Test WELCOME50 (Fixed ₹500)
```
✓ Min cart: ₹1,000+
✓ Discount: Any amount ₹500
✓ Expected final: Subtotal + Tax - 500

Test with cart = ₹1,200:
├─ Subtotal: ₹1,200
├─ Tax: ₹216
├─ Discount: -₹500
└─ Final: ₹916 ✓
```

### Test SUMMER20 (Percentage 20%)
```
✓ Min cart: ₹2,000+
✓ Discount: 20% of subtotal
✓ Expected: Good for larger orders

Test with cart = ₹2,500:
├─ Subtotal: ₹2,500
├─ Tax: ₹450
├─ Discount: -₹500 (20% of 2,500)
└─ Final: ₹2,450 ✓
```

### Test FLAT100 (Fixed ₹100)
```
✓ Min cart: ₹500+
✓ Discount: Flat ₹100
✓ Expected: Good for smaller orders

Test with cart = ₹600:
├─ Subtotal: ₹600
├─ Tax: ₹108
├─ Discount: -₹100
└─ Final: ₹608 ✓
```

---

## ❌ Test Scenario 3: Test Validation Failures

### Try Invalid Code "INVALID123"
```
Expected Error:
"Invalid coupon code! Coupon does not exist."
```

### Try Expired Coupon
```
Create: EXPIRED50 (set expiry_date = past date)
Result: "This coupon has expired on 25-02-2026"
```

### Try Min Amount Not Met
```
1. Cart = ₹500 (less than min)
2. Try SUMMER20 (min = ₹2,000)
Result: "Minimum purchase amount required is ₹2000. Your cart total is ₹500"
```

### Try Using Coupon Twice
```
1. Order 1: Use WELCOME50 → Success
2. Order 2: Try WELCOME50 again
Result: "You have already used this coupon!"
```

---

## 📋 Test Scenario 4: Bill Management

### View All Bills
```
1. Go to: http://localhost/beauty-hub/bills
2. Should see list of all orders/bills
3. Each shows:
   - Bill Number
   - Order ID
   - Date
   - Amount
   - Status
   - Action buttons
```

### View Specific Bill
```
1. Click "View Bill" on any row
2. Should show full bill with:
   ├─ Bill details (number, date)
   ├─ Customer info
   ├─ Itemized list
   ├─ Financial summary
   └─ Action buttons
```

### Print Bill
```
1. Click "Print" button
2. Browser print dialog opens
3. Select printer or "Save as PDF"
4. Print should show clean bill format
```

### Download PDF
```
1. Click "Download PDF"
2. Browser print-friendly view opens
3. Should be ready to print
4. Can also save as PDF from browser
```

---

## 🔄 Test Scenario 5: Order Dashboard

### View My Orders
```
1. Go to: http://localhost/beauty-hub/my-orders
2. Should see all orders with:
   - Order ID
   - Total items
   - Amount
   - Status
   - Action buttons
```

### View Order Details
```
1. Click on order
2. Should show:
   - All products ordered
   - Quantities
   - Prices
   - Order status
   - Can view bill from here
```

---

## 📊 Test Data Expectations

### After 3 Orders (1 with each coupon):
```
Database State:
├─ Orders: 3 records
├─ Bills: 3 records
├─ CouponUse: 3 records
├─ OrderItems: 3+ records
└─ Coupons: 3 records (all used once)

Bill Numbers Should Be:
├─ BILL000001
├─ BILL000002
└─ BILL000003
```

---

## 🔍 Verification Checklist

### Model Layer ✅
- [ ] Bill model exists
- [ ] Order has bill() relationship
- [ ] Bill generation function works
- [ ] Bill number auto-increments

### Service Layer ✅
- [ ] CouponService validates correctly
- [ ] BillService generates bills
- [ ] Tax calculation is 18%
- [ ] Discount calculation is accurate

### Controller Layer ✅
- [ ] OrderController handles bills
- [ ] CartController uses CouponService
- [ ] Routes are accessible
- [ ] Authorization checks work

### Database ✅
- [ ] Bills table exists
- [ ] Columns are correct
- [ ] Indexes are present
- [ ] Foreign keys work

### Views ✅
- [ ] Bills list displays
- [ ] Bill detail shows all info
- [ ] PDF view is clean
- [ ] Responsive on mobile

---

## 🐛 Debugging Tips

### If bill doesn't generate:
```bash
1. Check logs: tail storage/logs/laravel.log
2. Verify migration: php artisan migrate:status
3. Test service: php artisan tinker
   > $bill = new \App\Services\BillService();
4. Check database: SELECT * FROM bills;
```

### If coupon doesn't apply:
```bash
1. Check coupon exists: SELECT * FROM coupons WHERE code='WELCOME50';
2. Check validation: Look at error message closely
3. Test service: php artisan tinker
   > $service = new \App\Services\CouponService();
   > $result = $service->validateCoupon('WELCOME50', 1200, 1);
4. Verify session: dd(session('applied_coupon'));
```

### If routes not found:
```bash
1. Clear cache: php artisan route:cache
2. Test route: php artisan route:list | grep bill
3. Check auth middleware
4. Verify user is logged in
```

---

## 📱 Browser Testing

### Chrome/Firefox
```
✓ Test bill display
✓ Test print (Ctrl+P)
✓ Test mobile view (F12 → Device)
```

### Mobile View
```
✓ All buttons accessible
✓ Table responsive
✓ Numbers readable
✓ Actions clickable
```

---

## 💾 Database Commands

### View Test Coupons
```sql
SELECT * FROM coupons;
```

### View Generated Bills
```sql
SELECT * FROM bills ORDER BY created_at DESC;
```

### View Coupon Usage
```sql
SELECT c.code, cu.user_id, cu.created_at 
FROM coupon_uses cu
JOIN coupons c ON c.id = cu.coupon_id;
```

### View Bill Calculations
```sql
SELECT 
    b.bill_number,
    b.subtotal,
    b.tax_amount,
    b.discount_amount,
    b.final_amount
FROM bills b
ORDER BY b.created_at DESC;
```

---

## ✅ Final Verification

After testing all scenarios:

- [ ] Creating orders works
- [ ] Bills generate automatically
- [ ] Bill numbers increment correctly
- [ ] Coupons validate properly
- [ ] Discounts apply correctly
- [ ] Tax calculation is 18%
- [ ] Final amounts are correct
- [ ] Bills display properly
- [ ] Print functionality works
- [ ] PDF view renders
- [ ] Users see their bills
- [ ] Authorization works
- [ ] No errors in logs
- [ ] Database looks good
- [ ] Routes all work

---

## 🎯 Success Criteria

✅ **System is working correctly when:**
1. Orders generate bills automatically
2. Bills have unique sequential numbers
3. Coupons validate before order
4. Discounts apply to bills
5. Tax calculated at 18%
6. Final amounts are accurate
7. Bills display all details
8. Users can access their bills
9. Print/Download works
10. No errors in logs

---

## 📞 Troubleshooting

| Symptom | Solution |
|---------|----------|
| 404 on /bills | Migration not run |
| Bill not generated | Check logs, verify service |
| Coupon not applying | Check code, status, min amount |
| Tax wrong | Check tax percentage setting |
| Can't view bill | Check user authorization |
| Print looks bad | Check bills/pdf.blade.php |
| Discount not showing | Clear session, try again |
| Bill number jumps | Check database directly |

---

## 📈 Performance Baseline

Expected performance metrics:
- Order placement: < 500ms
- Bill generation: < 100ms
- Bill display: < 200ms
- Coupon validation: < 50ms
- Database queries: < 100ms

---

## 🎉 When Everything Works

You'll see:
- ✅ Orders placed successfully
- ✅ Bills generated automatically
- ✅ Professional bill displays
- ✅ Accurate calculations
- ✅ User-friendly interface
- ✅ All features functional

---

## 📝 Test Report Template

```
Test Date: ___________
Tester: ___________
Environment: Development/Staging/Production

Test Results:
- Order Placement: PASS/FAIL
- Bill Generation: PASS/FAIL
- Coupon Validation: PASS/FAIL
- Bill Display: PASS/FAIL
- Print Function: PASS/FAIL
- PDF Download: PASS/FAIL

Issues Found:
1. ___________
2. ___________

Overall: PASS/FAIL
```

---

### Ready to Test? 🚀

Go to: `http://localhost/beauty-hub`

Good luck! 🎉
