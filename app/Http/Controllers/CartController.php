<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;
use App\Services\CouponService;
use Carbon\Carbon;

class CartController extends Controller
{
    protected $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        $appliedCoupon = session()->get('applied_coupon');
        $discount = 0;

        if ($appliedCoupon) {
            $discount = $this->couponService->calculateDiscount(
                $total, 
                (object)$appliedCoupon
            );
        }

        return view('cart.index', compact('cart', 'total', 'appliedCoupon', 'discount'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }

        // Calculate cart total
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        // Validate coupon using CouponService
        $validation = $this->couponService->validateCoupon(
            $request->coupon_code,
            $total,
            auth()->check() ? auth()->id() : null
        );

        if (!$validation['valid']) {
            return redirect()->route('cart.index')->with('error', $validation['message']);
        }

        // Apply coupon to session
        session(['applied_coupon' => $validation['coupon']]);

        return redirect()->route('cart.index')->with('success', $validation['message']);
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return redirect()->route('cart.index')->with('success', 'Coupon removed!');
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image ?? null,
                'quantity' => $qty
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product added to cart');
    }

    public function update(Request $request)
    {
        $quantities = $request->get('quantities', []);
        $cart = session()->get('cart', []);

        foreach ($quantities as $id => $qty) {
            if (isset($cart[$id])) {
                if ((int)$qty <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['quantity'] = (int)$qty;
                }
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Cart updated');
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required']);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed');
    }
}
