<?php
require "helpers.php";
require_login();
require "db_conn.php";

$name = field($_POST, "name");
$language = field($_POST, "language");
$type = field($_POST, "type") === "journal" ? "journal" : "book";
$author = field($_POST, "author");
$place = field($_POST, "place");
$published = field($_POST, "published");
$success = "";

function insert_row($sql, $types, ...$values) {
    global $conn;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $stmt->execute();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_valid_post();
    if ($name === "" || $language === "" || $author === "" || ($type === "journal" && ($place === "" || $published === ""))) {
        $success = "Please fill in every required field";
    } else {
        $conn->begin_transaction();
        try {
            // The schema has no AUTO_INCREMENT on these ids; the lock keeps them unique.
            $id = $conn->query("SELECT COALESCE(MAX(Document_ID), 0) + 1 FROM documents FOR UPDATE")->fetch_row()[0];
            insert_row("INSERT INTO documents (DName, Document_ID) VALUES (?, ?)", "si", $name, $id);
            if ($type === "book") {
                insert_row("INSERT INTO books (Document_ID) VALUES (?)", "i", $id);
                insert_row("INSERT INTO books_author (Author, Document_ID) VALUES (?, ?)", "si", $author, $id);
            } else {
                $publisher = $conn->query("SELECT COALESCE(MAX(Publisher_ID), 0) + 1 FROM publishers FOR UPDATE")->fetch_row()[0];
                insert_row("INSERT INTO journals (Published_Place, First_Publish_Date, Document_ID) VALUES (?, ?, ?)", "ssi", $place, $published, $id);
                insert_row("INSERT INTO publishers (Publisher_ID, pname) VALUES (?, ?)", "is", $publisher, $author);
                insert_row("INSERT INTO published_by (Document_ID, Publisher_ID) VALUES (?, ?)", "ii", $id, $publisher);
            }
            insert_row("INSERT INTO documents_language (dlanguage, Document_ID) VALUES (?, ?)", "si", $language, $id);
            $conn->commit();
            $success = "Document Added";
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
                                    <select name="type" id="book_type">
                                        <option value="book" <?= $type === "book" ? "selected" : "" ?>>Book</option>
                                        <option value="journal" <?= $type === "journal" ? "selected" : "" ?>>Journal</option>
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
                            <div class="form_control journal_only">
                                <label for="place">Published Place:<h4>*</h4></label>
                                <input type="text" name="place" id="place" value="<?= h($place) ?>">
                            </div>
                            <div class="form_control journal_only">
                                <label for="published">First Published:<h4>*</h4></label>
                                <input type="date" name="published" id="published" value="<?= h($published) ?>">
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
        <script>
            const type = document.getElementById("book_type");
            function toggleJournalFields() {
                for (const row of document.querySelectorAll(".journal_only")) {
                    row.style.display = type.value === "journal" ? "" : "none";
                    row.querySelector("input").required = type.value === "journal";
                }
            }
            type.addEventListener("change", toggleJournalFields);
            toggleJournalFields();
        </script>
    </body>
</html>
