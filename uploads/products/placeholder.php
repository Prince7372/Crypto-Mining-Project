<?php
// Generate a placeholder image for products without images
header('Content-Type: image/png');

$width = 300;
$height = 300;

$image = imagecreatetruecolor($width, $height);

// Colors
$bgColor = imagecolorallocate($image, 248, 250, 252);
$textColor = imagecolorallocate($image, 107, 114, 128);
$borderColor = imagecolorallocate($image, 229, 231, 235);

// Fill background
imagefill($image, 0, 0, $bgColor);

// Draw border
imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);

// Add text
$text = "No Image";
$fontSize = 5;
$textWidth = imagefontwidth($fontSize) * strlen($text);
$textHeight = imagefontheight($fontSize);
$x = ($width - $textWidth) / 2;
$y = ($height - $textHeight) / 2;

imagestring($image, $fontSize, $x, $y, $text, $textColor);

// Output
imagepng($image);
imagedestroy($image);
