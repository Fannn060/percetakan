<x-app-layout>
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-dark-bg via-dark-card to-dark-bg"></div>
        <div class="absolute inset-0 bg-gradient-radial from-primary/20 via-transparent to-transparent"></div>
        
        <!-- Animated Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left animate-fade-in">
                    <div class="inline-block mb-4 px-4 py-2 rounded-full bg-primary/20 border border-primary/30">
                        <div class="flex items-center space-x-2">
                            <!-- Rocket Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            </svg>
                            <span class="text-primary font-semibold text-sm">Cetak Cepat & Berkualitas</span>
                        </div>
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
                        <span class="text-gradient">Cetak Kualitas</span>
                        <br />
                        <span class="text-white glow-text">Terjamin</span>
                    </h1>
                    
                    <p class="text-xl text-gray-400 mb-8 max-w-2xl mx-auto lg:mx-0">
                        Layanan percetakan profesional untuk semua kebutuhan Anda. Dokumen, banner, kaos, kartu nama dengan harga terjangkau dan kualitas terbaik.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="btn-gradient px-8 py-4 rounded-xl text-white font-semibold text-lg glow hover:scale-105 transition-transform flex items-center justify-center space-x-2">
                            <span>Pesan Sekarang</span>
                            <!-- Arrow Right Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('layanan') }}" class="px-8 py-4 rounded-xl border border-border-dark bg-dark-hover/50 text-white font-semibold text-lg hover:bg-dark-hover transition flex items-center justify-center">
                            Lihat Layanan
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mt-12 pt-12 border-t border-border-dark">
                        <div>
                            <div class="text-3xl font-bold text-gradient">5000+</div>
                            <div class="text-gray-400 text-sm mt-1">Pesanan Selesai</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-gradient">1000+</div>
                            <div class="text-gray-400 text-sm mt-1">Pelanggan Puas</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-gradient">24/7</div>
                            <div class="text-gray-400 text-sm mt-1">Layanan Cepat</div>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Hero Image -->
                <div class="relative animate-float hidden lg:block">
                    <div class="relative rounded-2xl overflow-hidden glass-card glow">
                        <img src="https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1632&q=80" 
                             alt="Percetakan" 
                             class="w-full h-auto object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark-bg/50 to-transparent"></div>
                    </div>
                    
                    <!-- Floating Cards -->
                    <div class="absolute -bottom-6 -left-6 glass-card p-4 rounded-xl border border-primary/30">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-lg bg-green-500/20 flex items-center justify-center">
                                <!-- Check Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-green-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-white font-semibold">Kualitas Terbaik</div>
                                <div class="text-gray-400 text-sm">Terjamin 100%</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -top-6 -right-6 glass-card p-4 rounded-xl border border-secondary/30">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-lg bg-blue-500/20 flex items-center justify-center">
                                <!-- Lightning Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <div>
                                <div class="text-white font-semibold">Proses Cepat</div>
                                <div class="text-gray-400 text-sm">1-3 Hari</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 relative">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary/5 to-transparent"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Kenapa Memilih Kami?</h2>
                <p class="text-xl text-gray-400">Kualitas terbaik dengan harga terjangkau</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Lightning Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Proses Cepat</h3>
                    <p class="text-gray-400">Pengerjaan tepat waktu dengan kualitas terbaik. Siap memenuhi deadline Anda.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Diamond Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Kualitas Premium</h3>
                    <p class="text-gray-400">Menggunakan bahan dan mesin terbaik untuk hasil yang sempurna.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Dollar Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Harga Terjangkau</h3>
                    <p class="text-gray-400">Harga kompetitif dengan kualitas maksimal. Banyak promo menarik!</p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Paint Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Desain Profesional</h3>
                    <p class="text-gray-400">Tim desainer berpengalaman siap membantu mewujudkan ide Anda.</p>
                </div>

                <!-- Feature 5 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Truck Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Pengiriman Cepat</h3>
                    <p class="text-gray-400">Layanan pengiriman ke seluruh Indonesia dengan packing aman.</p>
                </div>

                <!-- Feature 6 -->
                <div class="glass-card-hover p-8 rounded-2xl group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <!-- Users Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Layanan 24/7</h3>
                    <p class="text-gray-400">Customer service siap membantu Anda kapan saja dibutuhkan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Layanan Kami</h2>
                <p class="text-xl text-gray-400">Pilih layanan yang sesuai dengan kebutuhan Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Service Card 1 -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-4">
                        <!-- Document Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Cetak Dokumen</h3>
                    <p class="text-gray-400 text-sm mb-4">A4, F4, Letter dengan kualitas cetak tajam</p>
                    <div class="text-primary font-semibold">Mulai Rp 500</div>
                </div>

                <!-- Service Card 2 -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-4">
                        <!-- Flag Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Cetak Banner</h3>
                    <p class="text-gray-400 text-sm mb-4">Berbagai ukuran dengan bahan berkualitas</p>
                    <div class="text-primary font-semibold">Mulai Rp 25.000/m</div>
                </div>

                <!-- Service Card 3 -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center mb-4">
                        <!-- T-Shirt Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Cetak Kaos</h3>
                    <p class="text-gray-400 text-sm mb-4">Sablon DTF dengan bahan premium</p>
                    <div class="text-primary font-semibold">Mulai Rp 75.000</div>
                </div>

                <!-- Service Card 4 -->
                <div class="glass-card p-6 rounded-2xl hover:scale-105 transition-transform cursor-pointer">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center mb-4">
                        <!-- Credit Card Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Kartu Nama</h3>
                    <p class="text-gray-400 text-sm mb-4">Premium & luxury printing</p>
                    <div class="text-primary font-semibold">Mulai Rp 50.000</div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('layanan') }}" class="btn-gradient inline-block px-8 py-4 rounded-xl text-white font-semibold">
                    Lihat Semua Layanan
                    <!-- Arrow Right Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 inline-block ml-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/20 to-secondary/20"></div>
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-radial from-primary/10 via-transparent to-transparent"></div>
        
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Siap untuk Mencetak?</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Hubungi kami sekarang dan dapatkan penawaran terbaik untuk kebutuhan percetakan Anda. Konsultasi gratis!
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('kontak') }}" class="btn-gradient px-8 py-4 rounded-xl text-white font-semibold text-lg hover:scale-105 transition-transform flex items-center justify-center">
                    Hubungi Kami
                    <!-- Arrow Right Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 ml-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-8 py-4 rounded-xl border border-border-dark bg-dark-hover/50 text-white font-semibold text-lg hover:bg-dark-hover transition flex items-center justify-center gap-2">
                    <!-- Chat Bubble Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </section>
</x-app-layout>