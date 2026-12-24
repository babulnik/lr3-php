   <?php
   require 'db.php';
   session_start();

   // АВТОМАТИЧЕСКАЯ АВТОРИЗАЦИЯ ПО COOKIE
   if (!isset($_SESSION['user_id']) && isset($_COOKIE['auth_token'])) {
       $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
       $stmt->execute([$_COOKIE['auth_token']]);
       $user = $stmt->fetch();
       if ($user) {
           $_SESSION['user_id'] = $user['id'];
           $_SESSION['username'] = $user['username'];
           setcookie('user_bg', $user['bg_color'], time() + (86400 * 30), "/");
           setcookie('user_font', $user['font_color'], time() + (86400 * 30), "/");
       }
   }

   if (!isset($_SESSION['user_id'])) {
       header('Location: auth.php');
       exit;
   }

   $bg = $_COOKIE['user_bg'] ?? '#ffffff';
   $font = $_COOKIE['user_font'] ?? '#000000';
   ?>
   <!DOCTYPE html>
   <html>
   <head><title>Главная</title></head>
   <body style="background-color: <?= $bg ?>; color: <?= $font ?>;">
       <h1>Привет, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
       <p>Настройки применены из Cookies.</p>
       <a href="logout.php">Выйти (Разлогиниться)</a>
   </body>
   </html>