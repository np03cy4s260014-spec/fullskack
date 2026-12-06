<?php

require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "Full Stack Development",
        "description" => "Learn how to create websites using HTML, CSS, JavaScript and PHP.",
        "image" => "images/fullstack.png",
        "alt" => "Full Stack Development",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "audio" => "audios/fullstack.mp3",
        "video" => "videos/fullstack.mp4"
    ],

    [
        "title" => "Artificial Intelligence",
        "description" => "Explore how AI works",
        "image" => "images/ai.png",
        "alt" => "Artificial Intelligence",
        "category" => [
            "Name" => "Technology",
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "audio" => "audios/ai.mp3",
        "video" => "videos/ai.mp4"
    ],

    [
        "title" => "Computer Networking",
        "description" => "Learn how computers connect",
        "image" => "images/network.jpg",
        "alt" => "Computer Networking",
        "category" => [
            "Name" => "Networking",
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ],
        "audio" => "audios/network.mp3",
        "video" => "videos/network.mp4"
    ],

    [
        "title" => "Cyber Security",
        "description" => "Learn how to protect computers and information online.",
        "image" => "images/cybersecurity.jpg",
        "alt" => "Cyber Security",
        "category" => [
            "Name" => "Security",
            "Level" => "Advanced",
            "Length" => "5 weeks"
        ],
        "audio" => "audios/cybersecurity.mp3",
        "video" => "videos/cybersecurity.mp4"
    ],

    [
        "title" => "Fundamentals of Computing",
        "description" => "To understand the fundamentals of computers.",
        
        "image" => "images/foc.jpg",
        "alt" => "Fundamentals of Computing",
        "category" => [
            "Name" => "Computing",
            "Level" => "Beginner",
            "Length" => "2 weeks"
        ],
        "audio" => "audios/foc.mp3",
        "video" => "videos/foc.mp4"
    ]

];

require_once 'functions.php';
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BB Elearning Website</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header>

    <nav class="navbar">

        <a href="#home" class="logo">BisestaBasnet</a>

        <ul class="nav-list">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#beginner">Beginner Courses</a></li>
            <li><a href="#glance">Course Summary</a></li>
            <li><a href="#about">About</a></li>
        </ul>

    </nav>

</header>

<section class="hero" id="home">

    <p class="welcome"></p>

    <h1>Explore Elearning</h1>

    <p>Start your learning journey with BB Elearning.</p>

</section>

<main>

    <section class="courses-section" id="courses">

        <div class="section-heading">
            
            <h2>Explore Our Topics</h2>
        </div>

        <div class="course-grid">

            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <div class="course-image">

                        <img
                            src="<?php echo $course["image"]; ?>"
                            alt="<?php echo $course["alt"]; ?>"
                        >

                    </div>

                    <div class="course-content">

                        <h3><?php echo $course["title"]; ?></h3>

                        <p><?php echo $course["description"]; ?></p>

                        <p class="course-detail">
                            Category: <?php echo $course["category"]["Name"]; ?>
                        </p>

                        <p class="course-detail">
                            Duration: <?php echo $course["category"]["Length"]; ?>
                        </p>

                        <details class="lesson">

                            <summary>Watch Video</summary>

                            <video controls preload="metadata">
                                <source
                                    src="<?php echo $course["video"]; ?>"
                                    type="video/mp4"
                                >
                            </video>

                        </details>

                        <details class="lesson">

                            <summary>Listen to Podcast</summary>

                            <audio controls preload="none">
                                <source
                                    src="<?php echo $course["audio"]; ?>"
                                    type="audio/mpeg"
                                >
                            </audio>

                        </details>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="extra-section" id="beginner">

        <div class="section-heading">
            
            <h2>Beginner Courses</h2>
        </div>

        <div class="course-grid">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <div class="course-image">

                        <img
                            src="<?php echo $course["image"]; ?>"
                            alt="<?php echo $course["alt"]; ?>"
                        >

                    </div>

                    <div class="course-content">

                        <h3><?php echo $course["title"]; ?></h3>

                        <p><?php echo $course["description"]; ?></p>

                        <p class="course-detail">
                            Category: <?php echo $course["category"]["Name"]; ?>
                        </p>

                        <p class="course-detail">
                            Duration: <?php echo $course["category"]["Length"]; ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="extra-section" id="glance">

        <div class="section-heading">
            
            <h2>Course at a Glance</h2>
        </div>

        <ul class="summary-list">

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?php echo $summary; ?></li>

            <?php endforeach; ?>

        </ul>

        <div class="total-time">
            <h3>Total study time: <?php echo $totalWeeks; ?> weeks</h3>
        </div>

    </section>

    <section class="information-section" id="about">

        <h2>About Us</h2>

        <p>BB Elearning provides learning resources to help students understand computing and technology.</p>

    </section>

</main>

<footer>

    <p>© 2026 BB Elearning Website. All Rights Reserved.</p>

</footer>

</body>
</html>