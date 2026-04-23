<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payment Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM -->
                <form action="{{ isset($editPayment) ? route('payment.update', $editPayment->id) : route('payment.store') }}" method="POST">
                    @csrf
                    @if(isset($editPayment))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Order</label>
                        <select name="order_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>
                            <option value="">-- Select Order --</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}"
                                    {{ isset($editPayment) && $editPayment->order_id == $order->id ? 'selected' : '' }}>
                                    Order #{{ $order->id }} — {{ $order->management->rice_name }}
                                    — {{ $order->quantity }}kg
                                    — ₱{{ number_format($order->quantity * $order->management->price_per_kilo, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>
                            <option value="Cash" {{ isset($editPayment) && $editPayment->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Credit Card" {{ isset($editPayment) && $editPayment->payment_method == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                            <option value="GCash" {{ isset($editPayment) && $editPayment->payment_method == 'GCash' ? 'selected' : '' }}>GCash</option>
                            <option value="Bank Transfer" {{ isset($editPayment) && $editPayment->payment_method == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Status</label>
                        <select name="status" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300" required>
                            <option value="Paid" {{ isset($editPayment) && $editPayment->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Unpaid" {{ isset($editPayment) && $editPayment->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>

                    <div class="flex justify-between">
                        @if(isset($editPayment))
                            <a href="{{ route('payment.create') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Cancel
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Back
                            </a>
                        @endif

                        <button type="submit"
                            class="{{ isset($editPayment) ? 'bg-green-500 hover:bg-green-600' : 'bg-blue-500 hover:bg-blue-600' }} text-white px-4 py-2 rounded">
                            {{ isset($editPayment) ? 'Update Payment' : 'Add Payment' }}
                        </button>
                    </div>

                </form>

                <!-- TABLE -->
                <div class="mt-8 overflow-x-auto">
                    <table class="w-full border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Order</th>
                                <th class="border px-4 py-2">Amount</th>
                                <th class="border px-4 py-2">Payment Method</th>
                                <th class="border px-4 py-2">Status</th>
                                <th class="border px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="border px-4 py-2">{{ $payment->id }}</td>
                                    <td class="border px-4 py-2">
                                        Order #{{ $payment->order->id }} — {{ $payment->order->management->rice_name }}
                                    </td>
                                    <td class="border px-4 py-2">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="border px-4 py-2">{{ $payment->payment_method }}</td>
                                    <td class="border px-4 py-2">{{ $payment->status }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('payment.create') }}?edit={{ $payment->id }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                                Edit
                                            </a>
                                            <form action="{{ route('payment.destroy', $payment->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border px-4 py-2 text-center text-gray-500">
                                        No payments found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
