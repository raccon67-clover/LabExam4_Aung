<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 text-green-600 font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <form action="{{ route('order.index') }}" method="GET" class="flex gap-2 w-full max-w-md">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search rice name..."
                            class="w-full border rounded px-3 py-2">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            Search
                        </button>
                    </form>

                    <a href="{{ route('order.create') }}"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded ml-4">
                        Add Order
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Rice Name</th>
                                <th class="border px-4 py-2">Quantity (kg)</th>
                                <th class="border px-4 py-2">Price Per Kilo</th>
                                <th class="border px-4 py-2">Total</th>
                                <th class="border px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="border px-4 py-2">{{ $order->id }}</td>
                                    <td class="border px-4 py-2">{{ $order->management->rice_name ?? 'N/A' }}</td>
                                    <td class="border px-4 py-2">{{ $order->quantity }}</td>
                                    <td class="border px-4 py-2">₱{{ number_format($order->management->price_per_kilo, 2) ?? 'N/A' }}</td>
                                    <td class="border px-4 py-2">₱{{ number_format($order->quantity * $order->management->price_per_kilo, 2) }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('order.edit', $order->id) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                                Edit
                                            </a>
                                            <form action="{{ route('order.delete', $order->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this order?');">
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
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('dashboard') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                        Back to Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>