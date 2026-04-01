<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username='$username'
        AND password='$password'
        AND role_id = 1
    ");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($query);
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $_SESSION['login_error'] = true;
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

// cek session error
$error_status = false;
if (isset($_SESSION['login_error'])) {
    $error_status = true;
    unset($_SESSION['login_error']); // biar nggak muncul lagi saat refresh
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    body {
        background: #121212;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }

    .login-box {
        background: #fff;
        width: 360px;
        padding: 40px 35px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        text-align: center;
        position: relative;
    }

    .login-box h2 {
        margin-bottom: 30px;
        font-size: 26px;
        color: #111;
        letter-spacing: 0.5px;
    }

    .login-box input {
        width: 100%;
        padding: 14px 15px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        transition: 0.2s border;
    }

    .login-box input:focus {
        border-color: #007bff;
        outline: none;
    }

    .login-box button {
        width: 100%;
        padding: 14px 0;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s background;
    }

    .login-box button:hover {
        background: #0056b3;
    }
</style>

</head>
<body>

<div class="login-box">
    <h2>Login Admin</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

<?php if($error_status): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: 'Username atau Password salah!',
        confirmButtonColor: '#007bff',
        heightAuto: false,
        scrollbarPadding: false
    });
</script>
<?php endif; ?>

</body>
</html>
