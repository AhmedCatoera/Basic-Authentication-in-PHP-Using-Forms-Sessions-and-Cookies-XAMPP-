<?php
session_start();

$name = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect and trim
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // validation
    if ($name === '') {
        $errors['name'] = 'Name is required.';
    }
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    }

    if (empty($errors)) {
        // save in session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // save name in cookie for one week
        setcookie('name', $name, time() + 7 * 24 * 60 * 60, '/');

        // redirect to dashboard
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Data Input</title>
    <style>
        .error { color: red; }
        label { display: block; margin-top: 8px; }
    </style>
</head>
<body>
    <h1>Enter your information</h1>
    <form action="form.php" method="post">
        <label>Name:
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <?php if (isset($errors['name'])): ?>
                <span class="error"><?php echo $errors['name']; ?></span>
            <?php endif; ?>
        </label>
        <label>Email:
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="error"><?php echo $errors['email']; ?></span>
            <?php endif; ?>
        </label>
        <button type="submit">Submit</button>
    </form>
</body>
</html>