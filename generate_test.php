<?php
include_once('./lib/teabag_3d/classes/teabagFront.php');

$captcha = new teabagFace();
$captcha->setMethod('file');
$captcha->setSavePath($captcha->getBasePath() . '/images/');

$imgFile = $captcha->generate();
$code = $captcha->getCode();

echo "Generated CAPTCHA image: images/" . $imgFile . "\n";
echo "CAPTCHA code: " . $code . "\n";
?>
