<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "smart_market";

$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

if ($conn) {
    mysqli_set_charset($conn, "utf8mb4");
}
?>
