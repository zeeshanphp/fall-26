<?php
include 'connection.php';
$mediaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT file_path FROM media WHERE id=$mediaId AND status='approved'");
if (!$result || mysqli_num_rows($result) == 0) {
	http_response_code(404);
	exit("Media not found.");
}

$media = mysqli_fetch_assoc($result);
$mediaFolder = realpath(__DIR__ . "/media");
$filePath = realpath(__DIR__ . "/" . $media['file_path']);
if (!$mediaFolder || !$filePath || strpos($filePath, $mediaFolder . DIRECTORY_SEPARATOR) !== 0 || !is_file($filePath)) {
	http_response_code(404);
	exit("File not found.");
}

mysqli_query($conn, "UPDATE media SET downloads_count=downloads_count+1 WHERE id=$mediaId");
$filename = str_replace('"', '', basename($filePath));
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Length: " . filesize($filePath));
readfile($filePath);
exit;
?>
