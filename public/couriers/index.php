<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/header.php';

$couriers = $pdo
    ->query("SELECT * FROM couriers ORDER BY courier_id ASC")
    ->fetchAll();

?>

<h1>Couriers</h1>

<a class="add-button" href="create.php">
    Add Courier
</a>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach ($couriers as $courier): ?>

<tr>

<td>
    <?= e($courier['courier_id']) ?>
</td>

<td>
    <?= e($courier['name']) ?>
</td>

<td>
    <?= e($courier['phone']) ?>
</td>

<td>
    <?= e($courier['status']) ?>
</td>

<td>

<a class="edit"
   href="edit.php?id=<?= $courier['courier_id'] ?>">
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
       value="<?= $courier['courier_id'] ?>">

<button class="delete-button"
        type="submit"
        onclick="return confirm('Delete this courier?')">

    Delete

</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</table>

<?php

require_once __DIR__ . '/../../src/footer.php';

?>