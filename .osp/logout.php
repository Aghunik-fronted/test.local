<?php
session_start();

$_SESSION = [];

// уничтожаем файл сессии на сервере
session_destroy();

// удалим куки
setcookie('PHPSESSID', '', time()-3600, '/');

header('Location: index.php');
exit;


?>