
<?php

require_once __DIR__ . '/connect.php';

// Get course ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course details
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

// Check if delete button is clicked
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Courses
             WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This course could not be deleted.';

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Delete Course</title>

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

        <h1>Delete Course</h1>


        <!-- Display error -->

        <?php if ($error): ?>

            <p class="error">

                <?= htmlspecialchars($error) ?>

            </p>

        <?php endif; ?>


        <!-- Confirmation message -->

        <p>

            Are you sure you want to delete

            <strong>
                <?= htmlspecialchars($course['CourseName']) ?>
            </strong>?

        </p>


        <!-- Delete confirmation form -->

        <form method="post">

            <button type="submit">

                Yes, Delete

            </button>

            <a href="index.php">

                Cancel

            </a>

        </form>


    </main>

</body>

</html>
