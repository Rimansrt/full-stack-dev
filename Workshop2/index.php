   <?php 

require_once 'functions.php';
require_once 'functions.php';

    $Courses = [[
        "title" => "Web Development",
        "discription" => "Learn HTML, CSS and JavaScript.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
        "catagories" => ["level" => "beginner","length" => "6 weeks"]
        
    ],
    [
        "title" => "Programming",
        "discription" => "Learn Python and Java programming.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
        "catagories" => ["level" => "Advance", "length" => "12 weeks"]
       
    ],
    [
        "title" => "Artificial Intelligence",
        "discription" => "Learn about AI and machine learning.",
        "link" => "https://www.youtube.com/watch?v=j_Jod7Xs-YU",
        "catagories" => ["level" => "Intermediate", "length" => "8 weeks"]
       
    ]

];

$beginnerCourses = getCoursesByLevel($Courses, "beginner");
$courseSummaries = getCourseSummaries($Courses);
$totalWeeks = getTotalWeeks($Courses);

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
	<nav>
		<section class="logo">
			<img src="https://imgs.search.brave.com/rpCCbeIx1BrmsmQP5a-wZwuSYiBut7BvAUVCV4g6Pzo/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9oZXJh/bGRjb2xsZWdlLmVk/dS5ucC9pbWFnZXMv/aG9tZXBhZ2UvYWJv/dXQtaGVyYWxkLnN2/Zw">
		</section>
		<section class="navigation">
		<a href="#">Home</a>
		<a href="#lesson">Lesson</a>
		<a href="#">Aboutus</a>
		<a href="#">Login</a>
		</section>
	</nav>

	<main>
		<header>
			<h1>Welcome to herald website</h1>
		</header>
		<figure>
			<img src="https://imgs.search.brave.com/FXaD8EQMpWX6hjH85hgkAn3We6_a2lBHUH_3dS4mstg/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9hZG1p/bi5jb2xsZWdlc2lu/bmVwYWwuY29tL21l/ZGlhL2NvbGxlZ2Vf/cGhvdG9zL2NlbGVi/cmF0aW9uLWJhY2tn/cm91bmQtbmV3LnBu/Zw" alt="image of herald colleges">
		</figure>

		<article>
			<p>Welcome to Herald College Kathmandu, where innovation meets education. We are dedicated to providing quality education that   e
            mpowers students with the knowledge, skills, and confidence needed to succeed in today's rapidly evolving world. With a modern learning environment, industry-focused programs, and experienced faculty, Herald College encourages creativity, critical thinking, and practical learning. Our goal is to nurture future leaders, innovators, and professionals who are ready to make a positive impact on society. </p>
		</article>
		<div class="video">
		<video controls width="800">
		  <source src="C:\Web application\4SEWD-CourseWork\picture\dog.mp4" type="video/mp4">
		</video>
		<audio controls>
		    <source src="C:\Web application\4SEWD-CourseWork\picture\dog.mp4" type="audio/mpeg">
		</audio>
		</div>
		<section class="lesson">

    <div class="cards">
<?php foreach ($beginnerCourses as $course): ?>
    <article>
        <h3><?= $course["title"] ?></h3>
        <p><?= $course["discription"] ?></p>
        <span>Level: <?= $course["catagories"]["level"] ?></span>
        <a href="<?= $course["link"] ?>" target="_blank">Learn more</a> 
    </article>
<?php endforeach; ?>


<div class="map">
<h2>Course at a glance</h2>
<ul>
    <?php foreach ($courseSummaries as $summary): ?>
        <li><?= $summary ?></li>
    <?php endforeach; ?>
</ul>
<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
</div>

<!--                 <article>
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS and JavaScript.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article>

                <article>
                    <h3>Programming</h3>
                    <p>Learn Python and Java programming.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article>

                <article>
                    <h3>Artificial Intelligence</h3>
                    <p>Learn about AI and machine learning.</p>
                    <a href="https://www.youtube.com/watch?v=j_Jod7Xs-YU" target=" ">Learn More</a>
                </article> -->

</div>
    <h2 id="lesson">Our Lessons</h2>

    <p>Welcome to Herald College! Explore our lessons and learning materials.</p>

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

    <h3>Weekly Lesson Schedule</h3>

    <ol>
        <li>Sunday - HTML Introduction</li>
        <li>Monday - HTML Lists and Tables</li>
        <li>Tuesday - HTML Images and Links</li>
        <li>Wednesday - HTML Audio and Video</li>
        <li>Thursday - HTML Forms</li>
    </ol>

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