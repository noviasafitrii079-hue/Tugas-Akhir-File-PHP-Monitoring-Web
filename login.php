<?php
session_start();
if (isset($_SESSION['admin'])) header("Location: index.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background: #f4f7fb; }
    .login-card { max-width: 410px; margin: 90px auto; padding: 2.5rem 2rem; border-radius: 20px; box-shadow: 0 8px 30px 0 #171e337a; background: #fff; }
    .input-group-text { background: #e9ecef; }
    .form-control:focus { box-shadow: 0 0 0 0.2rem #0d6efd4d; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="text-center mb-4">
    <i class="bi bi-person-circle" style="font-size: 3rem;color:#0d6efd;"></i>
    <h3 class="mt-2">Admin Login</h3>
  </div>
  <form action="cek_login.php" method="POST" autocomplete="off">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" class="form-control" name="username" required placeholder="Masukkan username">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <div class="input-group" id="show_hide_password">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" class="form-control" name="password" required id="password" placeholder="Masukkan password">
        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
          <i class="bi bi-eye-slash" id="icon-eye"></i>
        </button>
      </div>
    </div>
    <?php if(isset($_GET['err'])): ?>
      <div class="alert alert-danger py-2"><?php echo htmlspecialchars($_GET['err']); ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
  </form>
</div>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const pass = document.getElementById('password');
    const icon = document.getElementById('icon-eye');
    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        pass.type = "password";
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
});
</script>
</body>
</html>
