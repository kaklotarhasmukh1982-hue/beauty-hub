<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CouponUse;
use App\Models\Bill;
use App\Services\BillService;
use App\Services\CouponService;

class OrderController extends Controller
{
    protected $billService;
    protected $couponService;

    public function __construct(BillService $billService, CouponService $couponService)
    {
        $this->billService = $billService;
        $this->couponService = $couponService;
    }

    public function placeOrder()
    {
        // Check if user is authenticated
        if(!auth()->check()) {
            return redirect()->route('login')->with('error','Please login to place order');
        }

        $cart = session()->get('cart', []);

        if(empty($cart)) {
            return back()->with('error','Cart is empty!');
        }

        $total = 0;
        foreach($cart as $item){
            $total += ($item['price'] * $item['quantity']);
        }

        // Get applied coupon and validate
        $appliedCoupon = session()->get('applied_coupon');
        $discount = 0;
        $coupon_code = null;
        $coupon_id = null;

        if($appliedCoupon) {
            // Re-validate coupon before order placement
            $couponValidation = $this->couponService->validateCoupon(
                $appliedCoupon['code'], 
                $total, 
                auth()->id()
            );

            if(!$couponValidation['valid']) {
                session()->forget('applied_coupon');
                return back()->with('error', 'Coupon validation failed: ' . $couponValidation['message']);
            }

            $discount = $couponValidation['discount'];
            $coupon_code = $appliedCoupon['code'];
            $coupon_id = $appliedCoupon['id'] ?? null;
        }

        try {
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => 0, // Will be updated after bill generation
                'discount_amount' => $discount,
                'coupon_code' => $coupon_code,
                'order_status' => 'pending'
            ]);

            // Add items to order
            foreach($cart as $item){
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // Generate bill
            $bill = $this->billService->generateBill($order, $coupon_code, $discount);

            // Record coupon usage if coupon was applied
            if($coupon_id && auth()->check()) {
                CouponUse::create([
                    'coupon_id' => $coupon_id,
                    'user_id' => auth()->id(),
                    'order_id' => $order->id
                ]);
            }

            // Clear cart and coupon from session
            session()->forget('cart');
            session()->forget('applied_coupon');

            return redirect()->route('bill.view', $bill->id)
                ->with('success','✅ Order placed successfully! Bill ID: ' . $bill->bill_number . ' | Order ID: #' . $order->id);
        } catch(\Exception $e) {
            return back()->with('error','❌ Error placing order: ' . $e->getMessage());
        }
    }


    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.orders.index', compact('orders'));
    }

    public function viewBill($billId)
    {
        try {
            $bill = Bill::with(['order.items.product', 'order.user'])->findOrFail($billId);

            // Check authorization
            if($bill->order->user_id !== auth()->id()) {
                return abort(403, 'Unauthorized access');
            }

            $billDetails = $this->billService->getBillDetails($bill);
            return view('bills.view', compact('bill', 'billDetails'));
        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Bill not found: ' . $e->getMessage());
        }
    }

    public function downloadBillPDF($billId)
    {
        try {
            $bill = Bill::with(['order.items.product', 'order.user'])->findOrFail($billId);

            // Check authorization
            if($bill->order->user_id !== auth()->id()) {
                return abort(403, 'Unauthorized access');
            }

            $billDetails = $this->billService->getBillDetails($bill);
            
            // For now, return view - you can integrate dompdf or similar package for actual PDF
            return view('bills.pdf', compact('bill', 'billDetails'));
        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Error generating PDF: ' . $e->getMessage());
        }
    }

    public function myBills()
    {
        try {
            $bills = $this->billService->getUserBills(auth()->id());
            return view('bills.index', compact('bills'));
        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Error loading bills: ' . $e->getMessage());
        }
    }

    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        if($order->order_status !== 'pending'){
            return back()->with('error', 'Order cannot be cancelled.');
        }

        $order->update([
            'order_status' => 'cancelled'
        ]);

        return back()->with('success', 'Order cancelled successfully.');
    }
}
