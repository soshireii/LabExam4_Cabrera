<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">Update Payment</h3>

                    @if($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payment.update', $payment->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <select name="order_id" required
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Select Order --</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" {{ $payment->order_id == $order->id ? 'selected' : '' }}>
                                        #{{ $order->id }} — {{ $order->user->name }} ({{ $order->menu->rice_name }}) — ₱{{ number_format($order->total_cost, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Type</label>
                            <select name="payment_type" required
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Select Type --</option>
                                <option value="cash" {{ $payment->payment_type == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="gcash" {{ $payment->payment_type == 'gcash' ? 'selected' : '' }}>GCash</option>
                                <option value="card" {{ $payment->payment_type == 'card' ? 'selected' : '' }}>Card</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid (₱)</label>
                            <input type="number" name="amount" step="0.01" min="0" required
                                value="{{ old('amount', $payment->amount) }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" required
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ $payment->status == 'partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Update Payment
                            </button>
                            <a href="{{ route('payment.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>