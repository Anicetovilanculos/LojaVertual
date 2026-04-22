<?php
session_start();
session_destroy();
setcookie('tema', '', time() - 3600, "/");
setcookie('admin_ultimo_acesso', '', time() - 3600, "/");
header("Location: index.php");
exit;
?>