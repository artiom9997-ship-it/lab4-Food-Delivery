<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/header.php';

$users = $pdo
    ->query("SELECT * FROM users ORDER BY user_id ASC")
    ->fetchAll();

?>

<h1>Users</h1>

<a class="add-button" href="create.php">
    Add User
</a>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Actions</th>
</tr>

<?php foreach ($users as $user): ?>

<tr>

<td>
    <?= e($user['user_id']) ?>
</td>

<td>
    <?= e($user['name']) ?>
</td>

<td>
    <?= e($user['phone']) ?>
</td>

<td>
    <?= e($user['email']) ?>
</td>

<td>

<a class="edit"
   href="edit.php?id=<?= $user['user_id'] ?>">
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
       value="<?= $user['user_id'] ?>">

<button class="delete-button"
        type="submit"
        onclick="return confirm('Delete this user?')">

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