<?php
session_start();

// すでにログイン済みの場合
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
  header('Location: admin_dashboard.php');
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = isset($_POST['username']) ? $_POST['username'] : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';

  $admin_user = 'sheamayo';
  $admin_pass = 'Ezstash0';

  if ($username === $admin_user && $password === $admin_pass) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header('Location: admin_dashboard.php');
    exit;
  } else {
    $error = 'ユーザー名またはパスワードが違います';
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>管理者ログイン - TicketJam 管理</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      padding: 36px 40px;
    }
    .login-header { text-align: center; margin-bottom: 28px; }
    .login-header h1 { color: #333; font-size: 26px; margin-bottom: 6px; }
    .login-header p { color: #666; font-size: 13px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; margin-bottom: 6px; color: #333; font-weight: 600; font-size: 13px; }
    .form-group input {
      width: 100%; padding: 12px; border: 1px solid #ddd;
      border-radius: 6px; font-size: 14px; transition: border-color .3s;
    }
    .form-group input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,.1); }
    .submit-btn {
      width: 100%; padding: 12px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white; border: none; border-radius: 6px;
      font-size: 15px; font-weight: 600; cursor: pointer;
      transition: transform .2s, box-shadow .2s;
    }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,.4); }
    .submit-btn:active { transform: translateY(0); }
    .error-message {
      background: #fee; color: #c33; padding: 11px; border-radius: 6px;
      margin-bottom: 16px; font-size: 13px; border-left: 4px solid #c33;
    }
    .demo-info {
      background: #f0f4ff; padding: 11px; border-radius: 6px;
      margin-top: 16px; font-size: 12px; color: #667eea; border-left: 3px solid #667eea;
    }
  </style>
</head>
<body>
<div class="login-container">
  <div class="login-header">
    <h1>🔐 管理者ログイン</h1>
    <p>TicketJam 管理システム</p>
  </div>

  <?php if ($error): ?>
    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="username">ユーザー名</label>
      <input type="text" id="username" name="username" required placeholder="ユーザー名を入力">
    </div>
    <div class="form-group">
      <label for="password">パスワード</label>
      <input type="password" id="password" name="password" required placeholder="パスワードを入力">
    </div>
    <button type="submit" class="submit-btn">ログイン</button>
  </form>

  <div class="demo-info">
    <strong>認証情報：</strong><br>
    ユーザー名: <code>sheamayo</code> &nbsp; パスワード: <code>Ezstash0</code>
  </div>
</div>
</body>
</html>
