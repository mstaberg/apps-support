<?php
unset($_SESSION['user_id']);
unset($_SESSION['user_login']);
unset($_SESSION['is_admin']);


header('Location: index.php');
exit;
