@extends('layouts.app')

@section('title', 'Bill PDF - ' . $billDetails['bill_number'])

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8">
    <!-- Bill Header -->
    <div class="text-center border-b-2 border-gray-400 pb-6 mb-6">
        <h1 class="text-4xl font-bold">BEAUTY HUB</h1>
        <p class="text-gray-600">Beauty & Cosmetics Store</p>
        <p class="text-sm text-gray-600 mt-2">Email: contact@beautyhub.com | Phone: +91-XXXXXXXXXX</p>
    </div>

    <!-- Invoice Title & Info -->
    <div class="flex justify-between mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">INVOICE</h2>
            <p class="text-gray-600 mt-2">Bill Number: <span class="font-bold text-lg">{{ $billDetails['bill_number'] }}</span></p>
        </div>
        <div class="text-right">
            <p><strong>Bill Date:</strong> {{ $billDetails['bill_date'] }}</p>
            <p><strong>Order ID:</strong> #{{ $billDetails['order_id'] }}</p>
            <p><strong>Status:</strong> {{ ucfirst($billDetails['order_status']) }}</p>
        </div>
    </div>

    <!-- Bill To Section -->
    <div class="grid grid-cols-2 gap-8 mb-8 border-b border-gray-400 pb-8">
        <div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">BILL TO:</h3>
            <p class="font-semibold">{{ $billDetails['customer_name'] }}</p>
            <p>{{ $billDetails['customer_email'] }}</p>
            <p>{{ $billDetails['customer_phone'] }}</p>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-2 text-gray-800">COMPANY:</h3>
            <p class="font-semibold">Beauty Hub International</p>
            <p>Support: contact@beautyhub.com</p>
            <p>Website: www.beautyhub.com</p>
        </div>
    </div>

    <!-- Items Table -->
    <table class="w-full mb-8 text-sm">
        <thead>
            <tr class="bg-gray-200 border-b-2 border-gray-400">
                <th class="text-left px-4 py-3 font-bold">Product Description</th>
                <th class="text-center px-4 py-3 font-bold">Qty</th>
                <th class="text-right px-4 py-3 font-bold">Unit Price</th>
                <th class="text-right px-4 py-3 font-bold">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($billDetails['items'] as $item)
            <tr class="border-b border-gray-300">
                <td class="px-4 py-3">{{ $item['product_name'] }}</td>
                <td class="text-center px-4 py-3">{{ $item['quantity'] }}</td>
                <td class="text-right px-4 py-3">₹{{ number_format($item['unit_price'], 2) }}</td>
                <td class="text-right px-4 py-3 font-semibold">₹{{ number_format($item['total'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Section -->
    <div class="flex justify-end mb-8">
        <div class="w-full md:w-1/3 bg-gray-100 p-6 rounded-lg border border-gray-400">
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span>Subtotal:</span>
                    <span class="font-semibold">₹{{ number_format($billDetails['subtotal'], 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Tax ({{ $billDetails['tax_percentage'] }}% GST):</span>
                    <span class="font-semibold">₹{{ number_format($billDetails['tax_amount'], 2) }}</span>
                </div>
                @if($billDetails['discount_amount'] > 0)
                <div class="flex justify-between text-sm text-green-700 border-b-2 border-gray-400 pb-2">
                    <strong>Discount ({{ $billDetails['coupon_code'] }}):</strong>
                    <strong>-₹{{ number_format($billDetails['discount_amount'], 2) }}</strong>
                </div>
                @endif
                <div class="flex justify-between text-lg font-bold pt-2 border-t-2 border-gray-400">
                    <span>TOTAL:</span>
                    <span class="text-green-700">₹{{ number_format($billDetails['final_amount'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="border-t-2 border-gray-400 pt-4 text-center text-sm text-gray-600">
        <p><strong>{{ $billDetails['notes'] }}</strong></p>
        <p class="mt-4">This is a computer-generated invoice and does not require a signature.</p>
        <p class="mt-2 text-xs text-gray-500">Generated on {{ now()->format('d-m-Y H:i:s') }} | Beauty Hub © {{ now()->year }}</p>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>

@endsection
