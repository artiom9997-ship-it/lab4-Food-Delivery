<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$search = trim($_GET['search'] ?? '');

$page = max(1, (int)($_GET['page'] ?? 1));

$limit = 5;

$offset = ($page - 1) * $limit;

if ($search !== '') {

    $countStmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM orders o
         JOIN users u ON o.user_id = u.user_id
         LEFT JOIN couriers c ON o.courier_id = c.courier_id
         WHERE o.restaurant LIKE :search
            OR o.dish_name LIKE :search
            OR o.delivery_address LIKE :search
            OR u.name LIKE :search
            OR c.name LIKE :search"
    );

    $countStmt->execute([
        ':search' => "%$search%"
    ]);

    $total = (int)$countStmt->fetchColumn();

    $stmt = $pdo->prepare(
        "SELECT
            o.order_id,
            u.name AS user_name,
            c.name AS courier_name,
            o.restaurant,
            o.dish_name,
            o.delivery_address,
            o.total_price
         FROM orders o
         JOIN users u
            ON o.user_id = u.user_id
         LEFT JOIN couriers c
            ON o.courier_id = c.courier_id
         WHERE o.restaurant LIKE :search
            OR o.dish_name LIKE :search
            OR o.delivery_address LIKE :search
            OR u.name LIKE :search
            OR c.name LIKE :search
         ORDER BY o.order_id ASC
         LIMIT :limit OFFSET :offset"
    );

    $stmt->bindValue(
        ':search',
        "%$search%",
        PDO::PARAM_STR
    );

} else {

    $total = (int)$pdo
        ->query("SELECT COUNT(*) FROM orders")
        ->fetchColumn();

    $stmt = $pdo->prepare(
        "SELECT
            o.order_id,
            u.name AS user_name,
            c.name AS courier_name,
            o.restaurant,
            o.dish_name,
            o.delivery_address,
            o.total_price
         FROM orders o
         JOIN users u
            ON o.user_id = u.user_id
         LEFT JOIN couriers c
            ON o.courier_id = c.courier_id
         ORDER BY o.order_id ASC
         LIMIT :limit OFFSET :offset"
    );
}

$stmt->bindValue(
    ':limit',
    $limit,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$orders = $stmt->fetchAll();

$totalPages = max(
    1,
    (int)ceil($total / $limit)
);

require_once __DIR__ . '/../../src/header.php';

?>

<h1>Orders</h1>

<form method="get">

    <input
        type="text"
        name="search"
        placeholder="Search orders..."
        value="<?= e($search) ?>"
    >

    <button type="submit">
        Search
    </button>

</form>

<br>

<a class="add-button" href="create.php">
    Add Order
</a>

<table>

<tr>

    <th>ID</th>
    <th>User</th>
    <th>Courier</th>
    <th>Restaurant</th>
    <th>Dish</th>
    <th>Delivery Address</th>
    <th>Total Price</th>
    <th>Actions</th>

</tr>

<?php foreach ($orders as $order): ?>

<tr>

<td>
    <?= e($order['order_id']) ?>
</td>

<td>
    <?= e($order['user_name']) ?>
</td>

<td>
    <?= e($order['courier_name'] ?? 'Not assigned') ?>
</td>

<td>
    <?= e($order['restaurant']) ?>
</td>

<td>
    <?= e($order['dish_name']) ?>
</td>

<td>
    <?= e($order['delivery_address']) ?>
</td>

<td>
    <?= e($order['total_price']) ?>
</td>

<td>

<a class="edit"
   href="edit.php?id=<?= $order['order_id'] ?>">
    Edit
</a>

<form action="delete.php"
      method="post"
      style="display:inline;">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrfToken()) ?>">

    <input type="hidden"
           name="id"
           value="<?= e($order['order_id']) ?>">

    <button class="delete-button"
            type="submit"
            onclick="return confirm('Delete this order?')">

        Delete

    </button>

</form>

</td>

</tr>

<?php endforeach; ?>

</table>

<?php if ($totalPages > 1): ?>

<p>

    <?php if ($page > 1): ?>

        <a href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">
            Previous
        </a>

    <?php endif; ?>

    &nbsp;

    Page <?= $page ?> of <?= $totalPages ?>

    &nbsp;

    <?php if ($page < $totalPages): ?>

        <a href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">
            Next
        </a>

    <?php endif; ?>

</p>

<?php endif; ?>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>