<?php
// create_placeholder.php
$targetDir = __DIR__ . '/assets/uploads/images';
$targetFile = $targetDir . '/kannada_literature.jpg';

// Create directory if not exists
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Create a 800x600 image
$im = @imagecreate(800, 600)
    or die("Cannot Initialize new GD image stream");

// Set background color (Gold/Yellowish)
$bg_color = imagecolorallocate($im, 255, 215, 0);

// Set text color (Red)
$text_color = imagecolorallocate($im, 139, 0, 0);

// Add some text
$text = "Kannada Literature";
// Centered text calculation (approximate)
$font = 5; // Largest built-in font
$textWidth = imagefontwidth($font) * strlen($text);
$textHeight = imagefontheight($font);
$x = (800 - $textWidth) / 2;
$y = (600 - $textHeight) / 2;

imagestring($im, $font, $x, $y, $text, $text_color);

// Add a border
$border_color = imagecolorallocate($im, 0, 0, 0);
imagerectangle($im, 0, 0, 799, 599, $border_color);
imagerectangle($im, 10, 10, 789, 589, $border_color);

// Save the image
if (imagejpeg($im, $targetFile)) {
    echo "<h1>Success!</h1>";
    echo "<p>Created placeholder image at: $targetFile</p>";
    echo "<p>Size: " . filesize($targetFile) . " bytes</p>";
    echo "<img src='assets/uploads/images/kannada_literature.jpg' style='max-width:500px'>";
} else {
    echo "<h1>Error</h1>";
    echo "<p>Failed to save image.</p>";
}

imagedestroy($im);
?>
