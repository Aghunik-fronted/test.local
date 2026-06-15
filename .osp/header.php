<?php 
// читаем тему из куки
$theme = $_COOKIE['theme'] ?? 'light';

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <a href="index.php">Главная</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="setting.php">Настройка темы</a>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php">Войти</a>
        <?php endif; ?>
    </div>
</body>
</html>