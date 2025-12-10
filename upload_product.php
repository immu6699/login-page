<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';

$upload_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $price = $conn->real_escape_string($_POST['price']);
    $stocks = $conn->real_escape_string($_POST['stocks']);

    // Handle image upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = basename($_FILES["image"]["name"]);
    $image_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_file)) {
        $sql = "INSERT INTO products (product_name, price, stocks, image) 
                VALUES ('$product_name', '$price', '$stocks', '$image_file')";
        if ($conn->query($sql) === TRUE) {
            $upload_message = "✅ Product uploaded successfully!";
        } else {
            $upload_message = "❌ Database Error: " . $conn->error;
        }
    } else {
        $upload_message = "❌ Image upload failed.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Product</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 400px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #4CAF50; }
        form { margin-top: 20px; }
        input, button { width: 100%; padding: 8px; margin: 6px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background: #45a049; }
        .success { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Upload Product</h2>
     <a href="home.php">Back to Home</a>
    <form method="post" enctype="multipart/form-data" action="">
        <label>Product Name:</label>
        <input type="text" name="product_name" required>
        
        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>
        
        <label>Stocks:</label>
        <input type="number" name="stocks" required>
        
        <label>Image:</label>
        <input type="file" name="image" accept="image/*" required>
        
        <button type="submit">Upload</button>
        <div class="success"><?php echo htmlspecialchars($upload_message); ?></div>
    </form>
</div>
</body>
</html>
