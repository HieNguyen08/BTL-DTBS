<?php
header("location: home.php?search=" . urlencode($_GET["search"] ?? ""));
