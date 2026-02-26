@extends('layouts.app')

@section('title', 'My Bills')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">My Bills & Invoices</h1>
            <a href="{{ route('home') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                ← Back to Shop
            </a>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
            {{ session('error') }}
        </div>
        @endif

        @if($bills->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <div class="text-6xl mb-4">📄</div>
            <h3 class="text-2xl font-semibold text-gray-800 mb-2">No Bills Yet</h3>
            <p class="text-gray-600 mb-6">You haven't placed any orders yet. Start shopping to generate bills!</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Start Shopping
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 gap-6">
            @foreach($bills as $bill)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-blue-600">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                    <!-- Bill Number -->
                    <div>
                        <p class="text-sm text-gray-600">Bill Number</p>
                        <p class="text-lg font-bold text-blue-600">{{ $bill->bill_number }}</p>
                    </div>

                    <!-- Order ID -->
                    <div>
                        <p class="text-sm text-gray-600">Order ID</p>
                        <p class="text-lg font-semibold text-gray-800">#{{ $bill->order_id }}</p>
                    </div>

                    <!-- Bill Date -->
                    <div>
                        <p class="text-sm text-gray-600">Bill Date</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $bill->bill_date->format('d-m-Y') }}</p>
                    </div>

                    <!-- Amount -->
                    <div>
                        <p class="text-sm text-gray-600">Total Amount</p>
                        <p class="text-2xl font-bold text-green-600">₹{{ number_format($bill->final_amount, 2) }}</p>
                    </div>
                </div>

                <!-- Bill Details Row 2 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center mt-4 pt-4 border-t border-gray-200">
                    <!-- Items Count -->
                    <div>
                        <p class="text-sm text-gray-600">Items</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $bill->order->items->count() }} Product(s)</p>
                    </div>

                    <!-- Discount -->
                    @if($bill->discount_amount > 0)
                    <div>
                        <p class="text-sm text-gray-600">Discount Applied</p>
                        <p class="text-lg font-semibold text-green-600">-₹{{ number_format($bill->discount_amount, 2) }}
                            @if($bill->coupon_code)
                            <span class="text-sm text-gray-600">({{ $bill->coupon_code }})</span>
                            @endif
                        </p>
                    </div>
                    @endif

                    <!-- Status -->
                    <div>
                        <p class="text-sm text-gray-600">Order Status</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                            @if($bill->order->order_status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($bill->order->order_status == 'completed') bg-green-100 text-green-800
                            @elseif($bill->order->order_status == 'shipped') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($bill->order->order_status) }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200">
                    <a href="{{ route('bill.view', $bill->id) }}" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-center font-semibold">
                        👁️ View Bill
                    </a>
                    <a href="{{ route('bill.download-pdf', $bill->id) }}" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition text-center font-semibold">
                        📥 Download PDF
                    </a>
                    <button onclick="printBill({{ $bill->id }})" class="flex-1 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition font-semibold">
                        🖨️ Print
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<script>
    function printBill(billId) {
        window.open('{{ route("bill.view", "") }}/' + billId, '_blank', 'height=600,width=800');
    }
</script>
@endsection
