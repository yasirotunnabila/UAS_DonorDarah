<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Cari data user berdasarkan email saja
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role']; // Ambil role langsung dari database

            // Alihkan halaman secara otomatis sesuai dengan role akun di database
            if ($user['role'] === 'petugas') {
                header("Location: dashboard_petugas.php");
            } else {
                header("Location: dashboard_pendonor.php");
            }
            exit;
            
        } else {
            header("Location: login.php?error=Password salah!");
            exit;
        }
    } else {
        header("Location: login.php?error=Email tidak terdaftar!");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>