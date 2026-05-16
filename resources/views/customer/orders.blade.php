<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Pesanan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="glass-card p-4 rounded-xl mb-6 border-l-4 border-green-500">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl">✅</span>
                        <span class="text-white">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-border-dark flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white">Daftar Pesanan</h3>
                    <a href="{{ route('customer.pesan') }}" class="btn-gradient px-4 py-2 rounded-lg text-white font-semibold text-sm">
                        + Buat Pesanan Baru
                    </a>
                </div>

                @if($pesanans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-dark-hover/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Kode Order</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Layanan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Total</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Status</th>
                                   
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-dark">
                                @foreach($pesanans as $pesanan)
                                    <tr class="hover:bg-dark-hover/30 transition">
                                        <td class="px-6 py-4 text-white font-medium">{{ $pesanan->kode_unik }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $pesanan->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-400">
                                            @foreach($pesanan->detailPesanan as $detail)
                                                {{ $detail->layanan->nama_layanan }}
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4 text-white font-semibold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                @if($pesanan->status == 'pending') bg-yellow-500/20 text-yellow-400
                                                @elseif($pesanan->status == 'diproses') bg-blue-500/20 text-blue-400
                                                @elseif($pesanan->status == 'selesai') bg-green-500/20 text-green-400
                                                @else bg-gray-500/20 text-gray-400
                                                @endif">
                                                {{ ucfirst($pesanan->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                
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
                        <div class="text-6xl mb-4">📦</div>
                        <p class="text-gray-400 mb-6">Anda belum memiliki pesanan</p>
                        <a href="{{ route('customer.pesan') }}" class="btn-gradient inline-block px-6 py-3 rounded-xl text-white font-semibold">
                            Buat Pesanan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>