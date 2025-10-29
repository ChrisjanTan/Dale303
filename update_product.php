<?php
require_once __DIR__ . '/product_db.php';

if (!isset($_GET['id'])) {
    header('Location: product_list.php'); exit;
}
$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $supplier = $_POST['supplier'] ?? null;
    $description = $_POST['description'] ?? null;

    $sql = "UPDATE products SET name=:name, category=:category, price=:price, stock=:stock, supplier=:supplier, description=:description WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name'=>$name, ':category'=>$category, ':price'=>$price,
        ':stock'=>$stock, ':supplier'=>$supplier, ':description'=>$description, ':id'=>$id
    ]);
    header('Location: product_list.php'); exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { echo "Product not found"; exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container" style="max-width:700px;">
  <h3 class="mb-3">Edit Product #<?=htmlspecialchars($row['id'])?></h3>
  <form method="POST">
    <div class="mb-3"><label>Name</label><input class="form-control" name="name" value="<?=htmlspecialchars($row['name'])?>" required></div>
    <div class="mb-3"><label>Category</label><input class="form-control" name="category" value="<?=htmlspecialchars($row['category'])?>" required></div>
    <div class="row g-2">
      <div class="col-md-4"><input class="form-control" name="price" type="number" step="0.01" value="<?=htmlspecialchars($row['price'])?>" required></div>
      <div class="col-md-4"><input class="form-control" name="stock" type="number" value="<?=htmlspecialchars($row['stock'])?>" required></div>
      <div class="col-md-4"><input class="form-control" name="supplier" value="<?=htmlspecialchars($row['supplier'])?>"></div>
    </div>
    <div class="mt-3"><textarea class="form-control" name="description"><?=htmlspecialchars($row['description'])?></textarea></div>
    <div class="mt-3"><button class="btn btn-success">Save Changes</button> <a href="product_list.php" class="btn btn-secondary">Cancel</a></div>
  </form>
</div>
</body>
</html>
