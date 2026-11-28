<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM couriers WHERE courier_id = ?"
);

$stmt->execute([$id]);

$courier = $stmt->fetch();

if (!$courier) {
    http_response_code(404);
    die('Courier not found.');
}

$errors = [];

$name = $courier['name'];
$phone = $courier['phone'];
$status = $courier['status'];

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
            "UPDATE couriers
             SET name = ?, phone = ?, status = ?
             WHERE courier_id = ?"
        );

        $stmt->execute([
            $name,
            $phone,
            $status,
            $id
        ]);

        setFlash('Courier updated successfully.');

        redirect('/couriers/');
    }
}

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Edit Courier</h1>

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
        Save Changes
    </button>

</form>

<br>

<a href="index.php">
    Back to Couriers
</a>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>