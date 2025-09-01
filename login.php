<?php
session_start();
include 'koneksi.php';

// Validasi input
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Escape input untuk mencegah SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    // Query aman dengan prepared statements
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Verifikasi password
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        // Tampilkan pesan error dengan tampilan yang lebih baik (optional)
        echo "<script>
                alert('Login gagal. Username atau password salah.');
                window.location.href = 'login.html';
                </script>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
