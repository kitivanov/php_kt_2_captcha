<?php
session_start();

function generateRandomString($length = 5) {
    $chars = 'ILOVEPHP1234567';
    $str = '';
    for ($i = 0; $i < $length; $i++) {
        $str .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $str;
}

$captchaText = generateRandomString();
$_SESSION['captcha_code'] = $captchaText;

$background = 'noise.jpg';
if (file_exists($background)) {
    $image = imagecreatefromjpeg($background);
} else {
    $image = imagecreatetruecolor(350, 100);
    $bg = imagecolorallocate($image, 240, 240, 240);
    imagefill($image, 0, 0, $bg);
}

$w = 200;
$h = 60;

$font = 'C:/Windows/Fonts/arial.ttf';
$useTTF = file_exists($font);

$startX = 20;
$spacing = 40;

for ($i = 0; $i < strlen($captchaText); $i++) {
    $color = imagecolorallocate($image, rand(0, 120), rand(0, 120), rand(0, 120));

    $x = (int)($startX + $i * $spacing);
    $y = (int)($h / 2 + rand(-5, 0));

    if ($useTTF) {
        $size = rand(18, 25);
        $angle = rand(-5, 10);
        imagettftext($image, (int)$size, $angle, $x, $y, $color, $font, $captchaText[$i]);
    } else {
        imagestring($image, 5, $x, (int)($h / 3), $captchaText[$i], $color);
    }
}

for ($i = 0; $i < 50; $i++) {
    $noiseColor = imagecolorallocate($image, rand(150, 255), rand(150, 255), rand(150, 255));
    imagesetpixel($image, rand(0, $w), rand(0, $h), $noiseColor);
}

for ($i = 0; $i < 3; $i++) {
    $lineColor = imagecolorallocate($image, rand(100, 200), rand(100, 200), rand(100, 200));
    imageline($image, rand(0, $w), rand(0, $h), rand(0, $w), rand(0, $h), $lineColor);
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

imagejpeg($image);
