<?php 
session_start();
$theme = $_COOKIE['theme'] ?? 'light';
?>

<?php require 'header.php'; ?>

<?php 

if (isset($_SESSION['user'])):?>;
    <p>Привет <?php echo htmlspecialchars($_SESSION['user']); ?>
        Вы успешно авторизованы
    </p>
    <p>
        Ваша тема<strong><?php echo ($theme == 'dark') ? 'Тёмная' : 'Светлая ';?></strong>
    </p>
<?php else: ?>

    <p>Вы не авторизованы</p>
    <p>Пожалуйста пройдите авторизацию
        <a href="login.php">Войдите</a>
    </p>
<?php endif; ?>

<?php require 'footer.php'; ?>
