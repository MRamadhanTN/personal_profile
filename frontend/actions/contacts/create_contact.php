<?php
include '../../../config/connection.php';
include '../../../config/escapeString.php';

if(isset($_POST['tombol'])){
$name = escapeString($_POST['name']);
$email = escapeString($_POST['email']);
$subject = escapeString($_POST['subject']);
$message = escapeString($_POST['message']);

$qInsert = "INSERT INTO contacs(name, email, subject, message) VALUES('$name', '$email', '$subject', '$message')";

if (mysqli_query($connect, $qInsert)) {
        echo " 
        <script>    
        alert('Data berhasil ditambah');
        window.location.href='../../index.php#contact';
        </script>
                ";
} else {
echo "
        <script>    
        alert('Data gagal ditambah : " . mysqli_error($connect) . "') ;
        window.location.href='../../index.php#contact';
        </script>
        ";
}}