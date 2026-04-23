<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">Create New Payment</h3>

                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payment.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <select name="order_id" required
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Select Order --</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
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
                                <option value="cash" {{ old('payment_type') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="gcash" {{ old('payment_type') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                <option value="card" {{ old('payment_type') == 'card' ? 'selected' : '' }}>Card</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid (₱)</label>
                            <input type="number" name="amount" step="0.01" min="0" required
                                value="{{ old('amount') }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" required
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ old('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                            </select>
                        </div>

                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Create Payment
                        </button>
                    </form>

                    <hr class="my-6">

                    <h3 class="text-lg font-semibold mb-4">Payment List</h3>

                    <table class="w-full text-sm text-left border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">#</th>
                                <th class="px-4 py-2 border">Order</th>
                                <th class="px-4 py-2 border">Customer</th>
                                <th class="px-4 py-2 border">Total Cost</th>
                                <th class="px-4 py-2 border">Amount Paid</th>
                                <th class="px-4 py-2 border">Change</th>
                                <th class="px-4 py-2 border">Balance</th>
                                <th class="px-4 py-2 border">Type</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2 border">#{{ $payment->order->id }} — {{ $payment->order->menu->rice_name }}</td>
                                    <td class="px-4 py-2 border">{{ $payment->order->user->name }}</td>
                                    <td class="px-4 py-2 border">₱{{ number_format($payment->order->total_cost, 2) }}</td>
                                    <td class="px-4 py-2 border">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-2 border">{{ $payment->change_amount ? '₱' . number_format($payment->change_amount, 2) : '—' }}</td>
                                    <td class="px-4 py-2 border">{{ $payment->balance ? '₱' . number_format($payment->balance, 2) : '—' }}</td>
                                    <td class="px-4 py-2 border">{{ ucfirst($payment->payment_type) }}</td>
                                    <td class="px-4 py-2 border">{{ ucfirst($payment->status) }}</td>
                                    <td class="px-4 py-2 border">
                                        <a href="{{ route('payment.edit', $payment->id) }}"
                                            class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('payment.destroy', $payment->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Delete this payment?')"
                                                class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-2 border text-center text-gray-500">No payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>