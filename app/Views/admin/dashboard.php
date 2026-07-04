<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <header class="relative bg-white/[0.03] backdrop-blur-xl border border-white/10 p-6 sm:p-8 rounded-3xl shadow-2xl mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 overflow-hidden">
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-2">
                    <span class="bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full">HQ Administrator</span>
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
                    Salman Olfactive
                </h1>
                <p class="text-slate-400 text-sm mt-1">Sistem manajemen katalog produk wewangian premium eksklusif.</p>
            </div>
            
            <div class="relative z-10 flex items-center gap-3 w-full md:w-auto justify-end">
                <a href="/admin/create" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-semibold px-5 py-3 rounded-2xl flex items-center gap-2 shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition-all duration-300 hover:-translate-y-0.5 text-sm">
                    <i class="fa-solid fa-plus-circle text-lg"></i> Tambah Parfum Baru
                </a>
                <a href="/auth/logout" class="bg-white/5 hover:bg-red-600/20 border border-white/10 hover:border-red-500/30 text-slate-300 hover:text-red-400 font-semibold px-5 py-3 rounded-2xl flex items-center gap-2 transition-all duration-300 text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
            </div>
        </header>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="bg-white/[0.02] border border-white/5 p-6 rounded-2xl shadow-xl flex items-center justify-between relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Total Koleksi</p>
                    <h3 class="text-3xl font-bold mt-2 text-white"><?= is_array($produk) ? count($produk) : 0; ?> <span class="text-sm font-normal text-slate-400">Item</span></h3>
                </div>
                <div class="bg-blue-500/10 text-blue-400 p-4 rounded-xl border border-blue-500/20">
                    <i class="fa-solid fa-bottle-droplet text-2xl"></i>
                </div>
            </div>
            <div class="bg-white/[0.02] border border-white/5 p-6 rounded-2xl shadow-xl flex items-center justify-between relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-amber-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Varian Brand</p>
                    <h3 class="text-3xl font-bold mt-2 text-white">
                        <?php 
                            $brands = is_array($produk) ? array_unique(array_column($produk, 'brand')) : [];
                            echo count($brands);
                        ?>
                        <span class="text-sm font-normal text-slate-400">Merk</span>
                    </h3>
                </div>
                <div class="bg-amber-500/10 text-amber-400 p-4 rounded-xl border border-amber-500/20">
                    <i class="fa-solid fa-copyright text-2xl"></i>
                </div>
            </div>
            <div class="bg-white/[0.02] border border-white/5 p-6 rounded-2xl shadow-xl flex items-center justify-between relative overflow-hidden group sm:col-span-2 lg:col-span-1">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Status Sistem</p>
                    <h3 class="text-lg font-bold mt-3 text-emerald-400 flex items-center gap-2">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        Operasional Aktif
                    </h3>
                </div>
                <div class="bg-emerald-500/10 text-emerald-400 p-4 rounded-xl border border-emerald-500/20">
                    <i class="fa-solid fa-server text-2xl"></i>
                </div>
            </div>
        </section>

        <main class="bg-white/[0.02] border border-white/10 rounded-3xl shadow-2xl overflow-hidden backdrop-blur-md">
            <div class="p-6 border-b border-white/5 bg-white/[0.01] flex items-center justify-between">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-amber-400"></i> Manajer Data Produk
                </h2>
                <span class="text-xs text-slate-400 font-medium">Menampilkan data waktu nyata (Real-time)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/[0.03] border-b border-white/10 text-slate-300 text-xs font-bold uppercase tracking-wider">
                            <th class="p-5 w-28 text-center">Visual</th>
                            <th class="p-5">Nama Parfum</th>
                            <th class="p-5">Brand Klasifikasi</th>
                            <th class="p-5">Nilai Harga Satuan</th>
                            <th class="p-5 w-36 text-center">Tindakan Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm text-slate-300">
                        <?php if (!empty($produk) && is_array($produk)) : ?>
                            <?php foreach ($produk as $p) : ?>
                                <tr class="hover:bg-white/[0.02] transition-colors duration-150 group">
                                    <td class="p-5 text-center">
                                        <div class="w-16 h-16 mx-auto bg-slate-800 rounded-2xl overflow-hidden shadow-inner border border-white/10 group-hover:border-amber-500/40 transition-all duration-300 transform group-hover:scale-105">
                                            <img src="/uploads/<?= $p['foto']; ?>" class="w-full h-full object-cover" alt="Foto Parfum">
                                        </div>
                                    </td>
                                    <td class="p-5 font-semibold text-white group-hover:text-amber-400 transition-colors">
                                        <?= $p['nama_parfum']; ?>
                                        <span class="block text-xs font-normal text-slate-500 mt-0.5">ID: #<?= $p['id']; ?></span>
                                    </td>
                                    <td class="p-5">
                                        <span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 text-xs font-semibold px-3 py-1 rounded-xl uppercase tracking-wider">
                                            <?= $p['brand']; ?>
                                        </span>
                                    </td>
                                    <td class="p-5 font-bold text-white text-base">
                                        <span class="text-amber-500 text-sm font-semibold">Rp</span> <?= number_format($p['harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center items-center gap-2.5">
                                            <a href="/admin/edit/<?= $p['id']; ?>" class="bg-white/5 text-slate-300 p-2.5 rounded-xl hover:bg-amber-500 hover:text-black border border-white/10 hover:border-transparent transition-all duration-300 shadow-sm" title="Ubah Spesifikasi">
                                                <i class="fa-solid fa-pen-to-square text-base px-0.5"></i>
                                            </a>
                                            <a href="/parfum/delete/<?= $p['id']; ?>" onclick="return confirm('Apakah Anda mutlak yakin ingin menghapus produk ini dari database?')" class="bg-white/5 text-slate-300 p-2.5 rounded-xl hover:bg-red-600 hover:text-white border border-white/10 hover:border-transparent transition-all duration-300 shadow-sm" title="Hapus Permanen">
                                                <i class="fa-solid fa-trash-can text-base px-0.5"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="p-16 text-center bg-transparent">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                        <div class="w-16 h-16 bg-slate-900 border border-white/10 rounded-2xl flex items-center justify-center mb-4 text-slate-500">
                                            <i class="fa-solid fa-box-open text-2xl"></i>
                                        </div>
                                        <p class="text-white font-semibold text-base mb-1">Gudang Penyimpanan Kosong</p>
                                        <p class="text-slate-500 text-xs mb-5">Belum mendeteksi data produk apa pun terdaftar di sistem basis data Anda.</p>
                                        <a href="/admin/create" class="bg-white text-slate-950 font-bold px-4 py-2 rounded-xl text-xs hover:bg-slate-200 transition-all shadow-md">
                                            Isi Koleksi Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
        
        <footer class="mt-8 text-center text-slate-600 text-xs">
            <p>&copy; 2026 Grand Azahra Perfume Corp. Console Core Dashboard Platform.</p>
        </footer>
    </div>

</body>
</html>