<?php
    session_start();
    include '../../app.php'; // koneksi database
    
    // cek apakah form sudah disubmit
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = escapeString($_POST['email']);
        $user = escapeString($_POST['username']);
        $password = $_POST['password'];

        // Cek apakah email sudah terdaftar
        $cekQuery = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($connect, $cekQuery);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>
                alert('Email sudah terdaftar');
                window.location.href='../../pages/user/register.php';
            </script>";                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
            exit();
        }

        // hash password = fungsinya mengubah atau konversi password ke sandi encrypt
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        // Simpan data pengguna baru
        $insertQuery = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashPassword')";
        if (mysqli_query($connect, $insertQuery)) {
            echo "<script>
                alert('Register berhasil, silahkan login!');
                window.location.href='../../pages/user/login.php';
            </script>";
        } else {
            echo "<script>
                alert('Register gagal!');
                window.location.href='../../pages/user/register.php';
            </script>";
        }
    }
?>