<?php
require "helpers.php";
require "db_conn.php";

$user = field($_POST, "username");
$pass = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";

if ($user !== "" && $pass !== "") {
    $stmt = $conn->prepare("SELECT ID, user, pass FROM admin WHERE user = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($pass, $row["pass"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $row["user"];
        $_SESSION["id"] = $row["ID"];
        header("location: main.php");
        exit();
    }
}
header("location: index.php");
exit();
