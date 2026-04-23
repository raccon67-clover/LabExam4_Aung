<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Order
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                <form action="{{ route('order.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Rice</label>
                        <select name="management_id" class="w-full border rounded px-3 py-2" required>
                            @foreach($management as $item)
                                <option value="{{ $item->id }}"
                                    {{ $order->management_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->rice_name }} — ₱{{ number_format($item->price_per_kilo, 2) }}/kg
                                    — {{ $item->stock }} kg available
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Quantity (kg)</label>
                        <input type="number" name="quantity" value="{{ $order->quantity }}"
                            min="1"
                            class="w-full border rounded px-3 py-2" required>

                        @error('quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('order.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Back
                        </a>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            Update Order
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>