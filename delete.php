<?php
require "helpers.php";
require_login();
require_valid_post();
require "db_conn.php";

$id = (int) field($_POST, "id");

$conn->begin_transaction();
$stmt = $conn->prepare("SELECT Publisher_ID FROM published_by WHERE Document_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$publishers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Foreign keys cascade to every table that refers to the document.
$stmt = $conn->prepare("DELETE FROM documents WHERE Document_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Remove its publishers too, unless another document still uses them.
$stmt = $conn->prepare("DELETE FROM publishers WHERE Publisher_ID = ?
    AND NOT EXISTS (SELECT 1 FROM published_by WHERE published_by.Publisher_ID = publishers.Publisher_ID)");
foreach ($publishers as $publisher) {
    $stmt->bind_param("i", $publisher["Publisher_ID"]);
    $stmt->execute();
}
$conn->commit();

header("location: home.php");
