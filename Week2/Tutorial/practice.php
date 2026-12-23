<?php
	$name="Niharika";
	$age=19;
	$image="image/image.jpg";
	$text="This is image";

	$resources=[
	"title"=> "CSS layout guide",
	"image"=> "image/image.jpg"
	];
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
<title>Week2-accessing values from php variables in html</title>
</head>
<body>
<h1><?=$name?></h1>
<h1>Title:<?= $resources["title"] ?></h1>
<h2><?=$age?><h2>
<img src="<?= $image ?>"alt="<?= $text ?>">
<img src="<?= $resources["image"] ?>">
</body>
</html>