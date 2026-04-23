<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rice Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                <!-- SUCCESS MESSAGE -->
                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM -->
                <form action="{{ isset($editManagement) ? route('management.update', $editManagement->id) : route('management.store') }}" method="POST">
                    @csrf
                    @if(isset($editManagement))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Rice Name</label>
                        <input type="text" name="rice_name"
                            value="{{ isset($editManagement) ? $editManagement->rice_name : '' }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                            placeholder="Enter rice name" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Category</label>
                        <input type="text" name="category"
                            value="{{ isset($editManagement) ? $editManagement->category : '' }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                            placeholder="Enter category" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Price Per Kilo</label>
                        <input type="number" name="price_per_kilo"
                            value="{{ isset($editManagement) ? $editManagement->price_per_kilo : '' }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                            placeholder="Enter price per kilo" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Stock</label>
                        <input type="number" name="stock"
                            value="{{ isset($editManagement) ? $editManagement->stock : '' }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                            placeholder="Enter stock" required>
                    </div>

                    <div class="flex justify-between">
                        @if(isset($editManagement))
                            <a href="{{ route('management.create') }}"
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
                            class="{{ isset($editManagement) ? 'bg-green-500 hover:bg-green-600' : 'bg-blue-500 hover:bg-blue-600' }} text-white px-4 py-2 rounded">
                            {{ isset($editManagement) ? 'Update Rice' : 'Add Rice' }}
                        </button>
                    </div>

                </form>

                <!-- TABLE -->
                <div class="mt-8 overflow-x-auto">
                    <table class="w-full border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border px-4 py-2">ID</th>
                                <th class="border px-4 py-2">Rice Name</th>
                                <th class="border px-4 py-2">Category</th>
                                <th class="border px-4 py-2">Price/Kilo</th>
                                <th class="border px-4 py-2">Stock</th>
                                <th class="border px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($managements as $item)
                                <tr>
                                    <td class="border px-4 py-2">{{ $item->id }}</td>
                                    <td class="border px-4 py-2">{{ $item->rice_name }}</td>
                                    <td class="border px-4 py-2">{{ $item->category }}</td>
                                    <td class="border px-4 py-2">₱{{ number_format($item->price_per_kilo, 2) }}</td>
                                    <td class="border px-4 py-2">{{ $item->stock }} kg</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('management.create') }}?edit={{ $item->id }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                                Edit
                                            </a>
                                            <form action="{{ route('management.destroy', $item->id) }}" method="POST"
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
                                        No rice added yet.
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