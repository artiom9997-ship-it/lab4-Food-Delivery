<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$errors = [];

$name = '';
$phone = '';
$status = 'available';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $status = trim($_POST['status'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if ($phone === '') {
        $errors[] = 'Phone is required.';
    }

    if ($status === '') {
        $errors[] = 'Status is required.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            "INSERT INTO couriers (name, phone, status)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $phone,
            $status
        ]);

        setFlash('Courier added successfully.');

        redirect('/couriers/');
    }
}

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Add Courier</h1>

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
           value="<?= e($name) ?>"
           required>

    <br><br>

    <label>Phone:</label>
    <br>

    <input type="text"
           name="phone"
           value="<?= e($phone) ?>"
           required>

    <br><br>

    <label>Status:</label>
    <br>

    <select name="status">

        <option value="available"
            <?= $status === 'available' ? 'selected' : '' ?>>
            available
        </option>

        <option value="busy"
            <?= $status === 'busy' ? 'selected' : '' ?>>
            busy
        </option>

    </select>

    <br><br>

    <button type="submit">
        Save
    </button>

</form>

<br>

<a href="index.php">
    Back to Couriers
</a>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>