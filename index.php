<?php
include 'config.php';

// Ambil data real-time untuk stok darah
$query_stok = mysqli_query($conn, "SELECT * FROM stok_darah");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink - Setetes Darah, Nyawa Bagi Sesama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <header class="relative bg-[#a81424] text-white overflow-hidden pb-24 pt-6">
        
        <div class="absolute inset-0 z-0 opacity-15 mix-blend-overlay bg-cover bg-center" 
             style="background-image: url('https://images.unsplash.com/photo-1579154204601-01588f351e67?q=80&w=1470&auto=format&fit=crop');">
        </div>

        <div class="absolute inset-0 z-0 bg-gradient-to-t from-black/40 via-transparent to-black/10"></div>
        
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[300px] bg-amber-500/20 rounded-full blur-[100px] pointer-events-none z-0"></div>

        <nav class="container mx-auto px-6 flex justify-between items-center relative z-10">
            <div class="flex items-center gap-2">
                <div class="bg-white text-red-600 p-2.5 rounded-xl shadow-lg shadow-red-950/20 flex items-center justify-center w-10 h-10">
                    <i class="fa-solid fa-droplet text-xl animate-pulse"></i>
                </div>
                <span class="text-xl font-bold tracking-tight">Blood<span class="text-red-200">Link</span></span>
            </div>
            <div class="flex items-center gap-4">
                <a href="login.php" class="text-sm font-semibold hover:text-red-200 transition px-4 py-2">Masuk</a>
                <a href="daftar.php" class="bg-white text-red-700 text-sm font-bold px-5 py-2.5 rounded-xl shadow-md shadow-red-950/10 hover:bg-red-50 hover:scale-105 transition transform duration-200">Daftar Akun</a>
            </div>
        </nav>

        <div class="container mx-auto px-6 text-center mt-16 max-w-3xl relative z-10">
            <span class="bg-white/10 text-red-100 text-xs font-semibold px-4 py-1.5 rounded-full backdrop-blur-sm tracking-wide inline-block mb-4 border border-white/10">
                🚀 Sistem Informasi Manajemen Donor Darah Real-time
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight mb-6">
                Setetes Darah Anda,<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-red-100 to-rose-200">Nyawa Bagi Sesama</span>
            </h1>
            <p class="text-red-100/90 md:text-lg mb-8 leading-relaxed font-light">
                Selamat datang di BloodLink. Pantau ketersediaan stok darah di wilayahmu secara akurat dan daftarkan diri Anda langsung untuk menjadi pahlawan kemanusiaan hari ini.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="daftar.php" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:bg-slate-800 transition">Mulai Mendonor Sekarang</a>
                <a href="#stok-darah" class="bg-white/10 text-white border border-white/20 backdrop-blur-sm px-6 py-3 rounded-xl font-semibold hover:bg-white/20 transition flex items-center gap-2">
                    Lihat Stok Darah <i class="fa-solid fa-arrow-down text-xs"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 flex-grow max-w-5xl -mt-12 relative z-20" id="stok-darah">
        <div class="bg-white p-8 rounded-2xl shadow-xl shadow-slate-200/80 border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-red-500"></i> Persediaan Kantong Darah Saat Ini
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Data diperbarui secara otomatis oleh petugas lapangan</p>
                </div>
                <span class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php while($stok = mysqli_fetch_assoc($query_stok)): ?>
                    <div class="p-5 rounded-xl bg-gradient-to-b from-slate-50 to-slate-100/50 border border-slate-200/60 text-center hover:shadow-md hover:border-red-200 hover:-translate-y-1 transition duration-300 group">
                        <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-500 group-hover:text-white transition duration-300">
                            <span class="text-xl font-black text-red-600 group-hover:text-white"><?= $stok['golongan_darah']; ?></span>
                        </div>
                        <div class="text-2xl font-bold text-slate-700"><?= $stok['jumlah_kantong']; ?></div>
                        <div class="text-xs text-slate-400 font-medium">Kantong Tersedia</div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <section class="my-16 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex gap-4">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-heart-pulse"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">Menjaga Kesehatan Jantung</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Donor darah secara rutin membantu menurunkan viskositas darah yang berkontribusi menyumbat pembuluh.</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex gap-4">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-gauge-high"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">Meningkatkan Sel Darah</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Tubuh akan merangsang pembentukan sel-sel darah merah baru yang segar setelah Anda melakukan donor.</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm flex gap-4">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-shield-halved"></i></div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">Pemeriksaan Gratis</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Sebelum mendonor, fisik Anda akan diperiksa secara berkala, mendeteksi penyakit serius secara dini.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-400 text-center py-6 text-xs border-t border-slate-800">
        <div class="container mx-auto px-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>&copy; 2026 <strong>BloodLink</strong>. Tugas Pemrograman Web Sistem Informasi Donor Darah.</div>
            <div class="flex gap-4 text-sm">
                <a href="#" class="hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-white"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="hover:text-white"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>