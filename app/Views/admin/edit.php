<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman edit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-2xl mx-auto relative">
        <div class="absolute -top-20 -left-20 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-20 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative bg-white/[0.02] backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl p-6 sm:p-10 overflow-hidden">
            
            <div class="flex items-center gap-4 border-b border-white/5 pb-6 mb-6">
                <div class="bg-gradient-to-br from-amber-500/20 to-orange-500/20 text-amber-400 p-3.5 rounded-2xl border border-amber-500/30 shadow-inner">
                    <i class="fa-solid fa-pen-to-square text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
                        Edit Data Parfum
                    </h2>
                    <p class="text-slate-400 text-xs mt-0.5">Perbarui informasi detail produk atau ganti foto katalog</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('sukses')) : ?>
                <div id="flash-alert" class="mb-6 flex items-center justify-between p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-2xl backdrop-blur-md shadow-lg transition-all duration-500">
                    <div class="flex items-center gap-3">
                        <div class="bg-emerald-500/20 p-2 rounded-xl border border-emerald-500/30">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-white">Operasi Berhasil!</p>
                            <p class="text-xs text-emerald-400/90"><?= session()->getFlashdata('sukses'); ?></p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('flash-alert').remove()" class="text-emerald-400 hover:text-white transition-colors p-1">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <script>
                    setTimeout(() => {
                        const alert = document.getElementById('flash-alert');
                        if (alert) {
                            alert.style.opacity = '0';
                            setTimeout(() => alert.remove(), 500);
                        }
                    }, 4000);
                </script>
            <?php endif; ?>

            <form action="/parfum/update/<?= $produk['id']; ?>" method="post" enctype="multipart/form-data" class="space-y-6">
                <?= csrf_field(); ?>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-300">Nama Parfum</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500 group-focus-within:text-blue-400 transition-colors">
                            <i class="fa-solid fa-signature"></i>
                        </span>
                        <input type="text" name="nama_parfum" value="<?= $produk['nama_parfum']; ?>" required 
                               class="w-full bg-white/[0.03] border border-white/10 p-3.5 pl-11 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-slate-900/50 transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-300">Brand / Merk</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500 group-focus-within:text-amber-400 transition-colors">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        <input type="text" name="brand" value="<?= $produk['brand']; ?>" required 
                               class="w-full bg-white/[0.03] border border-white/10 p-3.5 pl-11 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent focus:bg-slate-900/50 transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-300">Harga Satuan (Rp)</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-amber-500 font-bold text-sm bg-white/5 border-r border-white/10 rounded-l-2xl px-3.5">
                            Rp
                        </span>
                        <input type="number" name="harga" value="<?= $produk['harga']; ?>" required 
                               class="w-full bg-white/[0.03] border border-white/10 p-3.5 pl-16 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-slate-900/50 transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-300">Deskripsi Produk</label>
                    <div class="relative">
                        <textarea name="deskripsi" rows="4" class="w-full bg-white/[0.03] border border-white/10 p-4 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-slate-900/50 transition-all resize-none leading-relaxed"><?= $produk['deskripsi']; ?></textarea>
                    </div>
                </div>

                <div class="bg-white/[0.01] border border-white/5 p-5 rounded-2xl space-y-5">
                    <div class="flex items-center gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Foto Saat Ini</label>
                            <div class="w-24 h-24 bg-slate-900 rounded-2xl overflow-hidden shadow-inner border border-white/10">
                                <img src="/uploads/<?= $produk['foto']; ?>" class="w-full h-full object-cover" alt="Foto Produk">
                            </div>
                        </div>
                        <div class="flex-1">
                            <span class="block text-xs text-amber-400 font-semibold mb-1"><i class="fa-solid fa-circle-info mr-1"></i> Informasi Gambar</span>
                            <p class="text-xs text-slate-400 leading-relaxed">Sistem mendeteksi file gambar aktif di atas. Jika Anda tidak berniat mengganti foto katalog utama, abaikan kolom unggah berkas di bawah.</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2 pt-2 border-t border-white/5">
                        <label class="block text-sm font-semibold text-slate-300">Ganti Foto Baru</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-white/10 border-dashed rounded-2xl bg-white/[0.01] hover:bg-white/[0.03] hover:border-blue-500/40 transition-all group">
                            <div class="space-y-2 text-center">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-500 group-hover:text-blue-400 transition-colors mb-1"></i>
                                <div class="flex text-sm text-slate-400 justify-center">
                                    <label class="relative cursor-pointer rounded-md font-semibold text-blue-400 hover:text-blue-300 focus-within:outline-none">
                                        <span>Pilih berkas baru</span>
                                        <input type="file" name="foto" class="sr-only">
                                    </label>
                                </div>
                                <p class="text-xs text-slate-500">Mendukung format PNG, JPG atau JPEG hingga 2MB</p>
                                <span id="file-chosen" class="block text-xs font-medium text-amber-400 mt-2 italic"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3.5 pt-6 border-t border-white/5 mt-8">
                    <a href="/admin/dashboard" class="bg-white/5 hover:bg-white/10 border border-white/10 text-slate-300 font-medium px-6 py-3 rounded-2xl text-sm transition-all duration-200">
                        Batal
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold px-6 py-3 rounded-2xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition-all duration-300 hover:-translate-y-0.5 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-base"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const fileInput = document.querySelector('input[type="file"]');
        const fileChosen = document.getElementById('file-chosen');
        fileInput.addEventListener('change', function(){
            fileChosen.textContent = 'File baru siap unggah: ' + this.files[0].name;
        });
    </script>

</body>
</html>