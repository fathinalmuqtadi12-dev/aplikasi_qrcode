<?php
require __DIR__ . '/../config.php';

if(isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM peserta WHERE id=$id");
}
if(isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM donatur WHERE id=$id");
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>
