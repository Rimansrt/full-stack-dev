
<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check empty fields
    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check whether username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav>

        <section class="logo">
            <h2>Herald College</h2>
        </section>

        <section class="navigation">

            <a href="index.php">Home</a>
            <a href="login.php">Login</a>

        </section>

    </nav>

    <main>

        <h1>Create Account</h1>

        <?php if ($error): ?>

            <p><?= htmlspecialchars($error) ?></p>

        <?php endif; ?>

        <form method="post">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit">Register</button>

        </form>

        <p>Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </main>

</body>

</html>
