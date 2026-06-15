<?php
// СТРОГО НА ПЕРВОЙ СТРОКЕ ФАЙЛА, БЕЗ ПРОБЕЛОВ СЛЕВА
session_start();

$allowed_themes = ['light', 'dark'];
// Сначала проверяем куку, которая уже есть у пользователя
$theme = $_COOKIE['theme'] ?? 'light'; 

// Обработка смены темы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_theme = $_POST['theme'] ?? 'light';

    if (in_array($new_theme, $allowed_themes, true)) {
        $theme = $new_theme; // Обновляем локально для текущей страницы
        
        // Устанавливаем куку
        setcookie('theme', $theme, time() + 86400 * 30, '/', '', false, true); 
    }

    // Перенаправляем, чтобы сбросить POST-данные
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

require 'header.php';
?>

<h1>Настройки темы</h1>
<p>Текущая тема: 
    <strong><?php echo ($theme === 'dark') ? 'Темная' : 'Светлая'; ?></strong>
</p>

<form method="post">
    <label>
        <input type="radio" name="theme" value="light" <?php echo ($theme === 'light') ? 'checked' : ''; ?>> Светлая тема
    </label><br>
    <label>
        <input type="radio" name="theme" value="dark" <?php echo ($theme === 'dark') ? 'checked' : ''; ?>> Темная тема
    </label><br>
    <button type="submit">Сохранить тему</button>
</form>

<?php require 'footer.php'; ?>