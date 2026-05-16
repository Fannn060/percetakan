<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Penjualan -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                            <!-- Dollar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex items-center text-green-400 text-sm font-semibold">
                            <!-- Arrow Up Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                            12%
                        </div>
                    </div>
                    <div class="text-gray-400 text-sm mb-1">Total Penjualan (Bulan Ini)</div>
                    <div class="text-3xl font-bold text-white">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                </div>

                <!-- Total Pesanan -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                            <!-- Package Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                        </div>
                        <span class="text-blue-400 text-sm font-semibold">44 transaksi</span>
                    </div>
                    <div class="text-gray-400 text-sm mb-1">Total Pesanan</div>
                    <div class="text-3xl font-bold text-white">{{ $totalPesanan }}</div>
                </div>

                <!-- Pesanan Pending -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center">
                            <!-- Clock Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-yellow-400 text-sm font-semibold">Perlu diproses</span>
                    </div>
                    <div class="text-gray-400 text-sm mb-1">Pesanan Pending</div>
                    <div class="text-3xl font-bold text-white">{{ $pendingCount }}</div>
                </div>

                <!-- Total Customer -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center">
                            <!-- Users Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </div>
                        <span class="text-purple-400 text-sm font-semibold">12 kategori</span>
                    </div>
                    <div class="text-gray-400 text-sm mb-1">Total Customer</div>
                    <div class="text-3xl font-bold text-white">{{ $totalCustomer }}</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Penjualan per Bulan -->
                <div class="glass-card p-6 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Penjualan per Bulan</h3>
                        <button class="text-gray-400 hover:text-white transition">
                            <!-- Chart Bar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </button>
                    </div>
                    <canvas id="penjualanChart" height="250"></canvas>
                </div>

                <!-- Status Pesanan -->
                <div class="glass-card p-6 rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Status Pesanan</h3>
                        <button class="text-gray-400 hover:text-white transition">
                            <!-- Chart Pie Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                            </svg>
                        </button>
                    </div>
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>

            <!-- Top Layanan & Pesanan Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top 5 Layanan -->
                <div class="glass-card p-6 rounded-2xl">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                        <!-- Trophy Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172V9.476c0-1.108-.22-2.162-.618-3.125C13.48 5.293 14.25 4.5 15.375 4.5c.414 0 .815.043 1.203.125a7.483 7.483 0 002.796 0c.388-.082.789-.125 1.203-.125 1.125 0 1.895.793 2.483 1.85.398.963.618 2.017.618 3.125v1.649c0 .621-.504 1.125-1.125 1.125h-.872M7.5 10.875V9.476c0-1.108.22-2.162.618-3.125C8.52 5.293 9.29 4.5 10.415 4.5c.414 0 .815.043 1.203.125a7.483 7.483 0 002.796 0c.388-.082.789-.125 1.203-.125 1.125 0 1.895.793 2.483 1.85.398.963.618 2.017.618 3.125v1.649c0 .621-.504 1.125-1.125 1.125h-.872" />
                        </svg>
                        Top 5 Layanan Terpopuler
                    </h3>
                    <div class="space-y-4">
                        @foreach($topLayanan as $index => $layanan)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-dark-hover/50 hover:bg-dark-hover transition">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center font-bold text-white">
                                        {{ $index + 1 }}
                                    </div>
                                    <span class="text-white font-medium">{{ $layanan->nama_layanan }}</span>
                                </div>
                                <span class="text-primary font-semibold">{{ $layanan->total_terjual }} terjual</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 5 Pesanan Terbaru -->
                <div class="glass-card p-6 rounded-2xl">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                        <!-- List Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                       {{ $pesananTerbaru->count() }} Pesanan Terbaru
                    </h3>
                    <div class="space-y-4">
                        @foreach($pesananTerbaru as $pesanan)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-dark-hover/50 hover:bg-dark-hover transition">
                                <div>
                                    <p class="text-white font-semibold">{{ $pesanan->kode_unik }}</p>
                                    <p class="text-sm text-gray-400">{{ $pesanan->user->name }}</p>
                                </div>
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
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart defaults
            Chart.defaults.color = '#94a3b8';
            Chart.defaults.borderColor = '#1f2937';

            // Penjualan Chart
            const penjualanCtx = document.getElementById('penjualanChart');
            if (penjualanCtx) {
                new Chart(penjualanCtx, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels ?? []),
                        datasets: [{
                            label: 'Penjualan (Rp)',
                            data: @json($chartPenjualan ?? []),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true,
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Status Chart
            const statusCtx = document.getElementById('statusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($statusLabels ?? []),
                        datasets: [{
                            data: @json($statusValues ?? []),
                            backgroundColor: [
                                '#fbbf24',
                                '#3b82f6',
                                '#10b981',
                                '#6b7280'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>