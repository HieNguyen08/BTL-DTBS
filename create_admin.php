<?php
// Usage: php create_admin.php <username> <email>
// Creates the admin account, or resets its password if it already exists.
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit();
}
if ($argc !== 3) {
    fwrite(STDERR, "Usage: php create_admin.php <username> <email>\n");
    exit(1);
}
require "db_conn.php";

[, $user, $email] = $argv;
fwrite(STDOUT, "Password (at least 8 characters): ");
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 8) {
    fwrite(STDERR, "Password is too short\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT ID FROM admin WHERE user = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    $stmt = $conn->prepare("UPDATE admin SET pass = ?, email = ? WHERE ID = ?");
    $stmt->bind_param("ssi", $hash, $email, $row["ID"]);
} else {
    $id = $conn->query("SELECT COALESCE(MAX(ID), 0) + 1 FROM admin")->fetch_row()[0];
    $stmt = $conn->prepare("INSERT INTO admin (ID, user, pass, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id, $user, $hash, $email);
}
$stmt->execute();
echo "Saved admin account \"$user\"\n";
