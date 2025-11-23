<?php
session_start(); // Mulai sesi
include 'koneksi.php'; 

$error = '';
$success = '';

// Tambahkan pengecekan jika ada status sukses dari register.php
if (isset($_GET['status']) && $_GET['status'] == 'success_regis') {
    $success = "Pendaftaran berhasil! Silakan login.";
}

if (isset($_POST['submit_login'])) { 
    $email_input = $_POST['email'];
    $password_input = $_POST['password']; // Password dari form

    // 1. Ambil data user dari database (TERMASUK NAMA PELANGGAN)
    // **PERUBAHAN DISINI: Menambahkan kolom 'nama_pelanggan'**
    $stmt = $koneksi->prepare("SELECT id_user, nama_pelanggan, password, role FROM pelanggan WHERE email = ?");
    $stmt->bind_param("s", $email_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Ambil password teks biasa yang tersimpan
        $password_plain_db = $user['password']; 
        
        // 2. Verifikasi Password dengan perbandingan string langsung (sesuai permintaan Anda)
        if ($password_input === $password_plain_db) { 
            
            // --- LOGIN BERHASIL ---
            // **TAMBAHKAN/UBAH PENGATURAN VARIABEL SESI**
            $_SESSION['is_login'] = true;       // Set status login
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['pelanggan'] = $user['nama_pelanggan']; // Menyimpan nama untuk index.php
            
            header("Location: index.php"); // Arahkan ke halaman utama/dashboard
            exit();

        } else {
            // Password tidak cocok
            $error = "Email atau Password salah.";
        }
        
    } else {
        // Email tidak ditemukan
        $error = "Email atau Password salah.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
    /* CSS sederhana dari login.html */
    body {
        font-family: Arial, sans-serif;
        background: #f1f1f1;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        background: white;
        padding: 25px;
        width: 350px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 6px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #007bff;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
    }

    .error-message {
        color: red;
        text-align: center;
        margin-bottom: 15px;
    }

    .success-message {
        color: green;
        text-align: center;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>

    <div class="container">
        <h2>Login</h2>

        <?php if ($error): ?>
        <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if ($success): ?>
        <p class="success-message"><?php echo $success; ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="text" name="email" placeholder="Masukkan Email" required>
            <input type="password" name="password" placeholder="Masukkan Password" required>

            <button type="submit" name="submit_login">Login</button>

            <p style="text-align: center; margin-top: 15px;">Belum punya akun? <a href="register.php">Daftar di sini</a>
            </p>
        </form>
    </div>

</body>

</html>