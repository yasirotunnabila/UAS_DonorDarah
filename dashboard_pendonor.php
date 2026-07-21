<?php
session_start();

// Validasi Keamanan: Jika belum login atau bukan pendonor, tendang kembali ke halaman login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pendonor') {
    header("Location: login.php?error=Silakan login terlebih dahulu!");
    exit;
}

include 'config.php';
$user_id = $_SESSION['user_id'];

// Ambil data riwayat donor milik user yang sedang login
$query_riwayat = mysqli_query($conn, "SELECT * FROM donor_appointments WHERE user_id = '$user_id' ORDER BY tanggal_donor DESC");

// Proses pendaftaran donor baru jika form disubmit
$pesan = "";
if (isset($_POST['daftar_donor'])) {
    $tanggal = $_POST['tanggal_donor'];
    $tempat = mysqli_real_escape_string($conn, $_POST['tempat']);
    
    $insert = mysqli_query($conn, "INSERT INTO donor_appointments (user_id, tanggal_donor, tempat, status) VALUES ('$user_id', '$tanggal', '$tempat', 'Menunggu')");
    
    if ($insert) {
        $pesan = "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>Pendaftaran donor berhasil diajukan!</div>";
        // Refresh halaman agar riwayat langsung terupdate
        header("Refresh:1");
    } else {
        $pesan = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4'>Gagal mendaftar.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pendonor - BloodLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-red-700 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">🩸 BloodLink Dashboard</h1>
            <div class="flex items-center gap-4">
                <span>Halo, <strong class="underline"><?= htmlspecialchars($_SESSION['nama']); ?></strong> (Pendonor)</span>
                <a href="logout.php" class="bg-red-900 hover:bg-red-900 px-3 py-1.5 rounded text-sm font-semibold transition">Keluar</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6 flex-grow">
        <div class="bg-white p-6 rounded-xl shadow-sm border h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Formulir Daftar Donor</h3>
            <?= $pesan; ?>
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">Pilih Tanggal Donor</label>
                    <input type="date" name="tanggal_donor" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-1">Lokasi Rumah Sakit / PMI</label>
                    <select name="tempat" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="PMI Pusat">PMI Pusat Kota</option>
                        <option value="RSUD Sehat">RSUD Kabupaten</option>
                        <option value="Klinik Medika">Klinik Medika Bhakti</option>
                    </select>
                </div>
                <button type="submit" name="daftar_donor" class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition">Ajukan Jadwal Donor</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border md:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Riwayat Pengajuan Donor Anda</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm font-semibold">
                            <th class="p-3 border-b">No</th>
                            <th class="p-3 border-b">Tanggal</th>
                            <th class="p-3 border-b">Lokasi</th>
                            <th class="p-3 border-b">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($query_riwayat) > 0):
                            while($row = mysqli_fetch_assoc($query_riwayat)): 
                                $status_color = $row['status'] == 'Menunggu' ? 'bg-yellow-100 text-yellow-800' : ($row['status'] == 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800');
                        ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 border-b"><?= $no++; ?></td>
                                <td class="p-3 border-b"><?= date('d F Y', strtotime($row['tanggal_donor'])); ?></td>
                                <td class="p-3 border-b"><?= $row['tempat']; ?></td>
                                <td class="p-3 border-b">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $status_color; ?>">
                                        <?= $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-400 italic">Belum ada riwayat pengajuan donor darah.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="bg-gray-800 text-gray-400 text-center py-4 text-xs mt-6">
        &copy; 2026 BloodLink Dashboard.
    </footer>

</body>
</html>