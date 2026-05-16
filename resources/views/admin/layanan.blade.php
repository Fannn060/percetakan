<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            {{ __('Kelola Layanan') }}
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
                <div class="p-6 border-b border-border-dark flex items-center justify-between">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <!-- Tag Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        Daftar Layanan
                    </h3>
                    <button onclick="openModal()" class="btn-gradient px-6 py-2.5 rounded-xl text-white font-semibold text-sm hover:scale-105 transition-transform flex items-center space-x-2">
                        <!-- Plus Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Tambah Layanan</span>
                    </button>
                </div>

                @if($layanans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-dark-hover/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Nama Layanan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Satuan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Harga</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Keterangan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-300">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-dark">
                                @foreach($layanans as $layanan)
                                    <tr class="hover:bg-dark-hover/30 transition">
                                        <td class="px-6 py-4 text-white font-medium">{{ $layanan->nama_layanan }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $layanan->satuan }}</td>
                                        <td class="px-6 py-4 text-white font-semibold">Rp {{ number_format($layanan->harga_per_unit, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-gray-400">{{ $layanan->keterangan }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <!-- Edit Button -->
                                                <button onclick='openModal({{ json_encode($layanan) }})' 
                                                    class="p-2 text-blue-400 hover:text-blue-300 transition"
                                                    title="Edit Layanan">
                                                    <!-- Pencil Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                </button>

                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.layanan.delete', $layanan->id) }}" method="POST" class="inline" 
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan {{ $layanan->nama_layanan }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                        class="p-2 text-red-400 hover:text-red-300 transition"
                                                        title="Hapus Layanan">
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
                        {{ $layanans->links() }}
                    </div>
                @else
                    <div class="p-12 text-center">
                        <!-- Tag Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24 mx-auto text-gray-600 mb-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        <p class="text-gray-400 mb-6">Belum ada layanan</p>
                        <button onclick="openModal()" class="btn-gradient px-6 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform inline-flex items-center space-x-2">
                            <!-- Plus Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Layanan Pertama</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Form Tambah/Edit Layanan -->
    <div id="layananModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass-card rounded-2xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 id="modalTitle" class="text-2xl font-bold text-white flex items-center">
                    <!-- Plus Icon for Create, Pencil for Edit -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Layanan
                </h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white text-2xl">
                    <!-- X Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="layananForm" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" id="layananId" name="id">
                <input type="hidden" id="methodField" name="_method" value="POST">

                <!-- Nama Layanan -->
                <div>
                    <label class="block text-gray-200 font-semibold mb-2">Nama Layanan <span class="text-red-400">*</span></label>
                    <input type="text" id="nama_layanan" name="nama_layanan" required
                        class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white"
                        placeholder="Contoh: Cetak Dokumen A4">
                </div>

                <!-- Satuan -->
                <div>
                    <label class="block text-gray-200 font-semibold mb-2">Satuan <span class="text-red-400">*</span></label>
                    <input type="text" id="satuan" name="satuan" required
                        class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white"
                        placeholder="Contoh: lembar, meter, pcs, box">
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-gray-200 font-semibold mb-2">Harga Per Unit <span class="text-red-400">*</span></label>
                    <input type="number" id="harga_per_unit" name="harga_per_unit" required min="0"
                        class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white"
                        placeholder="Contoh: 500">
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-gray-200 font-semibold mb-2">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                        class="w-full px-4 py-3 bg-dark-card border border-border-dark rounded-xl focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 text-white"
                        placeholder="Deskripsi layanan..."></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" onclick="closeModal()" 
                        class="px-6 py-3 border border-border-dark rounded-xl text-gray-300 hover:bg-dark-hover transition font-semibold flex items-center space-x-2">
                        <!-- X Circle Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button type="submit" 
                        class="btn-gradient px-8 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform flex items-center space-x-2">
                        <!-- Save Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                        </svg>
                        <span>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(data = null) {
            const modal = document.getElementById('layananModal');
            const form = document.getElementById('layananForm');
            const modalTitle = document.getElementById('modalTitle');
            const methodField = document.getElementById('methodField');
            
            if (data) {
                form.action = "{{ route('admin.layanan.update', ':id') }}".replace(':id', data.id);
                modalTitle.textContent = 'Edit Layanan';
                methodField.value = 'PATCH';
                
                document.getElementById('layananId').value = data.id;
                document.getElementById('nama_layanan').value = data.nama_layanan;
                document.getElementById('satuan').value = data.satuan;
                document.getElementById('harga_per_unit').value = data.harga_per_unit;
                document.getElementById('keterangan').value = data.keterangan || '';
            } else {
                form.action = "{{ route('admin.layanan.store') }}";
                modalTitle.textContent = 'Tambah Layanan';
                methodField.value = 'POST';
                
                form.reset();
                document.getElementById('layananId').value = '';
            }
            
            modal.classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('layananModal').classList.add('hidden');
        }

        document.getElementById('layananModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</x-app-layout>