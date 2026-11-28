<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/users/');
}

checkCsrf();

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid user ID.');
    redirect('/users/');
}

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "DELETE FROM users
         WHERE user_id = ?"
    );

    $stmt->execute([$id]);

    $pdo->commit();

    setFlash('User deleted successfully.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash('Error while deleting user.');

}

redirect('/users/');