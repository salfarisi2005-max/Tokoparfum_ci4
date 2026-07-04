<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Salman Olfactive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black">

    <!-- HERO SECTION: Premium Boutique & 3D Olfactive Atmosphere -->
    <section class="relative py-32 md:py-40 text-center overflow-hidden border-b border-white/5 bg-slate-950">
        <!-- 1. Background Image Layer: Butik Parfum Mewah dengan Efek Bokeh & Depth-of-Field -->
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1615655096345-61a54750068d?auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center opacity-15 scale-105 transform transition-transform duration-1000 mix-blend-screen"></div>
        
        <!-- 2. Ambient 3D Lighting Layer (Efek Pencahayaan Ruangan / Showcase Lamp) -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-slate-950/65 to-slate-950"></div>
        
        <!-- 3. Glassmorphism Mesh Grid Layer (Memberikan tekstur kaca 3D yang elegan) -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff03_1px,transparent_1px),linear-gradient(to_bottom,#ffffff03_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]"></div>

        <!-- 4. Floating Luxury Orbs (Ilusi Kedalaman Cahaya Kaca) -->
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-gradient-to-r from-blue-600/15 to-amber-600/10 rounded-full blur-[160px] pointer-events-none animate-pulse"></div>
        <div class="absolute top-20 left-1/4 w-[350px] h-[350px] bg-emerald-500/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-10 right-1/4 w-[300px] h-[300px] bg-amber-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Tombol Keluar / Logout -->
        <div class="absolute top-6 right-6 z-20">
            <a href="/auth/logout" class="bg-white/5 hover:bg-red-600/20 border border-white/10 hover:border-red-500/30 text-slate-300 hover:text-red-400 px-4 py-2.5 rounded-2xl text-xs font-bold backdrop-blur-md transition-all duration-300 flex items-center gap-2 shadow-lg shadow-black/50">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
        </div>

        <!-- Content Area -->
        <div class="relative z-10 max-w-3xl mx-auto px-4 space-y-6">
            <span class="inline-flex items-center gap-2 text-amber-400 font-extrabold tracking-widest text-[10px] uppercase bg-slate-900/60 border border-amber-500/30 px-4 py-2 rounded-full shadow-[inset_0_1px_12px_rgba(245,158,11,0.1)] backdrop-blur-md">
                <i class="fa-solid fa-gem text-xs text-amber-500 animate-pulse"></i> Luxury Perfume Collection
            </span>
            <h1 class="text-4xl md:text-6xl font-black tracking-tight bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent leading-tight drop-shadow-md">
                Temukan Aroma <br class="hidden sm:inline"> Kebahagiaan Anda
            </h1>
            <p class="text-slate-400 text-base md:text-lg max-w-xl mx-auto font-normal leading-relaxed drop-shadow">
                Koleksi wewangian premium mahakarya dengan ketahanan esensial ekstra, dirancang khusus menunjang pesona karisma Anda.
            </p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative">
        <div class="absolute bottom-1/4 right-10 w-96 h-96 bg-indigo-500/5 rounded-full blur-[150px] pointer-events-none"></div>

        <div class="text-center mb-16 space-y-2">
            <h2 class="text-3xl font-black tracking-tight text-white flex items-center justify-center gap-3">
                <span class="w-8 h-[1px] bg-gradient-to-r from-transparent to-amber-500"></span>
                Koleksi Wewangian Eksklusif
                <span class="w-8 h-[1px] bg-gradient-to-l from-transparent to-amber-500"></span>
            </h2>
            <p class="text-slate-500 text-sm">Jelajahi dan pilih representasi karakter terbaik diri Anda</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if (!empty($produk) && is_array($produk)) : ?>
                <?php foreach ($produk as $p) : ?>
                    <div class="group relative bg-white/[0.02] backdrop-blur-xl border border-white/5 hover:border-white/10 rounded-3xl overflow-hidden transition-all duration-500 flex flex-col justify-between shadow-[0_8px_32px_rgba(0,0,0,0.3)] hover:shadow-[0_20px_50px_rgba(59,130,246,0.15)] transform hover:-translate-y-2">
                        
                        <div class="absolute inset-x-0 -top-40 h-40 bg-gradient-to-b from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                        <div>
                            <div class="h-72 bg-slate-900/40 p-4 overflow-hidden relative group-hover:bg-slate-900/20 transition-colors duration-500">
                                <div class="w-full h-full rounded-2xl overflow-hidden border border-white/5 relative shadow-inner">
                                    <img src="/uploads/<?= $p['foto']; ?>" alt="<?= $p['nama_parfum']; ?>" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                </div>
                                <span class="absolute top-6 left-6 bg-slate-950/80 border border-white/10 text-amber-400 text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-widest backdrop-blur-md shadow-md">
                                    <?= $p['brand']; ?>
                                </span>
                            </div>

                            <div class="p-6 space-y-3">
                                <span class="text-blue-400 text-[10px] font-bold uppercase tracking-wider block bg-blue-500/10 border border-blue-500/20 w-fit px-2 py-0.5 rounded-md">Original Quality</span>
                                <h3 class="font-extrabold text-xl text-white group-hover:text-amber-400 transition-colors duration-300 truncate">
                                    <?= $p['nama_parfum']; ?>
                                </h3>
                                <p class="text-slate-400 text-xs line-clamp-3 leading-relaxed font-light">
                                    <?= $p['deskripsi']; ?>
                                </p>
                            </div>
                        </div>

                        <div class="p-6 pt-0 border-t border-white/5 mt-4 flex items-center justify-between z-10">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Mahar Investasi</span>
                                <span class="text-xl font-black text-white bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">
                                    <span class="text-amber-500 text-sm font-bold">Rp</span> <?= number_format($p['harga'], 0, ',', '.'); ?>
                                </span>
                            </div>
                            
                            <a href="https://wa.me/6282123108138?text=Halo%20Admin,%20saya%20ingin%20pesan%20parfum%20<?= urlencode($p['nama_parfum']); ?>" 
                               target="_blank" 
                               class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white p-3.5 rounded-full shadow-lg shadow-emerald-950/50 hover:shadow-emerald-500/20 transition-all duration-300 hover:scale-105 active:scale-95 flex items-center justify-center border border-emerald-400/20 mt-2" 
                               title="Pesan Via WhatsApp">
                                <i class="fa-brands fa-whatsapp text-xl"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-span-full text-center py-20 bg-white/[0.01] backdrop-blur-md rounded-3xl border border-dashed border-white/10 max-w-md mx-auto p-8">
                    <div class="w-16 h-16 bg-slate-900 border border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-500 shadow-xl">
                        <i class="fa-solid fa-box-open text-2xl"></i>
                    </div>
                    <h4 class="text-white font-bold text-base mb-1">Katalog Masih Kosong</h4>
                    <p class="text-slate-500 text-xs">Belum ada produk wewangian premium terdeteksi aktif dalam sistem katalog saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-white/5 py-8 text-center text-xs text-slate-600">
        <p>&copy; 2026 Salman Olfactive. All Rights Reserved.</p>
    </footer>

</body>
</html>