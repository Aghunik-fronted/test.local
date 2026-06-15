<?php 
session_start();
// перенаправляем, если залогинен
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($login === 'admin' && $pass === '123') {
        $_SESSION['user'] = 'admin';
        session_regenerate_id(true);
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль. (admin/123)';
    }
}
require 'header.php';
?>

<h1>Авторизация</h1>
<?php if($error): ?>
    <p>Ошибка авторизации</p>
    <?php endif; ?>

    <form method="post">
        <label for="">Логин: <br>
            <input type="text" name="login" require>
        </label><br><br>
        <label>Пароль: <br>
            <input type="text" name="password" require>
        </label><br><br>
        <button type="submit">Войти</button>
    </form>
    <?php require 'footer.php'; ?>