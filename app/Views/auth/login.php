<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Salman Olfactive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Mengaktifkan efek kedalaman 3D pada elemen kartu */
        .preserve-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        .translate-z-10 {
            transform: translateZ(25px);
        }
        .translate-z-20 {
            transform: translateZ(45px);
        }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black">
    
    <!-- 1. Background Image Layer: Menggunakan Rak Parfum image_bf82c6.jpg -->
    <div class="absolute inset-0 bg-[url('image_bf82c6.jpg')] bg-cover bg-center opacity-35 mix-blend-screen scale-105 transform transition-transform duration-700 blur-[1px]"></div>
    
    <!-- 2. Dark Ambient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-slate-950/80 to-black z-0"></div>
    
    <!-- 3. Glassmorphism Mesh Grid Layer -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff02_1px,transparent_1px),linear-gradient(to_bottom,#ffffff02_1px,transparent_1px)] bg-[size:40px_40px] z-0"></div>

    <!-- 4. Ambient 3D Glowing Orbs -->
    <div class="absolute top-1/4 left-1/4 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[150px] pointer-events-none animate-pulse z-0"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[150px] pointer-events-none animate-pulse z-0"></div>

    <!-- 3D Glassmorphism Login Card Container -->
    <div data-tilt data-tilt-max="12" data-tilt-speed="400" data-tilt-glare="true" data-tilt-max-glare="0.2"
         class="relative bg-slate-900/40 backdrop-blur-xl border border-white/10 w-full max-w-md rounded-3xl p-8 shadow-[0_30px_70px_-15px_rgba(0,0,0,0.9)] hover:shadow-[0_45px_85px_-10px_rgba(245,158,11,0.2)] text-white z-10 transition-all duration-300 preserve-3d">
        
        <!-- Header / Logo -->
        <div class="text-center mb-8 preserve-3d translate-z-10">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400/20 to-amber-600/5 border border-amber-500/30 mb-4 shadow-[inset_0_1px_8px_rgba(245,158,11,0.2)]">
                <i class="fa-solid fa-gem text-amber-400 text-xl animate-pulse"></i>
            </span>
            <h1 class="text-2xl font-black tracking-wider bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent drop-shadow">
                Salman Olfactive
            </h1>
            <p class="text-slate-400 text-xs mt-1 font-light tracking-wide">Silakan masuk untuk menjelajahi koleksi eksklusif</p>
        </div>

        <!-- Form Login -->
        <form action="/auth/loginProcess" method="post" class="space-y-5 preserve-3d translate-z-20">
            <?= csrf_field(); ?>
            
            <!-- Username -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Username</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 group-focus-within:text-amber-400 transition-colors">
                        <i class="fa-solid fa-user text-xs"></i>
                    </span>
                    <input type="text" name="username" placeholder="Masukkan username..." required 
                           class="w-full bg-slate-950/70 border border-white/10 p-3 pl-10 rounded-xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all duration-300 shadow-inner">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 group-focus-within:text-amber-400 transition-colors">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="password" id="passwordInput" name="password" placeholder="Masukkan password..." required 
                           class="w-full bg-slate-950/70 border border-white/10 p-3 pl-10 pr-10 rounded-xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500 transition-all duration-300 shadow-inner">
                    
                    <!-- Tombol Tanda Mata -->
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-amber-400 transition-colors">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Button Submit -->
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-amber-500 to-amber-700 hover:from-amber-400 hover:to-amber-600 text-white font-bold p-3.5 rounded-xl shadow-lg shadow-amber-950/50 hover:shadow-amber-500/20 transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] text-sm mt-2 tracking-wide border border-amber-400/20">
                Masuk Ke Sistem
            </button>
        </form>

        <!-- Footer Info -->
        <div class="text-center mt-6 text-[11px] text-slate-500 border-t border-white/5 pt-4 preserve-3d translate-z-10">
            <p><i class="fa-solid fa-info-circle mr-1 text-amber-500/70"></i> Gunakan akun <strong>admin</strong> untuk mengelola produk.</p>
        </div>
    </div>

    <!-- Vanilla-Tilt JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>

    <!-- Handle Toggle Password -->
    <script>
        const passwordInput = document.getElementById('passwordInput');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'text') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>

</body>
</html>