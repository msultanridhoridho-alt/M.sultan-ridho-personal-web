<?php
// pages/login.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header('Location: index.php?page=home');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, username, password, nama, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php?page=home';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Harap isi semua field!';
    }
}
?>

<div class="page-content">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card login-card shadow-lg">
        <div class="card-header text-center py-4">
          <div class="login-icon mb-2">🔑</div>
          <h4 class="mb-0 fw-bold">Login</h4>
          <p class="text-muted small mt-1 mb-0">Masuk ke akun Anda</p>
        </div>
        <div class="card-body p-4">
          <?php if ($error): ?>
            <div class="alert alert-danger">
              ⚠️ <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>
          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label fw-semibold">👤 Username</label>
              <input type="text" name="username" class="form-control form-control-lg"
                     placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold">🔒 Password</label>
              <input type="password" name="password" class="form-control form-control-lg"
                     placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
              🚀 Masuk
            </button>
          </form>
          <div class="mt-3 text-center">
            <small class="text-muted">
              💡 Default: username <strong>admin</strong> / password <strong>password</strong>
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>