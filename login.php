<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'petugas') {
        header("Location: dashboard_petugas.php");
    } else {
        header("Location: dashboard_pendonor.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - BloodLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Masuk ke BloodLink</h2>
        <p class="text-gray-500 text-center text-sm mb-6">Gunakan akun terdaftar Anda</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center">
                <?= htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['pesan'])): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm text-center">
                <?= htmlspecialchars($_GET['pesan']); ?>
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <button type="submit" name="login" class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold shadow hover:bg-red-700 transition">Masuk</button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-4">Belum punya akun? <a href="daftar.php" class="text-red-600 font-semibold hover:underline">Daftar Baru</a></p>
        <div class="text-center mt-2">
            <a href="index.php" class="text-xs text-gray-400 hover:underline">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>