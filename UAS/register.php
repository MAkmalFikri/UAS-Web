<?php
require 'functions.php';

if(isset($_POST["register"])) {
    if(registrasi($_POST) > 0) {
        echo "<script>
                alert('User baru berhasil ditambahkan!');
                document.location.href = 'login.php';
              </script>";
    } else {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Registrasi</title>
    <link rel="stylesheet" href="my.css">
</head>
<body>
<div class="container">
    <h1>Registrasi Data</h1>
    
    <form action="" method="post">
        <div class="form-group">
            <label for="username">Username :</label>
            <input type="text" name="username" id="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password :</label>
            <input type="password" name="password" id="password" required>
        </div>
        
        <div class="form-group">
            <label for="password2">Konfirmasi Password :</label>
            <input type="password" name="password2" id="password2" required>
        </div>
        
        <div class="form-group">
            <button type="submit" name="register">Register</button>
            <button type="reset">Cancel</button>
        </div>
    </form>
    
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</div>
</body>
</html>