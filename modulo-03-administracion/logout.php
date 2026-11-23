<?php
session_start();
session_unset();
session_destroy();
setcookie('emi_remember', '', time() - 3600, '/');
header('Location: /tienda-emi/dashboard/index.php');
exit;
