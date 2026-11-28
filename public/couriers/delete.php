<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/couriers/');
}

checkCsrf();

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    setFlash('Invalid courier ID.');
    redirect('/couriers/');
}

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "DELETE FROM couriers
         WHERE courier_id = ?"
    );

    $stmt->execute([$id]);

    $pdo->commit();

    setFlash('Courier deleted successfully.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    setFlash('Error while deleting courier.');

}

redirect('/couriers/');