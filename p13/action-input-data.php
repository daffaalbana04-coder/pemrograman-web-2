<?php
function showMessage(string $message): void
{
    $safeMessage = json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    echo "<script>alert($safeMessage); window.location.href = 'mahasewa.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['Submit'] ?? '') !== 'Submit') {
    header('Location: mahasewa.php');
    exit;
}

$idMahasiswa = trim($_POST['id_mahasiswa'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');

if ($idMahasiswa === '' || $nama === '' || $jurusan === '' || $jurusan === '-' || $alamat === '' || $telepon === '') {
    showMessage('Data Harap Dilengkapi!');
}

$connection = mysqli_connect('localhost', 'root', '');
if (!$connection) {
    http_response_code(500);
    exit('Koneksi database gagal: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8'));
}

$databaseName = 'lat_dbase';
if (!mysqli_query($connection, "CREATE DATABASE IF NOT EXISTS `$databaseName`")
    || !mysqli_select_db($connection, $databaseName)) {
    http_response_code(500);
    exit('Gagal menyiapkan database: ' . htmlspecialchars(mysqli_error($connection), ENT_QUOTES, 'UTF-8'));
}

mysqli_set_charset($connection, 'utf8mb4');

$createTable = "CREATE TABLE IF NOT EXISTS mahasiswa (
    id_mahasiswa VARCHAR(6) NOT NULL PRIMARY KEY,
    nama VARCHAR(30) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    alamat VARCHAR(30) NOT NULL,
    telepon VARCHAR(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (!mysqli_query($connection, $createTable)) {
    http_response_code(500);
    exit('Gagal menyiapkan tabel mahasiswa: ' . htmlspecialchars(mysqli_error($connection), ENT_QUOTES, 'UTF-8'));
}

$check = mysqli_prepare($connection, 'SELECT id_mahasiswa FROM mahasiswa WHERE id_mahasiswa = ?');
if (!$check) {
    http_response_code(500);
    exit('Gagal memeriksa NIM: ' . htmlspecialchars(mysqli_error($connection), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_bind_param($check, 's', $idMahasiswa);
if (!mysqli_stmt_execute($check)) {
    http_response_code(500);
    exit('Gagal memeriksa NIM: ' . htmlspecialchars(mysqli_stmt_error($check), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_store_result($check);
if (mysqli_stmt_num_rows($check) > 0) {
    mysqli_stmt_close($check);
    mysqli_close($connection);
    showMessage('NIM sudah dipakai, silahkan ganti NIM yang lain.');
}
mysqli_stmt_close($check);

$insert = mysqli_prepare(
    $connection,
    'INSERT INTO mahasiswa (id_mahasiswa, nama, jurusan, alamat, telepon) VALUES (?, ?, ?, ?, ?)'
);
if (!$insert) {
    http_response_code(500);
    exit('Gagal menyiapkan penyimpanan data: ' . htmlspecialchars(mysqli_error($connection), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_bind_param($insert, 'sssss', $idMahasiswa, $nama, $jurusan, $alamat, $telepon);
if (!mysqli_stmt_execute($insert)) {
    http_response_code(500);
    exit('Input data mahasiswa gagal: ' . htmlspecialchars(mysqli_stmt_error($insert), ENT_QUOTES, 'UTF-8'));
}

mysqli_stmt_close($insert);
mysqli_close($connection);
showMessage('Input Data Mahasiswa Berhasil');
?>
