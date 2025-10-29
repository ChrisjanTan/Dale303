<?php
require_once __DIR__ . '/product_db.php';

if (!isset($_GET['id'])) {
    header('Location: product_list.php'); exit;
}
$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
$stmt->execute([':id'=>$id]);

header('Location: product_list.php');
exit;
