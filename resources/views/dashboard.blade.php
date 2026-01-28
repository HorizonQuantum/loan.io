<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <div class="mt-1">
            <span class="px-2 py-1 text-xs rounded-full 
                @if(auth()->user()->role == 'admin') bg-purple-100 text-purple-800
                @elseif(auth()->user()->role == 'officer') bg-blue-100 text-blue-800
                @else bg-green-100 text-green-800 @endif">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-lg">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
            @endif

            <!-- Role-based Dashboard Content -->
            @if(auth()->user()->role == 'admin')
                @include('dashboard.admin')
            @elseif(auth()->user()->role == 'officer')
                @include('dashboard.officer')
            @else
                @include('dashboard.borrower')
            @endif
        </div>
    </div>
</x-app-layout>