<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT *
     FROM orders
     WHERE order_id = ?"
);

$stmt->execute([$id]);

$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    die('Order not found.');
}

$users = $pdo
    ->query(
        "SELECT user_id, name
         FROM users
         ORDER BY name ASC"
    )
    ->fetchAll();

$couriers = $pdo
    ->query(
        "SELECT courier_id, name
         FROM couriers
         ORDER BY name ASC"
    )
    ->fetchAll();

$errors = [];

$user_id = $order['user_id'];
$courier_id = $order['courier_id'];
$restaurant = $order['restaurant'];
$dish_name = $order['dish_name'];
$delivery_address = $order['delivery_address'];
$total_price = $order['total_price'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    checkCsrf();

    $user_id = (int)($_POST['user_id'] ?? 0);

    $courier_id =
        ($_POST['courier_id'] ?? '') === ''
            ? null
            : (int)$_POST['courier_id'];

    $restaurant = trim($_POST['restaurant'] ?? '');
    $dish_name = trim($_POST['dish_name'] ?? '');
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $total_price = trim($_POST['total_price'] ?? '');

    if ($user_id <= 0) {
        $errors[] = 'User is required.';
    }

    if ($restaurant === '') {
        $errors[] = 'Restaurant is required.';
    }

    if ($dish_name === '') {
        $errors[] = 'Dish name is required.';
    }

    if ($delivery_address === '') {
        $errors[] = 'Delivery address is required.';
    }

    if (
        $total_price === '' ||
        !is_numeric($total_price) ||
        (float)$total_price <= 0
    ) {
        $errors[] = 'Total price must be greater than 0.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            "SELECT user_id
             FROM users
             WHERE user_id = ?"
        );

        $stmt->execute([$user_id]);

        if (!$stmt->fetch()) {
            $errors[] = 'Selected user does not exist.';
        }
    }

    if (!$errors && $courier_id !== null) {

        $stmt = $pdo->prepare(
            "SELECT courier_id
             FROM couriers
             WHERE courier_id = ?"
        );

        $stmt->execute([$courier_id]);

        if (!$stmt->fetch()) {
            $errors[] = 'Selected courier does not exist.';
        }
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            "UPDATE orders
             SET
                user_id = ?,
                courier_id = ?,
                restaurant = ?,
                dish_name = ?,
                delivery_address = ?,
                total_price = ?
             WHERE order_id = ?"
        );

        $stmt->execute([
            $user_id,
            $courier_id,
            $restaurant,
            $dish_name,
            $delivery_address,
            $total_price,
            $id
        ]);

        setFlash('Order updated successfully.');

        redirect('/orders/');
    }
}

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Edit Order</h1>

<?php foreach ($errors as $error): ?>

<p>
    <?= e($error) ?>
</p>

<?php endforeach; ?>

<form method="post">

<input type="hidden"
       name="csrf_token"
       value="<?= e(csrfToken()) ?>">

<label>User:</label>
<br>

<select name="user_id" required>

    <?php foreach ($users as $user): ?>

        <option
            value="<?= e($user['user_id']) ?>"
            <?= (string)$user_id === (string)$user['user_id']
                ? 'selected'
                : '' ?>>

            <?= e($user['name']) ?>

        </option>

    <?php endforeach; ?>

</select>

<br><br>

<label>Courier:</label>
<br>

<select name="courier_id">

    <option value="">
        Not assigned
    </option>

    <?php foreach ($couriers as $courier): ?>

        <option
            value="<?= e($courier['courier_id']) ?>"
            <?= (string)$courier_id === (string)$courier['courier_id']
                ? 'selected'
                : '' ?>>

            <?= e($courier['name']) ?>

        </option>

    <?php endforeach; ?>

</select>

<br><br>

<label>Restaurant:</label>
<br>

<input type="text"
       name="restaurant"
       value="<?= e($restaurant) ?>"
       required>

<br><br>

<label>Dish:</label>
<br>

<input type="text"
       name="dish_name"
       value="<?= e($dish_name) ?>"
       required>

<br><br>

<label>Delivery Address:</label>
<br>

<input type="text"
       name="delivery_address"
       value="<?= e($delivery_address) ?>"
       required>

<br><br>

<label>Total Price:</label>
<br>

<input type="number"
       name="total_price"
       step="0.01"
       min="0.01"
       value="<?= e($total_price) ?>"
       required>

<br><br>

<button type="submit">
    Save Changes
</button>

</form>

<br>

<a href="index.php">
    Back to Orders
</a>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>