<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Buat Pesanan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card rounded-2xl p-8">
                <h3 class="text-2xl font-bold text-white mb-6">Form Pemesanan</h3>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-xl mb-6">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="text-xl">⚠️</span>
                            <span class="font-semibold">Ada kesalahan pada form:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 ml-6">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.pesan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Pilih Layanan -->
                    <div>
                        <label for="layanan_id" class="block text-gray-200 font-semibold mb-2">
                            Pilih Layanan <span class="text-red-400">*</span>
                        </label>
                        <select id="layanan_id" name="layanan_id" required
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition">
                            <option value="">-- Pilih Jenis Cetak --</option>
                            @foreach($layanans as $layanan)
                                <option value="{{ $layanan->id }}" data-nama="{{ $layanan->nama_layanan }}">
                                    {{ $layanan->nama_layanan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Ukuran -->
                    <div>
                        <label for="ukuran" class="block text-gray-200 font-semibold mb-2">
                            Pilih Ukuran <span class="text-red-400">*</span>
                        </label>
                        <select id="ukuran" name="ukuran" required
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition">
                            <option value="">-- Pilih Ukuran --</option>
                            <!-- Opsi akan diisi oleh JavaScript berdasarkan layanan -->
                        </select>
                        <p class="text-sm text-gray-400 mt-2">💡 Pilih "Custom" untuk ukuran khusus</p>
                    </div>

                    <!-- Custom Ukuran (Hidden by default) -->
                    <div id="customUkuran" class="hidden">
                        <label for="custom_ukuran_text" class="block text-gray-200 font-semibold mb-2">
                            Masukkan Ukuran Custom
                        </label>
                        <input type="text" id="custom_ukuran_text" name="custom_ukuran_text"
                            placeholder="Contoh: 1.5x2 meter, 50x70 cm"
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition">
                    </div>

                    <!-- Jumlah -->
                    <div>
                        <label for="jumlah" class="block text-gray-200 font-semibold mb-2">
                            Jumlah <span class="text-red-400">*</span>
                        </label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="1" required
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition">
                    </div>

                    <!-- Estimasi Harga -->
                    <div class="bg-gradient-to-r from-primary to-secondary p-6 rounded-xl">
                        <p class="text-gray-100 text-sm mb-1">Estimasi Harga Total:</p>
                        <p id="estimasiHarga" class="text-4xl font-bold text-white">Rp 0</p>
                        <p class="text-gray-300 text-xs mt-2">*Harga dapat berubah setelah konfirmasi admin</p>
                    </div>

                    <!-- Upload File -->
                    <div>
                        <label for="file_upload" class="block text-gray-200 font-semibold mb-2">
                            Upload File Design <span class="text-red-400">*</span>
                        </label>
                        <input type="file" id="file_upload" name="file_upload" required
                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.cdr,.ai,.psd"
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition">
                        <p class="text-sm text-gray-400 mt-2">📁 Format: JPG, PNG, PDF, DOC, CDR, AI, PSD (Max 20MB)</p>
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label for="catatan" class="block text-gray-200 font-semibold mb-2">
                            Catatan Tambahan
                        </label>
                        <textarea id="catatan" name="catatan" rows="4"
                            placeholder="Tambahkan catatan khusus untuk pesanan Anda..."
                            class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white transition"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-4 pt-6">
                        <a href="{{ route('customer.orders') }}" 
                            class="px-6 py-3 border border-border-dark rounded-xl text-gray-300 hover:bg-dark-hover transition font-semibold">
                            Batal
                        </a>
                        <button type="submit" 
                            class="btn-gradient px-8 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform">
                            Buat Pesanan →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script untuk hitung estimasi harga -->
    <script>
        // Database ukuran dan harga per layanan
        const ukuranPricing = {
            // Cetak Dokumen
            'dokumen': [
                { value: 'A4', label: 'A4 (21 x 29.7 cm)', harga: 500 },
                { value: 'F4', label: 'F4/Folio (21.5 x 33 cm)', harga: 600 },
                { value: 'Letter', label: 'Letter (21.59 x 27.94 cm)', harga: 500 },
                { value: 'A3', label: 'A3 (29.7 x 42 cm)', harga: 1000 },
                { value: 'A5', label: 'A5 (14.8 x 21 cm)', harga: 400 },
                { value: 'Custom', label: 'Custom (Ukuran Sendiri)', harga: 500, custom: true }
            ],
            // Cetak Banner
            'banner': [
                { value: '1x1', label: '1 x 1 meter', harga: 25000 },
                { value: '1x2', label: '1 x 2 meter', harga: 50000 },
                { value: '1x3', label: '1 x 3 meter', harga: 75000 },
                { value: '2x1', label: '2 x 1 meter', harga: 50000 },
                { value: '2x2', label: '2 x 2 meter', harga: 100000 },
                { value: '2x3', label: '2 x 3 meter', harga: 150000 },
                { value: '3x1', label: '3 x 1 meter', harga: 75000 },
                { value: '3x2', label: '3 x 2 meter', harga: 150000 },
                { value: '3x3', label: '3 x 3 meter', harga: 225000 },
                { value: 'Custom', label: 'Custom (Ukuran Sendiri)', harga: 25000, custom: true }
            ],
            // Cetak Kaos
            'kaos': [
                { value: 'S', label: 'Size S', harga: 75000 },
                { value: 'M', label: 'Size M', harga: 75000 },
                { value: 'L', label: 'Size L', harga: 75000 },
                { value: 'XL', label: 'Size XL', harga: 75000 },
                { value: 'XXL', label: 'Size XXL', harga: 85000 },
                { value: 'XXXL', label: 'Size XXXL', harga: 95000 },
                { value: 'Custom', label: 'Custom Size', harga: 75000, custom: true }
            ],
            // Cetak Kartu Nama
            'kartu_nama': [
                { value: 'Standar', label: 'Standar (9 x 5.5 cm) - 1 box (100 pcs)', harga: 50000 },
                { value: 'Premium', label: 'Premium (9 x 5.5 cm) - 1 box (100 pcs)', harga: 75000 },
                { value: 'Luxury', label: 'Luxury (9 x 5.5 cm) - 1 box (100 pcs)', harga: 100000 },
                { value: 'Custom', label: 'Custom Ukuran', harga: 50000, custom: true }
            ],
            // Cetak Brosur/Flyer
            'brosur': [
                { value: 'A5', label: 'A5 (14.8 x 21 cm)', harga: 1500 },
                { value: 'A4', label: 'A4 (21 x 29.7 cm)', harga: 2500 },
                { value: 'DL', label: 'DL (10 x 21 cm)', harga: 1200 },
                { value: 'Custom', label: 'Custom', harga: 1500, custom: true }
            ],
            // Cetak Poster
            'poster': [
                { value: 'A3', label: 'A3 (29.7 x 42 cm)', harga: 15000 },
                { value: 'A2', label: 'A2 (42 x 59.4 cm)', harga: 30000 },
                { value: 'A1', label: 'A1 (59.4 x 84.1 cm)', harga: 60000 },
                { value: 'Custom', label: 'Custom', harga: 15000, custom: true }
            ],
            // Default untuk layanan lain
            'default': [
                { value: 'Standar', label: 'Standar', harga: 10000 },
                { value: 'Medium', label: 'Medium', harga: 25000 },
                { value: 'Large', label: 'Large', harga: 50000 },
                { value: 'Custom', label: 'Custom', harga: 10000, custom: true }
            ]
        };

        // Mapping layanan ke key
        const layananMapping = {
            'dokumen': ['dokumen', 'cetak dokumen', 'print', 'fotocopy', 'print dokumen'],
            'banner': ['banner', 'spanduk', 'baliho', 'cetak banner'],
            'kaos': ['kaos', 'kemeja', 'baju', 'shirt', 'cetak kaos'],
            'kartu_nama': ['kartu nama', 'name card', 'business card', 'cetak kartu'],
            'brosur': ['brosur', 'flyer', 'leaflet', 'selebaran', 'cetak brosur'],
            'poster': ['poster', 'plakat', 'cetak poster']
        };

        const layananSelect = document.getElementById('layanan_id');
        const ukuranSelect = document.getElementById('ukuran');
        const customUkuranDiv = document.getElementById('customUkuran');
        const customUkuranInput = document.getElementById('custom_ukuran_text');
        const jumlahInput = document.getElementById('jumlah');
        const estimasiHarga = document.getElementById('estimasiHarga');
        
        let selectedLayananKey = 'default';

        // Update ukuran saat layanan berubah
        layananSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const namaLayanan = selectedOption.dataset.nama.toLowerCase();
            
            // Tentukan key layanan
            selectedLayananKey = 'default';
            for (const [key, keywords] of Object.entries(layananMapping)) {
                if (keywords.some(keyword => namaLayanan.includes(keyword))) {
                    selectedLayananKey = key;
                    break;
                }
            }
            
            // Update dropdown ukuran
            updateUkuranDropdown();
            hitungEstimasi();
        });

        // Update dropdown ukuran
        function updateUkuranDropdown() {
            const sizes = ukuranPricing[selectedLayananKey] || ukuranPricing['default'];
            
            // Clear options
            ukuranSelect.innerHTML = '<option value="">-- Pilih Ukuran --</option>';
            
            // Add options
            sizes.forEach(size => {
                const option = document.createElement('option');
                option.value = size.value;
                option.textContent = `${size.label} - Rp ${formatRupiah(size.harga)}`;
                option.dataset.harga = size.harga;
                option.dataset.custom = size.custom || false;
                ukuranSelect.appendChild(option);
            });
        }

        // Update saat ukuran berubah
        ukuranSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const isCustom = selectedOption.dataset.custom === 'true';
            
            if (isCustom) {
                customUkuranDiv.classList.remove('hidden');
                customUkuranInput.required = true;
            } else {
                customUkuranDiv.classList.add('hidden');
                customUkuranInput.required = false;
                customUkuranInput.value = '';
            }
            
            hitungEstimasi();
        });

        // Update saat jumlah berubah
        jumlahInput.addEventListener('input', hitungEstimasi);

        // Hitung estimasi harga
        function hitungEstimasi() {
            const selectedOption = ukuranSelect.options[ukuranSelect.selectedIndex];
            const harga = parseInt(selectedOption.dataset.harga) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;
            const total = harga * jumlah;
            
            estimasiHarga.textContent = 'Rp ' + formatRupiah(total);
        }

        // Format rupiah
        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</x-app-layout>