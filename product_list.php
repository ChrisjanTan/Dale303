<?php
include 'product_db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $supplier = $_POST['supplier'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, supplier, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $stock, $supplier, $description]);
    header("Location: product_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            margin: 0 2px;
        }
        .btn-edit { background-color: #f0ad4e; }
        .btn-delete { background-color: #d9534f; }
        .btn-edit:hover { background-color: #ec971f; }
        .btn-delete:hover { background-color: #c9302c; }
    </style>
</head>
<body>

<h2>Add New Product</h2>

<form method="POST">
    <label>Product Name:</label>
    <input type="text" name="name" required>

    <label>Category:</label>
    <input type="text" name="category" required>

    <label>Price:</label>
    <input type="number" name="price" step="0.01" required>

    <label>Stock:</label>
    <input type="number" name="stock" required>

    <label>Supplier:</label>
    <input type="text" name="supplier">

    <label>Description:</label>
    <textarea name="description" rows="3"></textarea>

    <button type="submit">Add Product</button>
</form>

<h2>Products List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Supplier</th>
        <th>Description</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>

    <?php
    try {
        $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
        $stmt->execute();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['category']}</td>
                <td>{$row['price']}</td>
                <td>{$row['stock']}</td>
                <td>{$row['supplier']}</td>
                <td>{$row['description']}</td>
                <td>{$row['created_at']}</td>
                <td>
                    <a href='update_product.php?id={$row['id']}' class='btn-edit'>Edit</a>
                    <a href='delete_product.php?id={$row['id']}' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                </td>
            </tr>";
        }
    } catch (PDOException $e) {
        echo "<tr><td colspan='9'>Error fetching products: " . $e->getMessage() . "</td></tr>";
    }
    ?>
</table>

</body>
</html>
