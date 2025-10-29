<?php
include 'product_db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $supplier = $_POST['supplier'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, supplier, description, created_at)
                            VALUES (:name, :category, :price, :stock, :supplier, :description, NOW())");
    $stmt->execute([
        ':name' => $name,
        ':category' => $category,
        ':price' => $price,
        ':stock' => $stock,
        ':supplier' => $supplier,
        ':description' => $description
    ]);

    header("Location: product_list.php");
    exit();
}
?>
