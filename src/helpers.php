<?php

session_start();

function e($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function h($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION['csrf_token'];
}

function checkCsrf(): void
{
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'] ?? '',
            $_POST['csrf_token']
        )
    ) {

        http_response_code(419);

        die('CSRF token error.');

    }
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function getFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $message;
}