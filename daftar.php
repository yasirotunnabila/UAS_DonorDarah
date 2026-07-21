<?php
include 'config.php';

$pesan = "";

if (isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $golongan_darah = $_POST['golongan_darah'];
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $role = $_POST['role']; // Menangkap pilihan role (pendonor/petugas)

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $pesan = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center'>Email sudah terdaftar!</div>";
    } else {
        // Simpan ke database dengan role yang dipilih
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, golongan_darah, telepon, role) 
                                      VALUES ('$nama', '$email', '$password', '$golongan_darah', '$telepon', '$role')");
        if ($query) {
            header("Location: login.php?pesan=Pendaftaran berhasil! Silakan masuk.");
            exit;
        } else {
            $pesan = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center'>Gagal mendaftar. Coba lagi!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun - BloodLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md my-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Buat Akun BloodLink</h2>
        <p class="text-gray-500 text-center text-sm mb-6">Daftarkan diri Anda untuk mulai mendonor</p>

        <?= $pesan; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Alamat Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-1">Mendaftar Sebagai</label>
                <select name="role" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-white">
                    <option value="pendonor">Pendonor (Masyarakat)</option>
                    <option value="petugas">Petugas (PMI / RS)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">Golongan Darah</label>
                    <select name="golongan_darah" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-white">
                        <option value="-">- Belum Tahu -</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">No. Telepon/WA</label>
                    <input type="text" name="telepon" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <button type="submit" name="daftar" class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold shadow hover:bg-red-700 transition">Daftar Sekarang</button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-4">Sudah punya akun? <a href="login.php" class="text-red-600 font-semibold hover:underline">Masuk</a></p>
    </div>
</body>
</html>