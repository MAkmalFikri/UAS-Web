<?php
require 'functions.php';

if(isset($_POST["submit_kontak"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $telepon = mysqli_real_escape_string($conn, $_POST["telepon"]);
    $pesan = mysqli_real_escape_string($conn, $_POST["pesan"]);
    
    $query = "INSERT INTO kontak (nama, email, telepon, pesan, tanggal) 
              VALUES ('$nama', '$email', '$telepon', '$pesan', NOW())";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>
                alert('Terima kasih! Pesan Anda telah terkirim.');
                document.location.href = 'index.php#contact';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengirim pesan. Silakan coba lagi.');
                document.location.href = 'index.php#contact';
              </script>";
    }
}
?>