<?php
require_once 'config.php';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']!='admin') header("Location: index.php");
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
$stmt->execute(['id'=>$id]);
header("Location: admin.php");
exit;
?>