<?php
/* Shared MySQL connection for the stock media platform. */
$db_host = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "videos";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($db_host, $db_user, $db_password, $db_name);

if ($conn) {
	mysqli_set_charset($conn, "utf8mb4");
}
?>
