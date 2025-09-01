<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "Username sudah terdaftar. Silakan login.";
} else {
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $sql)) {
        echo "Pendaftaran berhasil. <a href='login.html'>Login sekarang</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
