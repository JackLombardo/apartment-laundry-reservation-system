<?php
require_once __DIR__ . "/config/db.php";

$pdo = db();

function upsertUser(PDO $pdo, string $name, string $apt, string $email, string $phone, string $password, string $role): void {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $existing = $stmt->fetch();

    if ($existing) {
        $upd = $pdo->prepare("UPDATE users SET name=?, aptNumber=?, phone=?, passwordHash=?, role=? WHERE id=?");
        $upd->execute([$name, $apt, $phone, $hash, $role, $existing["id"]]);
        echo "Updated user: $email\n";
        return;
    }

    $ins = $pdo->prepare("INSERT INTO users (name, aptNumber, email, phone, passwordHash, role) VALUES (?,?,?,?,?,?)");
    $ins->execute([$name, $apt, $email, $phone, $hash, $role]);
    echo "Inserted user: $email\n";
}

upsertUser($pdo, "Manager Admin", "OFFICE", "admin@apt.com", "555-555-5555", "Admin123!", "manager");
upsertUser($pdo, "Tenant One", "12B", "tenant1@apt.com", "555-111-2222", "Tenant123!", "tenant");

echo "\nDone. Login accounts created/updated.\n";
