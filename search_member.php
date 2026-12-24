<?php
header("location: member.php?search=" . urlencode($_GET["search"] ?? ""));
