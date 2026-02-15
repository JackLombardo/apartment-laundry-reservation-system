<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireLogin(): void {
    if (empty($_SESSION["userId"])) {
        header("Location: login.php");
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();
    if (empty($_SESSION["role"]) || $_SESSION["role"] !== $role) {
        http_response_code(403);
        echo "403 Forbidden";
        exit;
    }
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}
