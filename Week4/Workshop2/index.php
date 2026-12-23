
<?php
require __DIR__ . '/connect.php';

$featuredCourses = [
    [
        'title' => 'Web Development',
        'description' => 'Learn the basics of creating websites and web pages.',
        'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800',
        'alt' => 'Computer and programming',
        'level' => 'Beginner',
        'length' => '6 weeks',
        'link' => '#web-details',
        'topics' => ['HTML: Used to create the structure of websites.', 'CSS: Used to style and design web pages.', 'JavaScript: Used to add interactive features.'],
        'reason' => 'Learning web development helps students understand how websites are designed and created. It also develops creativity and problem-solving skills.',
        'resource' => 'https://developer.mozilla.org/en-US/docs/Learn_web_development',
        'resourceName' => 'Explore Web Development'
    ],
    [
        'title' => 'Computer Networks',
        'description' => 'Understand how computers connect and communicate with each other.',
        'image' => 'https://iicteducation.com/wp-content/uploads/2023/09/computer.jpg',
        'alt' => 'Computer network technology',
        'level' => 'Intermediate',
        'length' => '8 weeks',
        'link' => '#network-details',
        'topics' => ['LAN: Local Area Network.', 'WAN: Wide Area Network.', 'Routers: Connect different networks.', 'Switches: Connect devices within a network.', 'Wi-Fi: Allows wireless network connections.'],
        'reason' => 'Learning about networks helps students understand how the internet works and how different devices communicate with each other.',
        'resource' => 'https://www.cisco.com/site/us/en/learn/topics/networking/what-is-computer-networking.html',
        'resourceName' => 'Explore Computer Networks'
    ],
    [
        'title' => 'Study Skills',
        'description' => 'Develop better learning habits and improve your study routine.',
        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800',
        'alt' => 'Study planning notebook',
        'level' => 'Beginner',
        'length' => '5 weeks',
        'link' => '#study-details',
        'topics' => ['Time Management: Organising study time.', 'Note-taking: Recording important information.', 'Goal Setting: Creating learning targets.', 'Active Learning: Taking part in the learning process.', 'Revision: Reviewing lessons regularly.'],
        'reason' => 'Good study skills help students stay organised, focused and confident. They also make learning easier and more effective.',
        'resource' => 'https://www.khanacademy.org/',
        'resourceName' => 'Explore Study Resources'
    ]
];

$beginnerCourses = [];
$courseSummaries = [];
$totalWeeks = 0;

foreach ($featuredCourses as $course) {
    if ($course['level'] === 'Beginner') {
        $beginnerCourses[] = $course;
    }

    $courseSummaries[] = $course['title'] . ' - ' . $course['length'];
    $totalWeeks += (int) filter_var($course['length'], FILTER_SANITIZE_NUMBER_INT);
}

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$courseStmt = $pdo->prepare('SELECT CourseId, CourseName FROM Course ORDER BY CourseName');
$courseStmt->execute();
$dbCourses = $courseStmt->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(r.Title LIKE :title_search OR r.Description LIKE :description_search)';
    $params['title_search'] = '%' . $search . '%';
    $params['description_search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'r.CourseId = :course_filter';
    $params['course_filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM Resources r' . $whereSql);
$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceId, r.Title, r.Description, r.Image, r.CourseId, c.CourseName
        FROM Resources r
        LEFT JOIN Course c ON r.CourseId = c.CourseId' . $whereSql . '
        ORDER BY r.ResourceId DESC LIMIT :limit OFFSET :offset';

$resourceStmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $resourceStmt->bindValue(':' . $key, $value);
}

$resourceStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$resourceStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$resourceStmt->execute();

$resources = $resourceStmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyNest - Niharika Khadka</title>

    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="workshop4-additions.css">
</head>

<body>

<header>
    <h1>Niharika Khadka Website</h1>
    <p>A little space to learn, grow and explore ♡</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#beginner-courses">Beginner Courses</a>
    <a href="#resources">Resources</a>
    <a href="#about">About</a>
</nav>

<main>

    <!-- LEARNING RESOURCE LIBRARY AT THE TOP -->

    <section id="database-resources">

        <h2>Learning Resource Library</h2>

        <div class="workshop4-toolbar">

            <form method="get" action="index.php" class="workshop4-search">

                <input
                    type="search"
                    name="q"
                    placeholder="Search resources..."
                    value="<?= e($search) ?>"
                >

                <select name="filter">
                    <option value="">All Courses</option>

                    <?php foreach ($dbCourses as $course): ?>
                        <option
                            value="<?= e($course['CourseId']) ?>"
                            <?= (string)$filter === (string)$course['CourseId'] ? 'selected' : '' ?>
                        >
                            <?= e($course['CourseName']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php#database-resources">Reset</a>

            </form>

            <a class="workshop4-add" href="add.php">+ Add New Resource</a>

        </div>

        <p>
            Showing <?= count($resources) ?> of <?= $totalRecords ?> resources.
        </p>

        <?php if (!$resources): ?>
            <p>No resources found.</p>
        <?php endif; ?>

        <?php foreach ($resources as $resource): ?>

            <article class="workshop4-resource">

                <h3><?= e($resource['Title']) ?></h3>

                <?php
                $imageName = $resource['Image'] ?? '';
                $imageSrc = '';

                if ($imageName !== '') {
                    $candidate = 'uploads/' . basename($imageName);

                    if (is_file(__DIR__ . '/' . $candidate)) {
                        $imageSrc = $candidate;
                    }
                }
                ?>

                <?php if ($imageSrc): ?>
                    <img
                        class="workshop4-resource-image"
                        src="<?= e($imageSrc) ?>"
                        alt="<?= e($resource['Title']) ?>"
                    >
                <?php endif; ?>

                <p><?= e($resource['Description']) ?></p>

                <p>
                    Course: <?= e($resource['CourseName'] ?? 'N/A') ?>
                </p>

                <div class="workshop4-actions">

                    <a href="edit.php?id=<?= (int)$resource['ResourceId'] ?>">
                        Edit Resource
                    </a>

                    <form
                        method="post"
                        action="delete.php"
                        onsubmit="return confirm('Are you sure you want to delete this resource?');"
                    >
                        <input
                            type="hidden"
                            name="resource_id"
                            value="<?= (int)$resource['ResourceId'] ?>"
                        >

                        <button type="submit">Delete Resource</button>
                    </form>

                </div>

            </article>

        <?php endforeach; ?>

        <?php if ($totalPages > 1): ?>

            <div class="workshop4-pagination">

                <?php for ($i = 1; $i <= $totalPages; $i++):
                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                ?>

                    <a href="index.php?<?= e(http_build_query($linkParams)) ?>#database-resources">
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

            </div>

        <?php endif; ?>

    </section>


    <!-- WELCOME SECTION -->

    <section id="home">

        <h2>Welcome to StudyNest!</h2>

        <p class="introduction">
            Hello! I'm Niharika Khadka, and welcome to my learning platform.
            This website is created to make learning easier, more interesting
            and accessible for students. Here, you can explore different
            learning areas, discover useful educational resources, and
            improve your knowledge and skills. I hope you enjoy exploring
            my website!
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

            <!-- FEATURED COURSES -->

            <section id="courses">

                <h2>Explore Our Courses</h2>

                <p>
                    Discover interesting topics and find something new to learn.
                    Choose a course to explore more!
                </p>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course">

                            <img
                                src="<?= e($course['image']) ?>"
                                alt="<?= e($course['alt']) ?>"
                            >

                            <h3><?= e($course['title']) ?></h3>

                            <p><?= e($course['description']) ?></p>

                            <a href="<?= e($course['link']) ?>" class="read-more">
                                Learn More
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- COURSE POPUPS -->

            <?php foreach ($featuredCourses as $course): ?>

                <div
                    id="<?= e(ltrim($course['link'], '#')) ?>"
                    class="course-popup"
                >

                    <div class="popup-content">

                        <a href="#courses" class="close-popup">× Close</a>

                        <h2><?= e($course['title']) ?></h2>

                        <p><?= e($course['description']) ?></p>

                        <p>
                            <strong>Level:</strong>
                            <?= e($course['level']) ?>
                        </p>

                        <p>
                            <strong>Duration:</strong>
                            <?= e($course['length']) ?>
                        </p>

                        <h3>Topics Covered</h3>

                        <ul>
                            <?php foreach ($course['topics'] as $topic): ?>
                                <li><?= e($topic) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <h3>Why Learn This Course?</h3>

                        <p><?= e($course['reason']) ?></p>

                        <a
                            href="<?= e($course['resource']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <?= e($course['resourceName']) ?>
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>


            <!-- BEGINNER COURSES -->

            <section id="beginner-courses">

                <h2>Perfect for Beginners</h2>

                <p>
                    Just getting started? These beginner-friendly courses
                    are a great place to begin your journey.
                </p>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course">

                            <img
                                src="<?= e($course['image']) ?>"
                                alt="<?= e($course['alt']) ?>"
                            >

                            <h3><?= e($course['title']) ?></h3>

                            <p><?= e($course['description']) ?></p>

                            <p>Level: Beginner</p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- COURSE SUMMARY -->

            <section>

                <h2>Course at a Glance</h2>

                <p>Here is a quick look at all our courses.</p>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= e($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

            </section>


            <!-- LEARNING JOURNEY -->

            <section>

                <h2>Your Learning Journey</h2>

                <p>
                    Total study time for all courses:
                    <strong><?= $totalWeeks ?> weeks</strong>
                </p>

            </section>


            <!-- USEFUL RESOURCES -->

            <section id="resources">

                <h2>Useful Learning Resources</h2>

                <p>
                    Explore these websites to discover more learning
                    materials and tutorials.
                </p>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">
                            W3Schools
                        </a>
                        - Learn HTML, CSS and programming.
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                            MDN Web Docs
                        </a>
                        - Explore web development tutorials.
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">
                            Khan Academy
                        </a>
                        - Access free educational lessons.
                    </li>
                </ul>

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
                StudyNest is a student learning platform designed to make
                education simple, useful and enjoyable.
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
