<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/orders/');
}

checkCsrf();

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid order ID.');
    redirect('/orders/');
}

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "DELETE FROM orders
         WHERE order_id = ?"
    );

    $stmt->execute([$id]);

    $pdo->commit();

    setFlash('Order deleted successfully.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash('Error while deleting order.');

}

redirect('/orders/');