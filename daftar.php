<?php
include 'koneksi.php'; // Menghubungkan ke koneksi.php

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password']; // Mengambil input password polos

    // Query insert data ke tabel tb_users
    $query = "INSERT INTO tb_users (username, email, password) VALUES ('$username', '$email', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi Berhasil!');</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi Simpel</title>
</head>
<body>

    <h2>Form Registrasi Akun</h2>
    <form action="" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="daftar">Daftar</button>
    </form>

</body>
</html>