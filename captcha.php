<?php
session_start();
// Generate random number for CAPTCHA
$captcha = rand(1000, 9999);
$_SESSION['captcha'] = $captcha;
// Create a 50x24 image
$image = imagecreatetruecolor(50, 24);
// Define colors
$background = imagecolorallocate($image, 22, 86, 165); // Blue background
$foreground = imagecolorallocate($image, 255, 255, 255); // White text
// Fill background and add text
imagefill($image, 0, 0, $background);
imagestring($image, rand(3, 5), rand(5, 15), rand(5, 10), $captcha, $foreground);
// Prevent caching and output as PNG
header("Cache-Control: no-store, no-cache");
header("Content-type: image/png");
imagepng($image);
imagedestroy($image);
?>