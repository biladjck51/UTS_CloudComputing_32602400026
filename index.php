<?php
$host = "localhost";
$user = "tsabit";
$pass = "123";
$db   = "db_ets2_cloud";

$conn = mysqli_connect($host, $user, $pass, $db);

echo "<h1>Cek Koneksi Tsabit</h1>";
if ($conn) {
    echo "Koneksi Berhasil! Data: Map Jowo";
} else {
    echo "Koneksi Gagal: " . mysqli_connect_error();
}
?>