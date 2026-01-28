<div class="space-y-6">
    <!-- HEADER -->
    <div>
        <h3 class="text-lg font-semibold text-gray-900">Dashboard Peminjam</h3>
        <p class="text-sm text-gray-600">Kelola peminjaman alat Anda</p>
    </div>

    <!-- STATS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Total Borrowings -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Peminjaman</p>
                    <p class="text-2xl font-bold">{{ $my_borrowings }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.my') }}" class="text-blue-600 text-sm hover:underline">Lihat riwayat →</a>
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
                <a href="{{ route('borrowings.my') }}?status=pending" class="text-yellow-600 text-sm hover:underline">Cek status →</a>
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-toolbox text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Sedang Dipinjam</p>
                    <p class="text-2xl font-bold">{{ $active_borrowings }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('borrowings.my') }}?status=approved" class="text-green-600 text-sm hover:underline">Lihat detail →</a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- BORROW NEW TOOL -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h4 class="font-semibold text-gray-800">Pinjam Alat Baru</h4>
                <p class="text-sm text-gray-600">Ajukan peminjaman alat yang tersedia</p>
            </div>
            <div class="p-6">
                <div class="text-center py-8">
                    <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
                    <h5 class="font-medium text-gray-700">Cari Alat yang Tersedia</h5>
                    <p class="text-sm text-gray-500 mb-6">Temukan alat yang Anda butuhkan dan ajukan peminjaman</p>
                    <a href="{{ route('items.available') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-search mr-2"></i> Jelajahi Alat Tersedia
                    </a>
                </div>
                
                @if(session('cart') && count(session('cart')) > 0)
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium">Keranjang Peminjaman</p>
                            <p class="text-sm text-gray-600">Anda memiliki {{ count(session('cart')) }} item di keranjang</p>
                        </div>
                        <div class="space-x-2">
                            <a href="{{ route('cart.view') }}" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                Lihat Keranjang
                            </a>
                            <a href="{{ route('borrowings.create') }}" class="px-3 py-1 text-sm bg-green-600 text-white rounded hover:bg-green-700">
                                Ajukan Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- RECENT BORROWINGS -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h4 class="font-semibold text-gray-800">Peminjaman Terbaru</h4>
            </div>
            <div class="divide-y max-h-96 overflow-y-auto">
                @forelse($recent_borrowings as $borrowing)
                <div class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-sm">{{ $borrowing->borrow_code }}</p>
                            <p class="text-xs text-gray-500">{{ $borrowing->borrow_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $borrowing->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                   ($borrowing->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($borrowing->status == 'returned' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst($borrowing->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <p class="text-sm text-gray-600">{{ $borrowing->borrowingDetails->count() }} item</p>
                        <div class="mt-2">
                            <a href="{{ route('borrowings.my-detail', $borrowing) }}" class="text-blue-600 text-xs hover:underline">Detail →</a>
                            @if($borrowing->status == 'approved')
                            <a href="{{ route('borrowings.request-return', $borrowing) }}" class="ml-3 text-green-600 text-xs hover:underline">Ajukan Pengembalian</a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-2xl mb-2"></i>
                    <p class="text-sm">Belum ada peminjaman</p>
                </div>
                @endforelse
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t">
                <a href="{{ route('borrowings.my') }}" class="text-sm text-gray-600 hover:text-gray-900">Lihat semua riwayat →</a>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- HOW TO BORROW -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Cara Meminjam</h4>
            <ul class="space-y-3">
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs mr-3">1</span>
                    <span class="text-sm">Cari alat yang tersedia</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs mr-3">2</span>
                    <span class="text-sm">Tambahkan ke keranjang peminjaman</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs mr-3">3</span>
                    <span class="text-sm">Ajukan peminjaman dan tunggu persetujuan</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs mr-3">4</span>
                    <span class="text-sm">Ambil alat setelah disetujui</span>
                </li>
            </ul>
        </div>

        <!-- IMPORTANT NOTES -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-semibold text-gray-800 mb-4">Catatan Penting</h4>
            <div class="space-y-3">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-yellow-500 mt-0.5 mr-3"></i>
                    <p class="text-sm">Peminjaman harus dikembalikan tepat waktu untuk menghindari denda</p>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-yellow-500 mt-0.5 mr-3"></i>
                    <p class="text-sm">Jaga alat dengan baik selama masa peminjaman</p>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-yellow-500 mt-0.5 mr-3"></i>
                    <p class="text-sm">Hubungi petugas jika ada kerusakan atau masalah</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('profile.edit') }}" class="text-blue-600 text-sm hover:underline">Update profil dan kontak Anda →</a>
            </div>
        </div>
    </div>
</div>