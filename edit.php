
<?php

require_once __DIR__ . '/connect.php';

$errors = [];

// Get course ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description,
            DurationWeeks, CategoryID
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

// Set existing values
$name = $course['CourseName'];
$description = $course['Description'];
$duration = $course['DurationWeeks'];
$category = $course['CategoryID'];

// Check form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $category = trim($_POST['category'] ?? '');

    // Validate course name
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Course name is required and must not exceed 100 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Course description is required.';
    }

    // Validate duration
    if (
        $duration === '' ||
        filter_var($duration, FILTER_VALIDATE_INT) === false ||
        (int)$duration < 1
    ) {
        $errors[] = 'Please enter a valid duration.';
    }

    // Validate category
    if (
        $category === '' ||
        filter_var($category, FILTER_VALIDATE_INT) === false ||
        (int)$category < 1
    ) {
        $errors[] = 'Please enter a valid Category ID.';
    }

    // Check category exists
    if (!$errors) {

        $check = $pdo->prepare(
            'SELECT CategoryID FROM Categories
             WHERE CategoryID = :category'
        );

        $check->execute([
            'category' => (int)$category
        ]);

        if (!$check->fetch()) {
            $errors[] = 'Selected category does not exist.';
        }
    }

    // Update course
    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Courses SET
                CourseName = :name,
                Description = :description,
                DurationWeeks = :duration,
                CategoryID = :category
             WHERE CourseID = :id'
        );

        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'duration' => (int)$duration,
            'category' => (int)$category,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Course</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav>

        <section class="logo">

            <h2>Herald College</h2>

        </section>

        <section class="navigation">

            <a href="index.php">Home</a>

            <a href="index.php#lesson">Lesson</a>

            <a href="add.php">Add Course</a>

        </section>

    </nav>


    <main>

        <h1>Edit Course</h1>


        <!-- Display errors -->

        <?php if ($errors): ?>

            <ul class="errors">

                <?php foreach ($errors as $error): ?>

                    <li><?= htmlspecialchars($error) ?></li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>


        <!-- Edit Course Form -->

        <form method="post">

            <label for="name">Course Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                required
            >


            <label for="description">Course Description</label>

            <textarea
                id="description"
                name="description"
                required
            ><?= htmlspecialchars($description) ?></textarea>


            <label for="duration">Duration (Weeks)</label>

            <input
                type="number"
                id="duration"
                name="duration"
                value="<?= htmlspecialchars((string)$duration) ?>"
                min="1"
                required
            >


            <label for="category">Category ID</label>

            <input
                type="number"
                id="category"
                name="category"
                value="<?= htmlspecialchars((string)$category) ?>"
                min="1"
                required
            >


            <button type="submit">Save Changes</button>

        </form>


        <br>

        <a href="index.php">Cancel</a>

    </main>

</body>

</html>
