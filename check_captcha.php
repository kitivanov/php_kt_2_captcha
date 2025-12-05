<?php
session_start();

$userInput = $_POST['captcha_input'] ?? '';

if (empty($_SESSION['captcha_code'])) {
    die("Ошибка сервера: Captcha не была сгенерирована.");
}

if (strcasecmp($userInput, $_SESSION['captcha_code']) === 0) {
    echo "<h2 style='color: green;'>Верно!</h2>";
} else {
    echo "<h2 style='color: red;'>Неверно!</h2>";
}

echo "<br><a href='index.php'>Попробовать снова</a>";