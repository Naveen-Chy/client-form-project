<?php
session_start();
if (!isset($_SESSION['admin'])) exit;
require '../config/db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($user) {
    @unlink('../' . $user['video_path']);
    @unlink('../' . $user['image_path']);
    @unlink('../' . $user['signature']);
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
}
header('Location: dashboard.php');
?>