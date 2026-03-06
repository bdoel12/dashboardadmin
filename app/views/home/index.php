<div class="animate-fade-in" style="animation-delay: 0.1s;">
    <h1 class="text-2xl font-bold text-slate-800">Ringkasan Koperasi</h1>
    <p class="text-slate-500 text-sm mt-1">Pantau performa simpan pinjam dan aktivitas anggota hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in" style="animation-delay: 0.2s;">
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-default">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Anggota</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">
                    <?= isset($data['total_anggota']) ? number_format($data['total_anggota'], 0, ',', '.') : '0'; ?>
                </h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-emerald-500 font-medium flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> Aktif</span>
            <span class="text-slate-400 ml-2">di sistem</span>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-default">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Simpanan</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">
                    Rp <?= isset($data['total_simpanan']) ? number_format($data['total_simpanan'], 0, ',', '.') : '0'; ?>
                </h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500">
                <i class="fa-solid fa-vault"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-emerald-500 font-medium flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> Aman</span>
            <span class="text-slate-400 ml-2">tercatat di kas</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-default">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Total Pinjaman Aktif</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp 1.8M</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-red-500 font-medium flex items-center gap-1"><i class="fa-solid fa-arrow-trend-down"></i> -2.1%</span>
            <span class="text-slate-400 ml-2">kredit macet turun</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-default">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-slate-500 text-sm font-medium">Sisa Hasil Usaha (SHU)</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">Rp 350Jt</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-koperasi-50 flex items-center justify-center text-koperasi-500">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-emerald-500 font-medium flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> +18%</span>
            <span class="text-slate-400 ml-2">target tahunan</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in" style="animation-delay: 0.3s;">
    
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Statistik Keuangan Tahun Ini</h2>
            <button class="text-sm px-3 py-1 bg-slate-50 text-slate-600 rounded-md border border-slate-200 hover:bg-slate-100 transition-colors">Unduh Laporan</button>
        </div>
        <div class="relative h-72 w-full">
            <canvas id="financeChart"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Transaksi Terakhir</h2>
            <a href="#" class="text-sm text-koperasi-600 hover:underline">Lihat Semua</a>
        </div>
        
        <div class="flex-1 space-y-4">
            <?php if(isset($data['trx_terakhir']) && !empty($data['trx_terakhir'])) : ?>
                <?php foreach($data['trx_terakhir'] as $trx) : ?>
                <div class="flex items-center gap-4 p-3 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer group">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-slate-800"><?= $trx['nama_anggota'] ?? 'Anggota'; ?></h4>
                        <p class="text-xs text-slate-500"><?= $trx['jenis_transaksi'] ?? 'Transaksi'; ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-emerald-600">+Rp <?= number_format($trx['nominal'] ?? 0, 0, ',', '.'); ?></p>
                        <p class="text-xs text-slate-400"><?= $trx['tanggal'] ?? 'Hari ini'; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-sm text-slate-400 text-center py-4">Belum ada data transaksi.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in" style="animation-delay: 0.4s;">
    
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col items-center">
        <div class="w-full flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Pencapaian SHU</h2>
            <i class="fa-solid fa-ellipsis-vertical text-slate-400 cursor-pointer hover:text-slate-600"></i>
        </div>
        
        <div class="relative w-48 h-48 mt-2">
            <canvas id="circleChart"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-3xl font-extrabold text-koperasi-600">78%</span>
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wider mt-1">Tercapai</span>
            </div>
        </div>
        
        <div class="mt-8 w-full text-center">
            <p class="text-sm text-slate-500">Telah terkumpul <span class="font-bold text-slate-700">Rp 350 Juta</span> dari target tahunan sebesar <span class="font-bold text-slate-700">Rp 450 Juta</span>.</p>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Data Barang (Unit Usaha)</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola stok dan harga barang toko koperasi.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-slate-50 text-slate-600 rounded-lg border border-slate-200 hover:bg-slate-100 transition-colors text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                <button class="px-4 py-2 bg-koperasi-500 text-white rounded-lg hover:bg-koperasi-600 transition-colors shadow-sm text-sm font-medium flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Tambah Barang
                </button>
            </div>
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-100">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm border-b border-slate-200">
                        <th class="py-3 px-4 font-semibold">Kode</th>
                        <th class="py-3 px-4 font-semibold">Nama Barang</th>
                        <th class="py-3 px-4 font-semibold">Kategori</th>
                        <th class="py-3 px-4 font-semibold text-right">Harga Jual</th>
                        <th class="py-3 px-4 font-semibold text-center">Stok</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    <?php if(isset($data['barang']) && !empty($data['barang'])) : ?>
                        <?php foreach($data['barang'] as $brg) : ?>
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="py-3 px-4 font-medium text-slate-800"><?= htmlspecialchars($brg['kode']); ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($brg['nama']); ?></td>
                                <td class="py-3 px-4 text-slate-400 italic">Umum</td>
                                <td class="py-3 px-4 text-right font-medium">Rp <?= number_format($brg['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="py-3 px-4 text-center font-medium <?= ($brg['stok'] <= $brg['min_stok']) ? 'text-amber-600' : ''; ?>">
                                    <?= $brg['stok']; ?>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <?php if($brg['stok'] == 0) : ?>
                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Habis</span>
                                    <?php elseif($brg['stok'] <= $brg['min_stok']) : ?>
                                        <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-semibold">Menipis</span>
                                    <?php else : ?>
                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tersedia</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <button class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors"><i class="fa-solid fa-pen text-xs"></i></button>
                                        <button class="w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors"><i class="fa-solid fa-trash text-xs"></i></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="py-4 px-4 text-center text-slate-400">Data barang belum tersedia.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="flex justify-between items-center mt-6">
            <p class="text-xs text-slate-500">Menampilkan dari total barang yang ada</p>
            <div class="flex gap-1">
                <button class="w-8 h-8 rounded-md border border-slate-200 text-slate-400 flex items-center justify-center cursor-not-allowed bg-slate-50"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                <button class="w-8 h-8 rounded-md bg-koperasi-500 text-white flex items-center justify-center text-sm font-medium shadow-sm">1</button>
                <button class="w-8 h-8 rounded-md border border-slate-200 text-slate-600 flex items-center justify-center hover:bg-slate-50 transition-colors"><i class="fa-solid fa-chevron-right text-xs"></i></button>
            </div>
        </div>
    </div>
</div>