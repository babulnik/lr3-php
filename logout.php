   <?php
   session_start();
   session_destroy();
   setcookie('auth_token', '', time() - 3600, '/');
   setcookie('user_bg', '', time() - 3600, '/');
   setcookie('user_font', '', time() - 3600, '/');
   header('Location: auth.php');
   exit;