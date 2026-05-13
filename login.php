<?php
include 'koneksi.php';
session_start();

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['id_admin'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Mencari admin di database
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $data  = mysqli_fetch_assoc($query);

    if (mysqli_num_rows($query) > 0) {
        // Simpan data ke Session
        $_SESSION['id_admin']   = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['username']   = $data['username'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - INV-SADIVA</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-body"> 
    <div class="login-container">
        <div class="login-box">
            <div class="header-login">
                <i class="fas fa-warehouse"></i>
                <h2>INV-SADIVA</h2>
                <p>Silahkan masuk ke sistem</p>
            </div>
            
            <?php if(isset($error)) : ?>
                <div class="error-msg">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group-login">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group-login">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-submit-login">LOGIN</button>
            </form>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>