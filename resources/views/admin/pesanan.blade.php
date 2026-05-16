<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Manajemen Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="glass-card p-4 rounded-xl mb-6 border-l-4 border-green-500">
                    <div class="flex items-center space-x-3">
                        <!-- Check Circle Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-green-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-white">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-border-dark">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <!-- List Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        Daftar Semua Pesanan
                    </h3>
                </div>

                @if($pesanans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-dark-hover/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Kode</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Customer</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Layanan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Total</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-dark">
                                @foreach($pesanans as $pesanan)
                                    <tr class="hover:bg-dark-hover/30 transition">
                                        <td class="px-6 py-4 text-white font-medium">{{ $pesanan->kode_unik }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $pesanan->user->name }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $pesanan->tanggal_pesanan->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-400">
                                            @foreach($pesanan->detailPesanan as $detail)
                                                <div class="text-white">{{ $detail->layanan->nama_layanan }}</div>
                                                <div class="text-xs text-gray-500">Ukuran: {{ $detail->ukuran }}, Qty: {{ $detail->jumlah }}</div>
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4 text-white font-semibold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <!-- Status Badge dengan Icon SVG -->
                                            @if($pesanan->status == 'pending')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400">
                                                    <!-- Clock Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Pending
                                                </span>
                                            @elseif($pesanan->status == 'diproses')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-400">
                                                    <!-- Arrow Path Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                    </svg>
                                                    Diproses
                                                </span>
                                            @elseif($pesanan->status == 'selesai')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400">
                                                    <!-- Check Circle Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Selesai
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400">
                                                    <!-- X Circle Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    Dibatalkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <!-- Update Status Dropdown -->
                                                <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" onchange="this.form.submit()" 
                                                        class="px-3 py-1.5 rounded-lg bg-dark-card border border-border-dark text-white text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                                                        <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                                        <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>🔄 Diproses</option>
                                                        <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                                        <option value="dibatalkan" {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                                                    </select>
                                                </form>

                                                <!-- Download File -->
                                                @foreach($pesanan->detailPesanan as $detail)
                                                    @if($detail->file_upload)
                                                        <a href="{{ asset('storage/orders/' . $detail->file_upload) }}" 
                                                            target="_blank" 
                                                            class="p-2 text-primary hover:text-secondary transition"
                                                            title="Download File">
                                                            <!-- Download Icon -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                            </svg>
                                                        </a>
                                                    @endif
                                                @endforeach

                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.pesanan.delete', $pesanan->id) }}" method="POST" class="inline" 
                                                    onsubmit="return confirm('⚠️ Apakah Anda yakin ingin menghapus pesanan {{ $pesanan->kode_unik }}? Data yang dihapus tidak dapat dikembalikan!')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                        class="p-2 text-red-400 hover:text-red-300 transition"
                                                        title="Hapus Pesanan">
                                                        <!-- Trash Icon -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 border-t border-border-dark">
                        {{ $pesanans->links() }}
                    </div>
                @else
                    <div class="p-12 text-center">
                        <!-- Package Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24 mx-auto text-gray-600 mb-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <p class="text-gray-400">Belum ada pesanan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>