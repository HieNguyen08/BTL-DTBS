<?php
require "helpers.php";
require_login();
require "db_conn.php";

$search = field($_GET, "search");
$like = "%" . addcslashes($search, "%_\\") . "%";
$stmt = $conn->prepare("SELECT * FROM members WHERE Member_ID LIKE ? OR First_Name LIKE ? OR Last_Name LIKE ?");
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>View</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="login.css">
        <link rel="stylesheet" href="table.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <style>
    
        nav {
            display: flex;
            justify-content: center;
            background-color: #004d99; /* Dark blue background */
            padding: 10px;
            border-radius: 5px; /* Rounded corners */
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #fff; /* White text */
            font-weight: bold;
            transition: color 0.3s ease; /* Smooth color transition */
        }

        nav a:hover {
            color: #ffd700; /* Gold color on hover */
        }

    /* Keeping the 'Log Out' button style unchanged */
    </style>
    <body style="flex-direction: column;">
        <div class="header">
            <h2 class="logo">Database</h2>
            <nav class="nagivation">
                <a class="button" href="logout.php"><button class="btnlogout">Log Out</button></a>
            </nav>
        </div>
        <nav>
            <a href="home.php">Manage Document</a>
            <a href="member.php">Manage Member</a>
        </nav>
        <div class="container">
            <header>
                <form class="filterEntries" action="search_member.php" method="get">
                    <div class="filter">
                        <label for="search">Search:</label>
                        <input type="search" id="search" name="search" value="<?= h($search) ?>" placeholder="Enter ID/Name">
                    </div>
                </form>
                <div class="addMemberBtn">
                    <a class="button" href="add_member.php"><button>New Member</button></a>
                </div>
            </header>
            <table class="sortable">
                <thead style="height:30px;">
                    <tr class="heading">
                        <th><button>ID<span aria-hidden="true"></span></button></th>
                        <th><button>First Name<span aria-hidden="true"></span></button></th>
                        <th><button>Last Name<span aria-hidden="true"></span></button></th>
                        <th><button>Gender<span aria-hidden="true"></span></button></th>
                        <th><button>Email<span aria-hidden="true"></span></button></th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="userInfo">
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= h($row["Member_ID"]) ?></td>
                            <td><?= h($row["First_Name"]) ?></td>
                            <td><?= h($row["Last_Name"]) ?></td>
                            <td><?= h($row["Gender"]) ?></td>
                            <td><?= h($row["Email"]) ?></td>
                            <td>
                                <a class="button" href="edit_member.php?id=<?= h($row["Member_ID"]) ?>"><button><i class="fa-regular fa-pen-to-square"></i></button></a>
                                <form method="post" action="delete_member.php" style="display:inline" onsubmit="return confirm('Delete this member?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= h($row["Member_ID"]) ?>">
                                    <button><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$rows): ?>
                        <tr><td colspan="6">0 results</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <script src="main.js"></script>
    </body>
</html>
