<?php
require "helpers.php";
require_login();
require "db_conn.php";

$memberID = (int) field($_GET, "id");
$success = "";

$stmt = $conn->prepare("SELECT * FROM members WHERE Member_ID = ?");
$stmt->bind_param("i", $memberID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    header("location: member.php");
    exit();
}
$firstName = $row["First_Name"];
$lastName = $row["Last_Name"];
$gender = $row["Gender"];
$email = $row["Email"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_valid_post();
    $firstName = field($_POST, "firstName");
    $lastName = field($_POST, "lastName");
    $gender = field($_POST, "gender");
    $email = field($_POST, "email");

    if ($firstName === "" || $lastName === "" || !in_array($gender, ["M", "F"], true) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $success = "Please fill in every field with a valid value";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE members SET First_Name = ?, Last_Name = ?, Gender = ?, Email = ? WHERE Member_ID = ?");
            $stmt->bind_param("ssssi", $firstName, $lastName, $gender, $email, $memberID);
            $stmt->execute();
            $success = "Member updated successfully!";
        } catch (mysqli_sql_exception $e) {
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
                    <h2 class="modalTitle">Edit Member</h2>
                    <a class="button" href="member.php"><button class="closeBtn">&times;</button></a>
                </header>
                <div class="body">
                    <form method="post" id="myForm">
                        <?= csrf_field() ?>
                        <div class="inputFieldContainer">
                            <div class="form_control">
                                <label for="firstName">First Name:<h4>*</h4></label>
                                <input type="text" name="firstName" id="firstName" maxlength="20" value="<?= h($firstName) ?>" required>
                            </div>
                            <div class="form_control">
                                <label for="lastName">Last Name:<h4>*</h4></label>
                                <input type="text" name="lastName" id="lastName" maxlength="20" value="<?= h($lastName) ?>" required>
                            </div>
                            <div class="form_control">
                                <label for="gender">Gender:<h4>*</h4></label>
                                <div class="entries">
                                    <select name="gender" id="gender" required>
                                    <option value="M" <?= $gender === "M" ? "selected" : "" ?>>M</option>
                                    <option value="F" <?= $gender === "F" ? "selected" : "" ?>>F</option>
                                </select>
                                </div>
                            </div>
                            <div class="form_control">
                                <label for="email">Email:<h4>*</h4></label>
                                <input type="email" name="email" id="email" value="<?= h($email) ?>" required>
                            </div>
                        </div>
                        <button form="myForm" class="submitBtn" type="submit">Submit</button>
                    </form>
                </div>
                <footer class="popupFooter">
                    <?= h($success) ?>
                </footer>
            </div>
        </div>
    </body>
</html>
