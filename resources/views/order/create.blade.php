<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Order
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                <!-- SUCCESS MESSAGE -->
                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                  <!-- Quantity --> 
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">
                        Quantity (kg)
                    </label>
                    <input type="number" name="quantity" min="1"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                        placeholder="Enter quantity in kg" required>

                    {{-- Show validation error --}}
                    @error('quantity')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <label class="block text-gray-700 font-medium mb-1">
                        Rice
                    </label>
                <!-- Show available stock per rice in dropdown -->
                <select name="management_id"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                    required>
                    <option value="">-- Select Rice --</option>
                    @foreach($management as $item)
                        <option value="{{ $item->id }}" {{ $item->stock == 0 ? 'disabled' : '' }}>
                            {{ $item->rice_name }} — ₱{{ number_format($item->price_per_kilo, 2) }}/kg
                            — {{ $item->stock }} kg available
                            {{ $item->stock == 0 ? '(Out of Stock)' : '' }}
                        </option>
                    @endforeach
                </select>
                    <br>
                    <br>
                    
                    <!-- BUTTONS -->
                    <div class="flex justify-between">
                        <a href="{{ route('dashboard') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Back
                        </a>
                        <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                            Add Order
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>