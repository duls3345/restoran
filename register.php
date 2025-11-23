<?php
// register.php
include 'koneksi.php'; // Pastikan file koneksi.php sudah terhubung dengan benar

$error = '';
$success = '';

if (isset($_POST['submit_register'])) {
    // Ambil input dari form dan gunakan htmlspecialchars untuk keamanan dasar XSS
    $nama_pelanggan = htmlspecialchars($_POST['nama_pelanggan']);
    $email = htmlspecialchars($_POST['email']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $password = $_POST['password']; 
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Set nilai default untuk kolom tambahan
    $status_aktif = 'aktif';
    $role_default = 'customer';
    $tanggal_daftar = date('Y-m-d H:i:s'); // Menggunakan tanggal saat ini

    // 1. Validasi Password
    if ($password !== $konfirmasi_password) {
        $error = "Konfirmasi Password tidak cocok.";
    } else {
        // 2. Cek apakah Email sudah terdaftar menggunakan Prepared Statement
        $stmt_check = $koneksi->prepare("SELECT email FROM pelanggan WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $error = "Email sudah terdaftar. Silakan gunakan email lain.";
        } else {
            // 3. Simpan Password dalam format Plain Text (sesuai permintaan)
            $password_plain = $password;

            // 4. Masukkan data ke database menggunakan Prepared Statement
            $query = "INSERT INTO pelanggan (nama_pelanggan, email, no_hp, password, tanggal_daftar, status, role)
                      VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt_insert = $koneksi->prepare($query);

            // Mengikat parameter: "sssssss" berarti 7 string
            $stmt_insert->bind_param("sssssss",
                $nama_pelanggan,
                $email,
                $no_hp,
                $password_plain, // Menggunakan password mentah (plain text)
                $tanggal_daftar,
                $status_aktif,
                $role_default
            );

            if ($stmt_insert->execute()) {
                // Pendaftaran berhasil, arahkan ke halaman login
                header("Location: login.php?status=success_regis");
                exit();
            } else {
                $error = "Pendaftaran gagal: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <style>
    /* CSS sederhana dari login.html/regis.html untuk demonstrasi */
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
    input[type="email"],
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
        background: #28a745;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background: #1e7e34;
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
        <h2>Register</h2>

        <?php if ($error): ?>
        <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>

        <form action="register.php" method="post">
            <input type="text" name="nama_pelanggan" placeholder="Nama Lengkap"
                value="<?php echo isset($nama_pelanggan) ? htmlspecialchars($nama_pelanggan) : ''; ?>" required>

            <input type="email" name="email" placeholder="Email"
                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>

            <input type="text" name="no_hp" placeholder="Nomor Handphone"
                value="<?php echo isset($no_hp) ? htmlspecialchars($no_hp) : ''; ?>" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="password" name="konfirmasi_password" placeholder="Konfirmasi Password" required>

            <button type="submit" name="submit_register">Daftar</button>

            <p style="text-align: center; margin-top: 15px;">Sudah punya akun? <a href="login.php">Login</a></p>
        </form>
    </div>

</body>

</html>