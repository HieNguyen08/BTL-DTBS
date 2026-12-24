<?php
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

function require_login() {
    if (!isset($_SESSION["id"], $_SESSION["user"])) {
        header("location: index.php");
        exit();
    }
}

/** Escape a value for HTML text or a quoted attribute. */
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

/** Read a request field as a trimmed string; anything else becomes "". */
function field($source, $name) {
    return isset($source[$name]) && is_string($source[$name]) ? trim($source[$name]) : "";
}

function csrf_field() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

/** Stop unless this is a POST sent from one of our own forms. */
function require_valid_post() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("Method not allowed");
    }
    if (empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], field($_POST, "csrf"))) {
        http_response_code(403);
        exit("Invalid form token, please reload the page and try again");
    }
}

/** Turn a database error into a message that is safe to show. */
function db_error_message($e) {
    switch ($e->getCode()) {
        case 1062: return "This record already exists";
        case 1406: return "One of the values is too long";
        case 1292: return "One of the dates is not valid";
    }
    error_log($e->getMessage());
    return "Could not save, please try again";
}
