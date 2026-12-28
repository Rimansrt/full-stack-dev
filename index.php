
<?php

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// Get courses from database
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description,
            DurationWeeks, CategoryID
     FROM Courses
     ORDER BY CourseID DESC'
);

$stmt->execute();

$courses = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MyWebPage</title>

    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <!-- Navigation -->

    <nav>

        <section class="logo">

            <img src="https://imgs.search.brave.com/rpCCbeIx1BrmsmQP5a-wZwuSYiBut7BvAUVCV4g6Pzo/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9oZXJh/bGRjb2xsZWdlLmVk/dS5ucC9pbWFnZXMv/aG9tZXBhZ2UvYWJv/dXQtaGVyYWxkLnN2/Zw"
                 alt="Herald College Logo">

        </section>
    <section class="navigation">

    <a href="index.php">Home</a>

    <a href="#lesson">Lesson</a>

    <a href="#about">About Us</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <span>
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
        </span>

        <a href="add.php">Add Course</a>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>

        <a href="register.php">Register</a>

    <?php endif; ?>

</section>

    </nav>


    <main>

        <!-- Welcome Section -->

        <header>

            <h1>Welcome to herald website</h1>

        </header>


        <figure>

            <img src="https://imgs.search.brave.com/FXaD8EQMpWX6hjH85hgkAn3We6_a2lBHUH_3dS4mstg/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9hZG1p/bi5jb2xsZWdlc2lu/bmVwYWwuY29tL21l/ZGlhL2NvbGxlZ2Vf/cGhvdG9zL2NlbGVi/cmF0aW9uLWJhY2tn/cm91bmQtbmV3LnBu/Zw"
                 alt="Image of Herald College">

        </figure>


        <!-- About Section -->

        <article id="about">

            <p>
                Welcome to Herald College Kathmandu, where innovation
                meets education. We are dedicated to providing quality
                education that empowers students with the knowledge,
                skills, and confidence needed to succeed in today's
                rapidly evolving world.

                With a modern learning environment, industry-focused
                programs, and experienced faculty, Herald College
                encourages creativity, critical thinking, and practical
                learning.

                Our goal is to nurture future leaders, innovators,
                and professionals who are ready to make a positive
                impact on society.
            </p>

        </article>


        <!-- Video and Audio Section -->

        <div class="video">

            <video controls width="800">

                <source src="picture/dog.mp4" type="video/mp4">

                Your browser does not support video.

            </video>

            <audio controls>

                <source src="picture/dog.mp3" type="audio/mpeg">

                Your browser does not support audio.

            </audio>

        </div>


        <!-- Courses Section -->

        <section class="lesson">

            <h2 id="lesson">Our Lessons</h2>

            <p>
                Welcome to Herald College!
                Explore our lessons and learning materials.
            </p>


            <h3>Available Courses</h3>


            <!-- Database Course Cards -->

            <div class="cards">

                <?php if (!$courses): ?>

                    <p>No records found.</p>

                <?php endif; ?>


                <?php foreach ($courses as $course): ?>

                    <article class="card">

                        <!-- Course Name -->

                        <h3>

                            <?= htmlspecialchars($course['CourseName']) ?>

                        </h3>


                        <!-- Course Description -->

                        <p>

                            <?= htmlspecialchars($course['Description'] ?? '') ?>

                        </p>


                        <!-- Course Duration -->

                        <span>

                            Duration:

                            <?= (int)$course['DurationWeeks'] ?> weeks

                        </span>


                        <!-- Category ID -->

                        <p>

                            Category ID:

                            <?= (int)$course['CategoryID'] ?>

                        </p>


                        <!-- Edit and Delete -->

<!-- Edit Course -->

                        <p>
                            <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">
                                Edit
                            </a>
                        </p>

                        <!-- Delete Course -->

                        <p>
                            <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">
                                Delete
                            </a>
                        </p>


                    </article>

                <?php endforeach; ?>


            </div>


            <!-- Available Course Information -->

            <div class="map">

                <h2>Course at a glance</h2>

                <ul>

                    <?php foreach ($courses as $course): ?>

                        <li>

                            <?= htmlspecialchars($course['CourseName']) ?>

                            (<?= (int)$course['DurationWeeks'] ?> weeks)

                        </li>

                    <?php endforeach; ?>

                </ul>


                <?php

                // Calculate total course duration

                $totalWeeks = 0;

                foreach ($courses as $course) {

                    $totalWeeks += (int)$course['DurationWeeks'];

                }

                ?>


                <p>

                    Total study time:

                    <?= $totalWeeks ?> weeks

                </p>

            </div>


            <!-- Course Categories -->

            <h3>Available Courses</h3>

            <ul>

                <li>Computing

                    <ol>

                        <li>Web Development

                            <ul>

                                <li>HTML5</li>

                                <li>CSS</li>

                                <li>JavaScript</li>

                            </ul>

                        </li>

                        <li>Programming</li>

                        <li>Database Management</li>

                    </ol>

                </li>


                <li>Business Management

                    <ol>

                        <li>Marketing</li>

                        <li>Accounting</li>

                        <li>Business Communication</li>

                    </ol>

                </li>


                <li>Cyber Security

                    <ol>

                        <li>Network Security</li>

                        <li>Ethical Hacking</li>

                        <li>Information Security</li>

                    </ol>

                </li>

            </ul>


            <!-- Weekly Lesson Schedule -->

            <h3>Weekly Lesson Schedule</h3>

            <ol>

                <li>Sunday - HTML Introduction</li>

                <li>Monday - HTML Lists and Tables</li>

                <li>Tuesday - HTML Images and Links</li>

                <li>Wednesday - HTML Audio and Video</li>

                <li>Thursday - HTML Forms</li>

            </ol>


            <!-- Learning Resources -->

            <h3>Learning Resources</h3>

            <ul>

                <li><a href="#">Lecture Notes</a></li>

                <li><a href="#">Practical Exercises</a></li>

                <li><a href="#">Assignments</a></li>

                <li><a href="#">Past Questions</a></li>

            </ul>


            <hr>


        </section>

    </main>

</body>

</html>
