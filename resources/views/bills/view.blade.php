@extends('layouts.app')

@section('title', 'Invoice - ' . $billDetails['bill_number'])

@section('content')
<div class="container mx-auto py-8">
    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <!-- Bill Header -->
        <div class="border-b-2 border-gray-200 pb-6 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800">INVOICE</h1>
                    <p class="text-gray-600 mt-2">Bill Number: <span class="font-semibold text-lg text-blue-600">{{ $billDetails['bill_number'] }}</span></p>
                </div>
                <div class="text-right">
                    <p class="text-gray-600"><strong>Bill Date:</strong> {{ $billDetails['bill_date'] }}</p>
                    <p class="text-gray-600"><strong>Order ID:</strong> #{{ $billDetails['order_id'] }}</p>
                    <p class="text-gray-600"><strong>Status:</strong> 
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            @if($billDetails['order_status'] == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($billDetails['order_status'] == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($billDetails['order_status']) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Bill To:</h3>
                <div class="text-gray-700">
                    <p class="font-semibold text-lg">{{ $billDetails['customer_name'] }}</p>
                    <p class="mt-2">{{ $billDetails['customer_email'] }}</p>
                    <p>{{ $billDetails['customer_phone'] }}</p>
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Company Details:</h3>
                <div class="text-gray-700">
                    <p class="font-semibold text-lg">Beauty Hub</p>
                    <p class="mt-2">Email: contact@beautyhub.com</p>
                    <p>Phone: +91-XXXXXXXXXX</p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-8">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-gray-300">
                        <th class="text-left px-4 py-3 font-semibold text-gray-800">Product</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-800">Quantity</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-800">Unit Price</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-800">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($billDetails['items'] as $item)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">{{ $item['product_name'] }}</td>
                        <td class="text-center px-4 py-3 text-gray-700">{{ $item['quantity'] }}</td>
                        <td class="text-right px-4 py-3 text-gray-700">₹{{ number_format($item['unit_price'], 2) }}</td>
                        <td class="text-right px-4 py-3 font-semibold text-gray-800">₹{{ number_format($item['total'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                @if($billDetails['notes'])
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-900 mb-2">Notes:</h4>
                    <p class="text-blue-800 text-sm">{{ $billDetails['notes'] }}</p>
                </div>
                @endif
            </div>
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal:</span>
                        <span class="font-semibold">₹{{ number_format($billDetails['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Tax ({{ $billDetails['tax_percentage'] }}% GST):</span>
                        <span class="font-semibold">₹{{ number_format($billDetails['tax_amount'], 2) }}</span>
                    </div>
                    @if($billDetails['discount_amount'] > 0)
                    <div class="flex justify-between text-green-700 border-b border-gray-300 pb-3">
                        <span>Discount Applied:</span>
                        <span class="font-semibold">-₹{{ number_format($billDetails['discount_amount'], 2) }}</span>
                    </div>
                    @if($billDetails['coupon_code'])
                    <div class="text-sm text-green-600">
                        <strong>Coupon Code:</strong> {{ $billDetails['coupon_code'] }}
                    </div>
                    @endif
                    @endif
                    <div class="flex justify-between text-lg font-bold text-gray-800 border-t-2 border-gray-300 pt-3">
                        <span>Total Amount:</span>
                        <span class="text-blue-600">₹{{ number_format($billDetails['final_amount'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 justify-end border-t-2 border-gray-200 pt-6">
            <button onclick="window.print()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                🖨️ Print Bill
            </button>
            <a href="{{ route('bill.download-pdf', $bill->id) }}" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                📥 Download PDF
            </a>
            <a href="{{ route('bill.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                ← Back to Bills
            </a>
        </div>
    </div>

    <!-- Thank You Message -->
    <div class="mt-8 text-center p-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg border border-purple-200">
        <p class="text-lg text-gray-800"><strong>Thank you for your purchase!</strong></p>
        <p class="text-gray-600 mt-2">We appreciate your business and look forward to serving you again.</p>
    </div>
</div>

@endsection

@section('css')
<style>
    @media print {
        body {
            background: white;
        }
        .border-b-2, .border-t-2 {
            border-color: black !important;
        }
        button, a {
            display: none;
        }
    }
</style>
@endsection
