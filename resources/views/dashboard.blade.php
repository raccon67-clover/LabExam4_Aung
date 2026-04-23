<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
{{ __('Main Menu') }}
</h2>
</x-slot>
<div class="py-12">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
<h3 class="text-lg font-bold mb-4">Rice Management</h3>

<div class="flex gap-4">

<a href="{{ route('management.create') }}"
class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
Add Rice
</a>

<a href="{{ route('order.create') }}"
class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
Create Order
</a>

<a href="{{ route('order.index') }}"
class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2
rounded">
View Orders
</a>

<a href="{{ route('payment.create') }}"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
Manage Payments
</a>

</div>
</div>

        </div>
    </div>
</x-app-layout>
