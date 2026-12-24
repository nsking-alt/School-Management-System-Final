<?php
session_start();
require_once "admincookie.php";
$error = "";
$remembered = $_COOKIE["admin_name"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($username == "admin" && $password == "admin27522") {
        session_regenerate_id(true);
        $_SESSION["admin"] = $username;
        if (isset($_POST["remember"])) rememberAdmin($username);
        else {
          forgetAdmin();
        }
        header("Location: admin.php");
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login Page For Admin</title>
    <link rel="stylesheet" href="admin.css">
  </head>
  <body class="login-body">
    <div class="login-card">
      <h1>Admin Login</h1>
      <?php if($error) echo '<p class="error-message">'.htmlspecialchars($error).'</p>'; ?>
      <form method="post">
        <label>Username</label>
        <input name="username" value="<?php echo htmlspecialchars($remembered); ?>" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label class="remember-line">
          <input type="checkbox" name="remember"> Remember username
        </label>
        <button class="primary-btn">Login</button>
      </form>
      <p class="login-hint">Username: admin | Password: admin27522</p>
    </div>
  </body>
</html>
