
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';

$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 800px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #4CAF50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ccc; text-align: left; }
        img { max-width: 100px; max-height: 100px; border-radius: 5px; }
        a { color: #4CAF50; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Product List</h2>
    <a href="home.php">Back to Home</a>
    <table>
        <tr>
            <th>Image</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stocks</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td><img src='" . htmlspecialchars($row['image']) . "' alt='Product Image'></td>";
                echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                echo "<td>₱" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stocks']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No products found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>