<x-app-layout>
    <div class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl font-bold text-white mb-4">Layanan Kami</h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">Pilih layanan yang sesuai dengan kebutuhan Anda</p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($layanans as $layanan)
                    <div class="glass-card p-8 rounded-2xl hover:scale-105 transition-transform group">
                        <!-- Icon -->
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            @if(str_contains(strtolower($layanan->nama_layanan), 'dokumen'))
                                <span class="text-3xl">📄</span>
                            @elseif(str_contains(strtolower($layanan->nama_layanan), 'banner'))
                                <span class="text-3xl">🎪</span>
                            @elseif(str_contains(strtolower($layanan->nama_layanan), 'kaos'))
                                <span class="text-3xl">👕</span>
                            @elseif(str_contains(strtolower($layanan->nama_layanan), 'kartu'))
                                <span class="text-3xl">💳</span>
                            @else
                                <span class="text-3xl">🏷️</span>
                            @endif
                        </div>

                        <!-- Content -->
                        <h3 class="text-2xl font-bold text-white mb-3">{{ $layanan->nama_layanan }}</h3>
                        <p class="text-gray-400 mb-4">{{ $layanan->keterangan }}</p>
                        
                        <!-- Price -->
                        <div class="flex items-baseline mb-6">
                            <span class="text-3xl font-bold text-gradient">Rp {{ number_format($layanan->harga_per_unit, 0, ',', '.') }}</span>
                            <span class="text-gray-500 ml-2">/{{ $layanan->satuan }}</span>
                        </div>

                        <!-- CTA Button -->
                        @auth
                            <a href="{{ route('customer.pesan') }}" 
                               class="block w-full btn-gradient py-3 rounded-xl text-white font-semibold text-center hover:scale-105 transition-transform">
                                Pesan Sekarang
                            </a>
                        @else
                            <a href="{{ route('register') }}" 
                               class="block w-full px-4 py-3 rounded-xl border border-border-dark bg-dark-hover/50 text-white font-semibold text-center hover:bg-dark-hover transition">
                                Login untuk Pesan
                            </a>
                        @endauth
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <div class="text-6xl mb-4">🏷️</div>
                        <p class="text-gray-400 text-xl">Belum ada layanan yang tersedia</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>