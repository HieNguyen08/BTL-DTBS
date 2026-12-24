<?php
require "helpers.php";
require_login();
require_valid_post();
require "db_conn.php";

// Foreign keys cascade to loans, phones, vouchers and reviews.
$id = (int) field($_POST, "id");
$stmt = $conn->prepare("DELETE FROM members WHERE Member_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("location: member.php");
