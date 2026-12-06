<?php
$name="Bisesta";
$age= 19;
$image="image/pexels.jpg";
$alt_txt="A picture";
$resources=[
"title"=>"CSS layout guide",
"image"=>"image/pexels.jpg"
];
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="style.css">
<title>Week2-accessing values from php variables in html</title>

</head>
<body>
<h1>Title:<?= $resources["title"] ?></h1>
<h1><?= $name ?></h1>
<p></p>
<h3><?= $age ?></h3>
<img src="<?= $image ?>" alt="<?= $alt_txt ?>">
<img src="<?= $resources["image"] ?>">

</body>
</html>