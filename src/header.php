<?php

require_once __DIR__ . '/helpers.php';

header('Content-Type: text/html; charset=UTF-8');

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Food Delivery</title>

    <style>


        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            background: #f5f5f5;
            color: #222;
        }

        main {
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        a {
            color: #333;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button {
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .add-button {
            display: inline-block;
            margin-top: 10px;
            padding: 9px 14px;
            background: #333;
            color: white;
            border-radius: 5px;
        }

        .add-button:hover {
            text-decoration: none;
            background: #555;
        }

        .edit {
            margin-right: 10px;
        }

        .delete-button {
            border: none;
            background: none;
            color: #b00000;
            padding: 0;
            font-size: inherit;
        }

        .delete-button:hover {
            text-decoration: underline;
        }

        input {
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            width: 300px;
            max-width: 100%;
        }

        form button {
            padding: 8px 14px;
        }

    </style>

</head>

<body>

<nav>

    <a href="/">Home</a>
    |
    <a href="/users/">Users</a>
    |
    <a href="/couriers/">Couriers</a>
    |
    <a href="/orders/">Orders</a>

</nav>

<br>

<main>

<?php

$flash = getFlash();

if ($flash !== null):

?>

<p>
    <?= h($flash) ?>
</p>

<?php endif; ?>