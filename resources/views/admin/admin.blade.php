<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <a href="#" class="block p-4 bg-gray-100 rounded">Vendor Registration</a>
            <a href="#" class="block p-4 bg-gray-100 rounded">Asset Code</a>
            <a href="#" class="block p-4 bg-gray-100 rounded">Purchase Order</a>
            <a href="#" class="block p-4 bg-gray-100 rounded">Purchase Processing Documents</a>
            <a class="nav-link" href="{{ route('vendors.index') }}">Vendor List</a>
        </div>
    </div>
</x-app-layout>
