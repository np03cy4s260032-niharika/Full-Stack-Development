<?php
require_once __DIR__ . '/function.php';

$featuredCourses = [

    [
        "title" => "Web Development",

        "description" => "Learn the basics of creating websites and web pages.",

        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800",

        "alt" => "Computer and programming",

        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],

        "link" => "#web-details",

        "topics" => [
            "HTML: Used to create the structure of websites.",
            "CSS: Used to style and design web pages.",
            "JavaScript: Used to add interactive features."
        ],

        "reason" => "Learning web development helps students understand how websites are designed and created. It also develops creativity and problem-solving skills.",

        "resource" => "https://developer.mozilla.org/en-US/docs/Learn_web_development",

        "resourceName" => "Explore Web Development"
    ],


    [
        "title" => "Computer Networks",

        "description" => "Understand how computers connect and communicate with each other.",

        "image" => "https://iicteducation.com/wp-content/uploads/2023/09/computer.jpg",

        "alt" => "Computer network technology",

        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],

        "link" => "#network-details",

        "topics" => [
            "LAN: Local Area Network.",
            "WAN: Wide Area Network.",
            "Routers: Connect different networks.",
            "Switches: Connect devices within a network.",
            "Wi-Fi: Allows wireless network connections."
        ],

        "reason" => "Learning about networks helps students understand how the internet works and how different devices communicate with each other.",

        "resource" => "https://www.cisco.com/site/us/en/learn/topics/networking/what-is-computer-networking.html",

        "resourceName" => "Explore Computer Networks"
    ],


    [
        "title" => "Study Skills",

        "description" => "Develop better learning habits and improve your study routine.",

        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800",

        "alt" => "Study planning notebook",

        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],

        "link" => "#study-details",

        "topics" => [
            "Time Management: Organising study time.",
            "Note-taking: Recording important information.",
            "Goal Setting: Creating learning targets.",
            "Active Learning: Taking part in the learning process.",
            "Revision: Reviewing lessons regularly."
        ],

        "reason" => "Good study skills help students stay organised, focused and confident. They also make learning easier and more effective.",

        "resource" => "https://www.khanacademy.org/",

        "resourceName" => "Explore Study Resources"
    ]

];


// ========================================
// 3. PHP ARRAY FUNCTIONS
// ========================================

// Using array_filter()
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");


// Using array_map()
$courseSummaries = getCourseSummaries($featuredCourses);


// Using array_reduce()
$totalWeeks = getTotalWeeks($featuredCourses);

?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyNest - Niharika Khadka</title>

    <link rel="stylesheet" href="index.css">

</head>


<body>


<!-- HEADER -->

<header>

    <h1>Niharika Khadka Website</h1>

    <p>A little space to learn, grow and explore ♡</p>

</header>



<!-- NAVIGATION -->

<nav>

    <a href="#home">Home</a>

    <a href="#courses">Courses</a>

    <a href="#beginner-courses">Beginner Courses</a>

    <a href="#resources">Resources</a>

    <a href="#media">Media</a>

    <a href="#about">About</a>

</nav>



<main>


    <!-- WELCOME SECTION -->

    <section id="home">

        <h2>Welcome to StudyNest!</h2>

        <p class="introduction">

            Hello! I'm Niharika Khadka, and welcome to my learning
            platform. This website is created to make learning easier,
            more interesting and accessible for students. Here, you can
            explore different learning areas, discover useful educational
            resources, and improve your knowledge and skills.
            I hope you enjoy exploring my website!

        </p>


        <div class="welcome-images">

            <figure>

                <img
                    src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?w=800"
                    alt="Students studying together"
                >

                <figcaption>Learning together ♡</figcaption>

            </figure>


            <figure>

                <img
                    src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800"
                    alt="Student writing study notes"
                >

                <figcaption>Making learning easier ♡</figcaption>

            </figure>

        </div>

    </section>



    <div class="content-layout">


        <div class="learning-content">


            <!-- COURSES SECTION -->

            <section id="courses">

                <h2>Explore Our Courses</h2>

                <p>
                    Discover interesting topics and find something
                    new to learn. Choose a course to explore more!
                </p>


                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                            <a
                                href="<?= htmlspecialchars($course['link']) ?>"
                                class="read-more"
                            >
                                Learn More
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>



            <!-- COURSE POPUPS -->

            <?php foreach ($featuredCourses as $course): ?>

                <div
                    id="<?= htmlspecialchars(ltrim($course['link'], '#')) ?>"
                    class="course-popup"
                >

                    <div class="popup-content">

                        <a href="#courses" class="close-popup">
                            × Close
                        </a>

                        <h2>
                            <?= htmlspecialchars($course['title']) ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($course['description']) ?>
                        </p>

                        <p>
                            <strong>Level:</strong>

                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </p>

                        <p>
                            <strong>Duration:</strong>

                            <?= htmlspecialchars($course['category']['Length']) ?>
                        </p>


                        <h3>Topics Covered</h3>

                        <ul>

                            <?php foreach ($course['topics'] as $topic): ?>

                                <li>
                                    <?= htmlspecialchars($topic) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>


                        <h3>Why Learn This Course?</h3>

                        <p>
                            <?= htmlspecialchars($course['reason']) ?>
                        </p>


                        <a
                            href="<?= htmlspecialchars($course['resource']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >

                            <?= htmlspecialchars($course['resourceName']) ?>

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>



            <!-- BEGINNER COURSES -->

            <section id="beginner-courses">

                <h2>Perfect for Beginners</h2>

                <p>
                    Just getting started? These beginner-friendly
                    courses are a great place to begin your journey.
                </p>


                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course">

                            <img
                                src="<?= htmlspecialchars($course['image']) ?>"
                                alt="<?= htmlspecialchars($course['alt']) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['description']) ?>
                            </p>

                            <p>Level: Beginner</p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>



            <!-- COURSE SUMMARIES -->

            <section>

                <h2>Course at a Glance</h2>

                <p>Here is a quick look at all our courses.</p>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= htmlspecialchars($summary) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </section>



            <!-- TOTAL STUDY TIME -->

            <section>

                <h2>Your Learning Journey</h2>

                <p>
                    Total study time for all courses:

                    <strong>
                        <?= $totalWeeks ?> weeks
                    </strong>
                </p>

            </section>



            <!-- RESOURCES -->

            <section id="resources">

                <h2>Useful Learning Resources</h2>

                <p>
                    Explore these websites to discover more
                    learning materials and tutorials.
                </p>


                <ul>

                    <li>

                        <a href="https://www.w3schools.com/"
                           target="_blank"
                           rel="noopener noreferrer">

                            W3Schools

                        </a>

                        - Learn HTML, CSS and programming.

                    </li>


                    <li>

                        <a href="https://developer.mozilla.org/"
                           target="_blank"
                           rel="noopener noreferrer">

                            MDN Web Docs

                        </a>

                        - Explore web development tutorials.

                    </li>


                    <li>

                        <a href="https://www.khanacademy.org/"
                           target="_blank"
                           rel="noopener noreferrer">

                            Khan Academy

                        </a>

                        - Access free educational lessons.

                    </li>

                </ul>

            </section>



            <!-- MEDIA -->

            <section id="media">

                <h2>A Little Learning Break</h2>

                <h3>Educational Video</h3>

                <video controls>

                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        type="video/mp4"
                    >

                    Your browser does not support video.

                </video>


                <h3>Learning Audio</h3>

                <audio controls>

                    <source
                        src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support audio.

                </audio>

            </section>


        </div>



        <!-- SIDEBAR -->

        <aside id="about">

            <h2>Little Study Tips ♡</h2>

            <ul>

                <li>Make a daily study timetable.</li>

                <li>Take short breaks while studying.</li>

                <li>Keep your notes organised.</li>

                <li>Revise your lessons regularly.</li>

                <li>Practise what you learn.</li>

            </ul>


            <h3>About StudyNest</h3>

            <p>

                StudyNest is a student learning platform
                designed to make education simple,
                useful and enjoyable.

            </p>

        </aside>


    </div>

</main>



<!-- FOOTER -->

<footer>

    <p>♡ StudyNest - Niharika Khadka ♡</p>

    <p>A little learning every day goes a long way!</p>

</footer>


</body>

</html>
