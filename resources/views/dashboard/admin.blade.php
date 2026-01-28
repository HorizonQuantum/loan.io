<div class="space-y-6">
    <!-- HEADER -->
    <div>
        <h3 class="text-lg font-semibold text-gray-900">Dashboard Admin</h3>
        <p class="text-sm text-gray-600">Overview sistem peminjaman alat</p>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Users -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <p class="text-2xl font-bold">{{ $total_users }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('users.index') }}" class="text-blue-600 text-sm hover:underline">Lihat semua →</a>
            </div>
        </div>

        <!-- Total Items -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-toolbox text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Alat</p>
                    <p class="text-2xl font-bold">{{ $total_items }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('items.index') }}" class="text-green-600 text-sm hover:underline">Kelola alat →</a>
            </div>
        </div>

        <!-- Pending Borrowings -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
                    <p class="text-2xl font-bold">{{ $pending_borrowings }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.pending') }}" class="text-yellow-600 text-sm hover:underline">Review →</a>
            </div>
        </div>

        <!-- Total Borrowings -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Peminjaman</p>
                    <p class="text-2xl font-bold">{{ $total_borrowings }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.index') }}" class="text-purple-600 text-sm hover:underline">Lihat semua →</a>
            </div>
        </div>
    </div>

    <!-- TWO COLUMNS LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- RECENT BORROWINGS -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h4 class="font-semibold text-gray-800">Peminjaman Terbaru</h4>
            </div>
            <div class="divide-y">
                @forelse($recent_borrowings as $borrowing)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $borrowing->borrow_code }}</p>
                            <p class="text-sm text-gray-600">{{ $borrowing->user->name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $borrowing->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                   ($borrowing->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($borrowing->status == 'returned' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst($borrowing->status) }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $borrowing->borrow_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('borrowings.show', $borrowing) }}" class="text-blue-600 text-sm hover:underline">Lihat detail →</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-3xl mb-2"></i>
                    <p>Belum ada peminjaman</p>
                </div>
                @endforelse
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t">
                <a href="{{ route('borrowings.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Lihat semua peminjaman →</a>
            </div>
        </div>

        <!-- LOW STOCK ITEMS -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h4 class="font-semibold text-gray-800">Stok Hampir Habis</h4>
                <p class="text-sm text-gray-600">Alat dengan stok tersedia kurang dari 5</p>
            </div>
            <div class="divide-y">
                @forelse($low_stock_items as $item)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $item->name }}</p>
                            <p class="text-sm text-gray-600">{{ $item->category->name ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                Stok: {{ $item->available_stock }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">Total: {{ $item->stock }}</p>
                        </div>
                    </div>
                    <div class="mt-2 flex space-x-2">
                        <a href="{{ route('items.show', $item) }}" class="text-blue-600 text-sm hover:underline">Detail</a>
                        <a href="{{ route('items.edit', $item) }}" class="text-green-600 text-sm hover:underline">Edit Stok</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-check-circle text-3xl mb-2"></i>
                    <p>Semua stok aman</p>
                </div>
                @endforelse
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t">
                <a href="{{ route('items.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Kelola semua alat →</a>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="font-semibold text-gray-800 mb-4">Quick Actions</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('users.create') }}" class="flex items-center p-4 border rounded-lg hover:bg-gray-50">
                <div class="p-3 bg-blue-100 rounded-lg mr-4">
                    <i class="fas fa-user-plus text-blue-600"></i>
                </div>
                <div>
                    <p class="font-medium">Tambah User</p>
                    <p class="text-sm text-gray-600">Buat akun baru</p>
                </div>
            </a>
            <a href="{{ route('items.create') }}" class="flex items-center p-4 border rounded-lg hover:bg-gray-50">
                <div class="p-3 bg-green-100 rounded-lg mr-4">
                    <i class="fas fa-plus-circle text-green-600"></i>
                </div>
                <div>
                    <p class="font-medium">Tambah Alat</p>
                    <p class="text-sm text-gray-600">Tambahkan alat baru</p>
                </div>
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center p-4 border rounded-lg hover:bg-gray-50">
                <div class="p-3 bg-purple-100 rounded-lg mr-4">
                    <i class="fas fa-chart-bar text-purple-600"></i>
                </div>
                <div>
                    <p class="font-medium">Generate Laporan</p>
                    <p class="text-sm text-gray-600">Lihat statistik sistem</p>
                </div>
            </a>
        </div>
    </div>
</div>