<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Courses c
             JOIN CourseLevels l ON c.LevelID = l.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseName, c.Description,
               c.TotalYears, c.DurationWeeks, c.CourseImage,
               l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll();

$levelStmt = $pdo->prepare(
    'SELECT LevelID, LevelName FROM CourseLevels ORDER BY LevelName'
);
$levelStmt->execute();
$levels = $levelStmt->fetchAll();

$courses = [];

foreach ($rows as $row) {
    $image = $row['CourseImage'] ?? '';

    if ($image !== '' &&
        !str_starts_with($image, 'https://') &&
        !str_starts_with($image, 'http://')) {
        $image = 'uploads/' . rawurlencode($image);
    }

    $courses[] = [
        'id' => $row['CourseID'],
        'title' => $row['CourseName'],
        'description' => $row['Description'] ?? '',
        'image' => $image,
        'alt' => $row['CourseName'],
        'category' => [
            'Level' => $row['LevelName'],
            'totalYear' => $row['TotalYears'],
            'Length' => $row['DurationWeeks']
        ]
    ];
}

$beginnerCourses = getCoursesByLevel($courses, 'Beginner');
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Raja's College - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <nav>
        <a href="index.php#Home" class="logo">Raja's College</a>

        <ul>
            <li><a href="index.php#Home">Home</a></li>
            <li><a href="index.php#About">About Us</a></li>
            <li><a href="index.php#Courses">Courses</a></li>
            <li><a href="index.php#Career">Career</a></li>
            <li><a href="index.php#Contact">Contact</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main id="Home">

    <section class="home">
        <h1>Welcome to Raja's College</h1>
        <p>Quality Education for a Better Future.</p>
        <a href="#Courses" class="btn">Explore Courses</a>
    </section>

    <div class="content-layout">

        <div class="main-content">

            <section id="About">
                <h2>About Our College</h2>

                <p>
                    Raja's College is a modern educational institution
                    dedicated to providing quality education and
                    developing the skills of students. Our goal is
                    to create a friendly learning environment where
                    students can achieve academic success.
                </p>

                <figure>
                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4i6C17J0CCxUEmgXccdFUGOT49fwc_CsVyc9T9rAf-Q&s=10"
                        alt="College building"
                    >

                    <figcaption>
                        Raja's College - A place for learning and growth.
                    </figcaption>
                </figure>
            </section>

            <section id="Courses">
                <h2>Our Popular Courses</h2>

                <a href="add.php" class="btn">Add Course</a>

                <form class="course-search" method="get" action="index.php#Courses">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses"
                        aria-label="Search courses"
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <select name="filter" aria-label="Filter by level">
                        <option value="">All Levels</option>

                        <?php foreach ($levels as $level): ?>
                            <option
                                value="<?= (int) $level['LevelID'] ?>"
                                <?= $filter === (string) $level['LevelID'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($level['LevelName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php#Courses" class="btn">Reset</a>

                </form>

                <div class="course-grid">

                    <?php if (!$courses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <?php if ($course['image'] !== ''): ?>
                                <img
                                    src="<?= htmlspecialchars($course['image']) ?>"
                                    alt="<?= htmlspecialchars($course['alt']) ?>"
                                >
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($course['title']) ?></h3>

                            <p><?= htmlspecialchars($course['description']) ?></p>

                            <span>
                                <?= htmlspecialchars($course['category']['Level']) ?>
                            </span>

                            <p>
                                Total Years
                                <?= (int) $course['category']['totalYear'] ?>
                            </p>

                            <p>
                                Duration
                                <?= (int) $course['category']['Length'] ?> Weeks
                            </p>

                            <a class="btn"
                               href="edit.php?id=<?= (int) $course['id'] ?>">
                                Edit
                            </a>

                            <a class="btn"
                               href="delete.php?id=<?= (int) $course['id'] ?>">
                                Delete
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

                <div class="pagination">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams)
                             . '#Courses';
                        ?>

                        <a
                            class="btn <?= $i === $page ? 'active' : '' ?>"
                            href="<?= htmlspecialchars($url) ?>"
                        >
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                </div>
            </section>

            <section class="beginner-courses">
                <h2>Beginner Courses</h2>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <?php if ($course['image'] !== ''): ?>
                                <img
                                    src="<?= htmlspecialchars($course['image']) ?>"
                                    alt="<?= htmlspecialchars($course['alt']) ?>"
                                >
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <p><?= htmlspecialchars($course['description']) ?></p>

                            <span>
                                <?= htmlspecialchars($course['category']['Level']) ?>
                            </span>

                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section class="course-summaries">
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="total-weeks">
                <h2>Total Study Time</h2>
                <p>Total study time: <?= (int) $totalWeeks ?> weeks</p>
            </section>

            <section id="Resources">
                <h2>Learning Resources</h2>

                <p>
                    Students can access different study materials
                    and online learning resources.
                </p>

                <article>
                    <h3>HTML Study Materials</h3>
                    <p>Learn the basics of HTML and webpage structure.</p>
                    <a href="https://developer.mozilla.org/en-US/docs/Web/HTML">
                        Read HTML Tutorials
                    </a>
                </article>

                <article>
                    <h3>CSS Study Materials</h3>
                    <p>Learn how to design and style websites.</p>
                    <a href="https://developer.mozilla.org/en-US/docs/Web/CSS">
                        Read CSS Tutorials
                    </a>
                </article>

                <article>
                    <h3>Programming Resources</h3>
                    <p>Explore programming concepts and Python tutorials.</p>
                    <a href="https://www.python.org/about/gettingstarted/">
                        Learn Python
                    </a>
                </article>
            </section>

            <section>
                <h2>Educational Video Lessons</h2>

                <p>
                    Watch educational videos to improve your
                    knowledge and practical skills.
                </p>

                <div class="video-container">
                    <video controls>
                        <source
                            src="https://gpm.nasa.gov/education/sites/default/files/videos/A_Tour_of_the_Water_Cycle.mp4"
                            type="video/mp4"
                        >
                        Your browser does not support video.
                    </video>
                </div>
            </section>

            <section>
                <h2>Audio Learning</h2>

                <p>Listen to educational audio lessons.</p>

                <audio controls>
                    <source
                        src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                        type="audio/mpeg"
                    >
                    Your browser does not support audio.
                </audio>
            </section>

            <section id="Career">
                <h2>Career Opportunities</h2>

                <p>
                    We encourage students to develop practical
                    skills and prepare for their professional future.
                </p>

                <ul>
                    <li>Web Developer</li>
                    <li>Software Engineer</li>
                    <li>IT Officer</li>
                    <li>Business Manager</li>
                    <li>Accountant</li>
                </ul>
            </section>

        </div>

        <aside class="sidebar">

            <section>
                <h2>Quick Links</h2>

                <ul>
                    <li><a href="#Home">Home</a></li>
                    <li><a href="#About">About College</a></li>
                    <li><a href="#Courses">Our Courses</a></li>
                    <li><a href="#Resources">Study Materials</a></li>
                    <li><a href="#Career">Career</a></li>
                </ul>
            </section>

            <section>
                <h2>Notice Board</h2>

                <article>
                    <h3>Admission Open</h3>
                    <p>Admission is now open for the new academic session.</p>
                </article>

                <article>
                    <h3>Upcoming Examination</h3>
                    <p>Students are requested to prepare for their examinations.</p>
                </article>

                <article>
                    <h3>College Events</h3>
                    <p>Annual sports week will be organized next month.</p>
                </article>
            </section>

            <section>
                <h2>Study Tips</h2>

                <ul>
                    <li>Make a daily study routine.</li>
                    <li>Take regular breaks.</li>
                    <li>Practice regularly.</li>
                    <li>Read books and notes.</li>
                    <li>Manage your time properly.</li>
                </ul>
            </section>

        </aside>

    </div>

</main>

<footer id="Contact">

    <div class="footer-content">

        <div>
            <h2>Raja's College</h2>
            <p>Learning Today, Leading Tomorrow.</p>
        </div>

        <div>
            <h3>Quick Links</h3>

            <ul>
                <li><a href="#Home">Home</a></li>
                <li><a href="#About">About Us</a></li>
                <li><a href="#Courses">Courses</a></li>
            </ul>
        </div>

        <div>
            <h3>Contact Information</h3>
            <p>Email: info@rajascollege.com</p>
            <p>Phone: 9800000000</p>
            <p>Address: Biratnagar, Nepal</p>
        </div>

    </div>

    <p class="copyright">
        &copy; 2026 Raja's College. All Rights Reserved.
    </p>

</footer>

</body>
</html>
