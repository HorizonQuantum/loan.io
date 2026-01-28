<div class="space-y-6">
    <!-- HEADER -->
    <div>
        <h3 class="text-lg font-semibold text-gray-900">Dashboard Petugas</h3>
        <p class="text-sm text-gray-600">Manajemen peminjaman dan pengembalian</p>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Pending Approvals -->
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
                <a href="{{ route('borrowings.pending') }}" class="text-yellow-600 text-sm hover:underline">Review sekarang →</a>
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-clipboard-check text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Peminjaman Aktif</p>
                    <p class="text-2xl font-bold">{{ $active_borrowings }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.approved') }}" class="text-green-600 text-sm hover:underline">Lihat semua →</a>
            </div>
        </div>

        <!-- Due Today -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-calendar-day text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Jatuh Tempo Hari Ini</p>
                    <p class="text-2xl font-bold">{{ $today_returns }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('returns.create') }}" class="text-blue-600 text-sm hover:underline">Catat pengembalian →</a>
            </div>
        </div>

        <!-- Overdue -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Terlambat Kembali</p>
                    <p class="text-2xl font-bold">{{ $overdue_borrowings ?? 0 }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.index') }}?status=late" class="text-red-600 text-sm hover:underline">Tindak lanjuti →</a>
            </div>
        </div>
    </div>

    <!-- TWO COLUMNS LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- PENDING APPROVALS -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h4 class="font-semibold text-gray-800">Peminjaman Menunggu Persetujuan</h4>
                <p class="text-sm text-gray-600">Segera tinjau dan setujui</p>
            </div>
            <div class="divide-y">
                @forelse($recent_borrowings as $borrowing)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium">{{ $borrowing->borrow_code }}</p>
                            <p class="text-sm text-gray-600">{{ $borrowing->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $borrowing->total_items }} item</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">{{ $borrowing->created_at->diffForHumans() }}</p>
                            <div class="mt-2 space-x-2">
                                <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('borrowings.show', $borrowing) }}" class="text-blue-600 text-sm hover:underline">Lihat detail →</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-check-circle text-3xl mb-2"></i>
                    <p>Tidak ada peminjaman yang menunggu</p>
                </div>
                @endforelse
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t">
                <a href="{{ route('borrowings.pending') }}" class="text-sm text-gray-600 hover:text-gray-900">Lihat semua yang pending →</a>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="space-y-4">
            <!-- RECORD RETURN -->
            <div class="bg-white rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Pencatatan Pengembalian</h4>
                <p class="text-sm text-gray-600 mb-4">Catat pengembalian alat dan hitung denda jika ada</p>
                <a href="{{ route('returns.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    <i class="fas fa-undo mr-2"></i> Catat Pengembalian
                </a>
            </div>

            <!-- CHECK STOCK -->
            <div class="bg-white rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Cek Stok Alat</h4>
                <p class="text-sm text-gray-600 mb-4">Periksa dan update stok alat yang tersedia</p>
                <a href="{{ route('items.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    <i class="fas fa-toolbox mr-2"></i> Lihat Daftar Alat
                </a>
            </div>

            <!-- PRINT REPORT -->
            <div class="bg-white rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Laporan Harian</h4>
                <p class="text-sm text-gray-600 mb-4">Generate laporan peminjaman hari ini</p>
                <a href="{{ route('reports.daily') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                    <i class="fas fa-print mr-2"></i> Cetak Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- TODAY'S ACTIVITY -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h4 class="font-semibold text-gray-800">Aktivitas Hari Ini</h4>
        </div>
        <div class="px-6 py-4">
            <div class="flex items-center justify-between mb-4">
                <div class="text-center">
                    <p class="text-2xl font-bold text-green-600">{{ $active_borrowings }}</p>
                    <p class="text-sm text-gray-600">Disetujui</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-yellow-600">{{ $pending_borrowings }}</p>
                    <p class="text-sm text-gray-600">Menunggu</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-blue-600">{{ $today_returns }}</p>
                    <p class="text-sm text-gray-600">Dikembalikan</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-red-600">{{ $overdue_borrowings ?? 0 }}</p>
                    <p class="text-sm text-gray-600">Terlambat</p>
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('reports.daily') }}" class="text-blue-600 text-sm hover:underline">Lihat laporan detail hari ini →</a>
            </div>
        </div>
    </div>
</div>