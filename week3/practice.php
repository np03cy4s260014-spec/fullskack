
<?php
$photos = [

    [
        "image" => "images/ai.png",
        "caption" => "Picture of css",
        "Photographer" => "Sushant Kc"
    ],

    [
        "image" => "images/fullstack.png",
        "caption" => "Picture of html",
        "Photographer" => "Anjila Kc"
    ],

    [
        "image" => "images/cybersecurity.jpg",
        "caption" => "Picture of php",
        "Photographer" => "Sushan Adhikari"
    ],

    [
        "image" => "images/image4.png",
        "caption" => "Picture of js",
        "Photographer" => "Shreya Kc"
    ],

    [
        "image" => "images/image5.png",
        "caption" => "Picture of MYSQL",
        "Photographer" => "Aashraya Kc"
    ]

];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Extra Class content</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>My Gallery</h1>

<div class="gallery">

    <?php foreach ($photos as $photo): ?>
        <figure>
            <img src="<?= $photo["image"] ?>" alt="<?= $photo["caption"] ?>">

            <figcaption>
                <strong><?= $photo["caption"] ?></strong>
                <h6>Photo by: <?= $photo["Photographer"] ?></h6>
            </figcaption>
        </figure>
    <?php endforeach; ?>

</div>

</body>
</html>
