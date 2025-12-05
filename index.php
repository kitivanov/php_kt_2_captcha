<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CAPTCHA</title>
</head>
<body>

<h2>Введите символы с картинки</h2>

<form action="check_captcha.php" method="post">
    <p>
        <img src="generate_captcha.php" alt="CAPTCHA">
    </p>

    <input type="text" name="captcha_input" placeholder="Введите текст" required>
    <button type="submit">Проверить</button>
</form>

</body>
</html>