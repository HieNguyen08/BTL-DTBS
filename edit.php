<?php
require "helpers.php";
require_login();
require "db_conn.php";

$ID = (int) field($_GET, "id");
$success = "";

$stmt = $conn->prepare(
    "SELECT D.DName, L.dlanguage, IF(B.Document_ID IS NULL, 'Journal', 'Book') AS Type, COALESCE(A.Author, P.pname) AS Author
    FROM documents AS D
    LEFT JOIN documents_language AS L ON L.Document_ID = D.Document_ID
    LEFT JOIN books AS B ON B.Document_ID = D.Document_ID
    LEFT JOIN books_author AS A ON A.Document_ID = D.Document_ID
    LEFT JOIN published_by AS Pb ON Pb.Document_ID = D.Document_ID
    LEFT JOIN publishers AS P ON Pb.Publisher_ID = P.Publisher_ID
    WHERE D.Document_ID = ?
    LIMIT 1");
$stmt->bind_param("i", $ID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    header("location: home.php");
    exit();
}
$name = $row["DName"];
$language = $row["dlanguage"];
$type = $row["Type"];
$author = $row["Author"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_valid_post();
    $name = field($_POST, "name");
    $language = field($_POST, "language");
    $author = field($_POST, "author");

    if ($name === "" || $language === "" || $author === "") {
        $success = "Please fill in every required field";
    } else {
        // Each update targets the value that was loaded, so other languages and co-authors are kept.
        $updates = [
            ["UPDATE documents SET DName = ? WHERE Document_ID = ? AND DName = ?", $name, $row["DName"]],
            ["UPDATE documents_language SET dlanguage = ? WHERE Document_ID = ? AND dlanguage = ?", $language, $row["dlanguage"]],
            $type === "Book"
                ? ["UPDATE books_author SET Author = ? WHERE Document_ID = ? AND Author = ?", $author, $row["Author"]]
                : ["UPDATE publishers SET pname = ? WHERE Publisher_ID IN (SELECT Publisher_ID FROM published_by WHERE Document_ID = ?) AND pname = ?", $author, $row["Author"]],
        ];
        $conn->begin_transaction();
        try {
            foreach ($updates as [$sql, $new, $old]) {
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sis", $new, $ID, $old);
                $stmt->execute();
            }
            $conn->commit();
            $success = "Document updated";
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $success = db_error_message($e);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>View</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="login.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body style="flex-direction: column;">
        <div class="dark_bg active">
            <div class="popup active">
                <header>
                    <h2 class="modalTitle">Fill the Form</h2>
                    <a class="button" href="home.php"><button class="closeBtn">&times;</button></a>
                </header>
                <div class="body">
                    <form method="post" id="myForm">
                        <?= csrf_field() ?>
                        <div class="inputFieldContainer">
                            <div class="form_control">
                                <label for="name">Document Name:<h4>*</h4></label>
                                <input type="text" name="name" id="name" value="<?= h($name) ?>" required>
                            </div>
                            <div class="form_control">
                                <label for="type">Type:<h4>*</h4></label>
                                <div class="entries">
                                    <select id="book_type" disabled>
                                        <option><?= h($type) ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form_control">
                                <label for="language">Language:<h4>*</h4></label>
                                <input type="text" name="language" id="language" value="<?= h($language) ?>" required>
                            </div>
                            <div class="form_control">
                                <label for="author">Author/Publisher:<h4>*</h4></label>
                                <input type="text" name="author" id="author" maxlength="20" value="<?= h($author) ?>" required>
                            </div>
                        </div>
                    </form>
                </div>
                <footer class="popupFooter">
                <?= h($success) ?>
                    <button form="myForm" class="submitBtn" type="Submit">Submit</button>
                </footer>
            </div>
        </div>
    </body>
</html>
