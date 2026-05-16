<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Dashboard Customer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Card -->
            <div class="glass-card p-8 rounded-2xl mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                        <p class="text-gray-400">Kelola pesanan Anda dengan mudah</p>
                    </div>
                    <div class="hidden md:block">
                        <a href="{{ route('customer.pesan') }}" class="btn-gradient px-6 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform flex items-center space-x-2">
                            <!-- Plus Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Buat Pesanan Baru</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="glass-card p-6 rounded-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                            <!-- Package Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-gray-400 text-sm">Total Pesanan</div>
                            <div class="text-3xl font-bold text-white">{{ $totalOrder }}</div>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                            <!-- Dollar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-gray-400 text-sm">Total Belanja</div>
                            <div class="text-3xl font-bold text-white">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl md:hidden">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                            <!-- Plus Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <div>
                            <a href="{{ route('customer.pesan') }}" class="text-white font-semibold">
                                <div class="text-sm">Buat Pesanan</div>
                                <div class="text-lg">Klik Disini</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-border-dark flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <!-- Clock Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Riwayat Pembelian
                    </h3>
                    <a href="{{ route('customer.orders') }}" class="text-primary hover:text-secondary font-semibold flex items-center">
                        Lihat Semua
                        <!-- Arrow Right Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 ml-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
                
                @if($pesanans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-dark-hover/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Kode Order</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Total</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-dark">
                                @foreach($pesanans as $pesanan)
                                    <tr class="hover:bg-dark-hover/30 transition">
                                        <td class="px-6 py-4 text-white font-medium">{{ $pesanan->kode_unik }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $pesanan->tanggal_pesanan->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-white font-semibold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($pesanan->status == 'pending') bg-yellow-500/20 text-yellow-400
                                                @elseif($pesanan->status == 'diproses') bg-blue-500/20 text-blue-400
                                                @elseif($pesanan->status == 'selesai') bg-green-500/20 text-green-400
                                                @else bg-red-500/20 text-red-400
                                                @endif">
                                                @if($pesanan->status == 'pending')
                                                    ⏳ Pending
                                                @elseif($pesanan->status == 'diproses')
                                                    🔄 Diproses
                                                @elseif($pesanan->status == 'selesai')
                                                    ✅ Selesai
                                                @else
                                                    ❌ Dibatalkan
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('customer.orders') }}" class="text-primary hover:text-secondary font-medium flex items-center">
                                                Detail
                                                <!-- Arrow Right Icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 ml-1">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <!-- Package Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24 mx-auto text-gray-600 mb-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <p class="text-gray-400 mb-6">Belum ada pesanan</p>
                        <a href="{{ route('customer.pesan') }}" class="btn-gradient inline-block px-6 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform">
                            Buat Pesanan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>