<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE user_id = ?"
);

$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    die('User not found.');
}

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
            "UPDATE users
             SET name = ?, phone = ?, email = ?
             WHERE user_id = ?"
        );

        $stmt->execute([
            $name,
            $phone,
            $email,
            $id
        ]);

        setFlash('User updated successfully.');

        redirect('/users/');
    }
}

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Edit User</h1>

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
           value="<?= e($user['name']) ?>"
           required>

    <br><br>

    <label>Phone:</label>

    <br>

    <input type="text"
           name="phone"
           value="<?= e($user['phone']) ?>"
           required>

    <br><br>

    <label>Email:</label>

    <br>

    <input type="email"
           name="email"
           value="<?= e($user['email']) ?>"
           required>

    <br><br>

    <button type="submit">
        Save Changes
    </button>

</form>

<br>

<a href="index.php">Back to Users</a>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>