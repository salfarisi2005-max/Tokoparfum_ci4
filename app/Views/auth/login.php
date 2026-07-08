<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Salman Olfactive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <div class="absolute top-0 -left-4 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 -right-4 w-96 h-96 bg-slate-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    
    <div class="relative bg-slate-900/40 border border-slate-800 w-full max-w-md rounded-2xl p-8 backdrop-blur-md shadow-2xl text-white z-10">
        
        <div class="text-center mb-8">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 mb-3">
                <i class="fa-solid fa-gem text-amber-500 text-lg"></i>
            </span>
            <h1 class="text-xl font-bold tracking-wide text-slate-100">
                Salman Olfactive
            </h1>
            <p class="text-slate-400 text-xs mt-1">Silakan masuk untuk menjelajahi koleksi eksklusif</p>
        </div>

        <form action="/auth/loginProcess" method="post" class="space-y-5">
            <?= csrf_field(); ?>
            
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-2">Username</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 group-focus-within:text-amber-500 transition-colors">
                        <i class="fa-solid fa-user text-xs"></i>
                    </span>
                    <input type="text" name="username" placeholder="Masukkan username..." required 
                           class="w-full bg-slate-950 border border-slate-800 p-3 pl-10 rounded-xl text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-500 transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-400 mb-2">Password</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 group-focus-within:text-amber-500 transition-colors">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="password" id="passwordInput" name="password" placeholder="Masukkan password..." required 
                           class="w-full bg-slate-950 border border-slate-800 p-3 pl-10 pr-10 rounded-xl text-sm text-white placeholder-slate-600 focus:outline-none focus:border-amber-500 transition-colors">
                    
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-amber-500 transition-colors">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-amber-600 hover:bg-amber-500 text-slate-950 font-semibold p-3 rounded-xl transition-all duration-200 text-sm mt-2 shadow-lg shadow-amber-600/10 active:scale-[0.99]">
                Masuk Ke Sistem
            </button>
        </form>

        <div class="text-center mt-6 text-[11px] text-slate-500 border-t border-slate-800/60 pt-4">
            <p><i class="fa-solid fa-info-circle mr-1 text-amber-500/60"></i> Gunakan akun <strong class="text-slate-400">admin</strong> untuk mengelola produk.</p>
        </div>
    </div>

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