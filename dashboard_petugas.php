<?php
session_start();

// Validasi Keamanan: Jika belum login atau bukan petugas, tendang kembali ke halaman login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'petugas') {
    header("Location: login.php?error=Akses ditolak! Halaman khusus petugas.");
    exit;
}

include 'config.php';

$pesan = "";

// 1. PROSES UPDATE STOK DARAH
if (isset($_POST['update_stok'])) {
    $golongan = $_POST['golongan_darah'];
    $jumlah = intval($_POST['jumlah_kantong']);
    
    $update = mysqli_query($conn, "UPDATE stok_darah SET jumlah_kantong = '$jumlah' WHERE golongan_darah = '$golongan'");
    if ($update) {
        $pesan = "<div class='bg-green-100 text-green-700 p-3 rounded mb-4 text-sm'>Stok darah $golongan berhasil diperbarui!</div>";
    } else {
        $pesan = "<div class='bg-red-100 text-red-700 p-3 rounded mb-4 text-sm'>Gagal memperbarui stok.</div>";
    }
}

// 2. PROSES UBAH STATUS PENDAFTARAN (Selesai / Batal)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_appointment = intval($_GET['id']);
    $action = $_GET['action']; // Berisi 'Selesai' atau 'Batal'
    
    if (in_array($action, ['Selesai', 'Batal'])) {
        // Jika status diubah menjadi Selesai, kita bisa otomatis menambah stok darah pendonor tersebut (opsional)
        if ($action === 'Selesai') {
            // Ambil golongan darah si pendonor terlebih dahulu
            $get_user_blood = mysqli_query($conn, "SELECT users.golongan_darah FROM donor_appointments 
                                                   JOIN users ON donor_appointments.user_id = users.id 
                                                   WHERE donor_appointments.id = '$id_appointment'");
            $blood_data = mysqli_fetch_assoc($get_user_blood);
            $gol_darah_user = $blood_data['golongan_darah'];
            
            // Tambah 1 kantong ke stok darah yang sesuai (jika golongan darahnya valid)
            if ($gol_darah_user !== '-') {
                mysqli_query($conn, "UPDATE stok_darah SET jumlah_kantong = jumlah_kantong + 1 WHERE golongan_darah = '$gol_darah_user'");
            }
        }

        // Update status janji temu
        mysqli_query($conn, "UPDATE donor_appointments SET status = '$action' WHERE id = '$id_appointment'");
        header("Location: dashboard_petugas.php");
        exit;
    }
}

// AMBIL DATA REAL-TIME UNTUK DITAMPILKAN
$query_stok = mysqli_query($conn, "SELECT * FROM stok_darah");
$query_antrean = mysqli_query($conn, "SELECT donor_appointments.*, users.nama, users.golongan_darah, users.telepon 
                                      FROM donor_appointments 
                                      JOIN users ON donor_appointments.user_id = users.id 
                                      WHERE donor_appointments.status = 'Menunggu' 
                                      ORDER BY donor_appointments.tanggal_donor ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas - BloodLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-gray-800 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold flex items-center gap-2">🩸 BloodLink <span class="text-xs bg-red-600 text-white px-2 py-0.5 rounded">PETUGAS</span></h1>
            <div class="flex items-center gap-4">
                <span>Petugas: <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></span>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-sm font-semibold transition">Keluar</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6 flex-col space-y-6 flex-grow">
        
        <?= $pesan; ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border h-fit">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Update Jumlah Kantong Darah</h3>
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1">Golongan Darah</label>
                        <select name="golongan_darah" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-1">Jumlah Kantong Baru</label>
                        <input type="number" name="jumlah_kantong" min="0" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="Contoh: 20">
                    </div>
                    <button type="submit" name="update_stok" class="w-full bg-gray-800 text-white py-2 rounded-lg font-semibold hover:bg-gray-900 transition">Perbarui Stok</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border md:col-span-2">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Kondisi Stok Darah Real-time</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <?php while($stok = mysqli_fetch_assoc($query_stok)): ?>
                        <div class="p-4 rounded-lg bg-gray-50 border text-center">
                            <div class="text-2xl font-black text-gray-700"><?= $stok['golongan_darah']; ?></div>
                            <div class="text-sm text-gray-500"><?= $stok['jumlah_kantong']; ?> Kantong</div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-t-4 border-red-600 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Antrean Pengajuan Donor (Perlu Konfirmasi)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm font-semibold">
                            <th class="p-3 border-b">Nama Pendonor</th>
                            <th class="p-3 border-b">Gol. Darah</th>
                            <th class="p-3 border-b">Rencana Tanggal</th>
                            <th class="p-3 border-b">Lokasi Tujuan</th>
                            <th class="p-3 border-b">Kontak WA</th>
                            <th class="p-3 border-b text-center">Tindakan Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        <?php if (mysqli_num_rows($query_antrean) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_antrean)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border-b font-medium"><?= htmlspecialchars($row['nama']); ?></td>
                                    <td class="p-3 border-b"><span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-md font-bold"><?= $row['golongan_darah']; ?></span></td>
                                    <td class="p-3 border-b"><?= date('d M Y', strtotime($row['tanggal_donor'])); ?></td>
                                    <td class="p-3 border-b"><?= $row['tempat']; ?></td>
                                    <td class="p-3 border-b text-blue-600 underline"><a href="https://wa.me/<?= $row['telepon']; ?>" target="_blank"><?= $row['telepon']; ?></a></td>
                                    <td class="p-3 border-b text-center space-x-2">
                                        <a href="dashboard_petugas.php?action=Selesai&id=<?= $row['id']; ?>" onclick="return confirm('Konfirmasi bahwa pendonor ini hadir dan selesai mendonorkan darah?')" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-semibold shadow">Hadir & Selesai</a>
                                        
                                        <a href="dashboard_petugas.php?action=Batal&id=<?= $row['id']; ?>" onclick="return confirm('Batalkan pengajuan donor ini?')" class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded text-xs font-semibold">Batalkan</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400 italic">Hari ini tidak ada antrean atau pengajuan donor baru yang menunggu konfirmasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <footer class="bg-gray-800 text-gray-400 text-center py-4 text-xs">
        &copy; 2026 BloodLink Petugas Area.
    </footer>

</body>
</html>