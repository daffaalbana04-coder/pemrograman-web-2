<?php

session_start();

if (isset($_POST['Login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // periksa login
    if ($user == "rahadian" && $pass == "123") {
        // menciptakan session
        $_SESSION['login'] = $user;

        // menuju ke halaman pemeriksaan session
        echo "<h1>Anda berhasil LOGIN</h1>";
        echo "<h2>Klik <a href='session2.php'>di sini (session2.php)</a>
              untuk menuju ke halaman pemeriksaan session</h2>";
    } else {
        // FIX: tambahan pesan jika username/password salah
        echo "<h2>Username atau password salah. <a href='session1.php'>Coba lagi</a></h2>";
    }
} else {
?>
<html>
<head>
    <title>Login here...</title>
</head>
<body>
    <form action="" method="post">
        <h2>Login Here...</h2>
        Username : <input type="text" name="user"><br>
        Password : <input type="password" name="pass"><br>
        <input type="submit" name="Login" value="Log In">
    </form>
</body>
</html>
<?php
} // FIX: penutup else yang tidak tampil di slide
?>