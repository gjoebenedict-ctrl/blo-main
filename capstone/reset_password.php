<?php
session_start();
include 'connection.php';

$token = $_GET['token'] ?? '';
$error = '';
$valid_token = false;

if ($token) {
    $stmt = $conn->prepare("SELECT client_id, token_expiry FROM clients WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $clientResult = $stmt->get_result();

    if ($clientResult->num_rows === 0) {
        $stmt = $conn->prepare("SELECT employee_id, token_expiry FROM employees WHERE reset_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $clientResult = $stmt->get_result();
        $is_employee = true;
    } else {
        $is_employee = false;
    }

    if ($clientResult->num_rows === 1) {
        $user = $clientResult->fetch_assoc();
        $expiry = strtotime($user['token_expiry']);
        $now = time();

        if ($expiry >= $now) {
            $valid_token = true;
        } else {
            $error = "This reset link has expired.";
        }
    } else {
        $error = "Invalid or expired reset link.";
    }
    $stmt->close();
} else {
    $error = "No reset token provided.";
}

$reset_errors = $_SESSION['reset_errors'] ?? [];
$old = $_SESSION['reset_old'] ?? [];
unset($_SESSION['reset_errors'], $_SESSION['reset_old']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f7f7f7;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .reset-box {
      background: #ffffff;
      padding: 40px 35px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
    }

    .reset-box h4 {
      font-weight: 700;
      margin-bottom: 25px;
      color: #123458;
      text-align: center;
    }

    .form-label {
      font-weight: 600;
      color: #333;
    }

    .btn-custom {
      background-color: #123458;
      color: #fff;
      font-weight: 600;
      border-radius: 5px;
      padding: 10px 15px;
      border: none;
    }

    .btn-custom:hover {
      background-color: #0f2a3d;
    }

    .alert {
      font-size: 0.95em;
    }
  </style>
</head>
<body>

<div class="reset-box">
  <h4>🔒 Reset Your Password</h4>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($valid_token): ?>
    <?php if (isset($reset_errors['form'])): ?>
      <div class="alert alert-danger"><?= $reset_errors['form'] ?></div>
    <?php endif; ?>

    <form action="resetcontroller.php" method="POST">
      <input type="hidden" name="token" value="<?= htmlspecialchars($old['token'] ?? $_GET['token'] ?? '') ?>" />
      <input type="hidden" name="is_employee" value="<?= isset($old['is_employee']) && $old['is_employee'] ? '1' : '0' ?>" />

      <div class="mb-3 position-relative">
  <label for="new_password" class="form-label">New Password</label>
  <div class="input-group">
    <input type="password" class="form-control <?= isset($reset_errors['new_password']) ? 'is-invalid' : '' ?>" id="new_password" name="new_password" placeholder="Enter new password" required>
    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password"><i class="bi bi-eye-slash"></i></button>
  </div>
  <?php if (isset($reset_errors['new_password'])): ?>
    <div class="invalid-feedback d-block"><?= $reset_errors['new_password'] ?></div>
  <?php endif; ?>
</div>

<div class="mb-3 position-relative">
  <label for="confirm_password" class="form-label">Confirm New Password</label>
  <div class="input-group">
    <input type="password" class="form-control <?= isset($reset_errors['confirm_password']) ? 'is-invalid' : '' ?>" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="confirm_password"><i class="bi bi-eye-slash"></i></button>
  </div>
  <?php if (isset($reset_errors['confirm_password'])): ?>
    <div class="invalid-feedback d-block"><?= $reset_errors['confirm_password'] ?></div>
  <?php endif; ?>
</div>

      <button type="submit" class="btn btn-custom w-100">Reset Password</button>
    </form>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.toggle-password').forEach(button => {
  button.addEventListener('click', function () {
    const targetId = this.getAttribute('data-target');
    const input = document.getElementById(targetId);
    const icon = this.querySelector('i');

    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    } else {
      input.type = 'password';
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    }
  });
});
</script>


</body>
</html>
