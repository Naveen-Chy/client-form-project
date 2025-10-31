<?php
session_start();
require '../config/db.php';

$error = '';
if ($_POST) {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if (empty($username) || empty($password)) {
    $error = "Please enter username and password!";
  } else {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
      $_SESSION['admin'] = true;
      $_SESSION['admin_id'] = $admin['id'];
      header("Location: dashboard.php");
      exit;
    } else {
      $error = "Invalid username or password!";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
    rel="stylesheet">
  <style>
    body {
      background-image: url(../assets/bg_banner.jpg);
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      height: 100vh;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      font-family: "Nunito", sans-serif;
    }
    .login-card {
      max-width: 500px;
      margin: auto;
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      background-color: #ffffffab;
    }
    .fw-bold {
      font-weight: 400 !important;
      margin: 0px;
      font-size: 15px;
    }
    .btn-login {
      border-radius: 50px;
      padding: 12px;
      font-weight: 600;
    }
    button.btn.btn-primary.w-100.btn-login {
      background-color: #442802;
      border: none;
      border-radius: 5px;
      box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
      font-size: 16px;
      font-weight: 400 !important;
      text-transform: uppercase;
    }
    h5.mb-3.Panel {
      color: #442802;
      font-weight: 700;
    }
    input.form-control.form-control-lg {
      border-radius: 5px;
      font-size: 16px;
      color: #999;
      box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px;
      height: 38px !important;
    }
  </style>
</head>
<body>
  <div class="login-card w-100 px-3">
    <div class="_admin_pn p-5">
      <div class="card-header text-center">
        <h5 class="mb-3 Panel">Admin Panel</h5>
      </div>
      <div class="Admin_Panel">
        <?php if ($error): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" autocomplete="off" placeholder="Username *" class="form-control form-control-lg" required
              autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" autocomplete="off" placeholder="Password *" class="form-control form-control-lg" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 btn-login">
            Login
          </button>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>