<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if ($phone === '') {
        $errors[] = 'Phone is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            "INSERT INTO users (name, phone, email)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $phone,
            $email
        ]);

        setFlash('User added successfully.');

        redirect('/users/');
    }
}

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Add User</h1>

<?php foreach ($errors as $error): ?>

<p>
    <?= e($error) ?>
</p>

<?php endforeach; ?>

<form method="post">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrfToken()) ?>">

    <label>Name:</label>

    <br>

    <input type="text"
           name="name"
           required>

    <br><br>

    <label>Phone:</label>

    <br>

    <input type="text"
           name="phone"
           required>

    <br><br>

    <label>Email:</label>

    <br>

    <input type="email"
           name="email"
           required>

    <br><br>

    <button type="submit">
        Save
    </button>

</form>

<br>

<a href="index.php">Back to Users</a>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>