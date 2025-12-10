<?php
include 'db.php';
$result = $conn->query("SELECT * FROM products");
?>
  <?php
    session_start();
    include 'db.php';
    // For demo, use a static user_id. Replace with $_SESSION['user_id'] in real apps.
    $user_id = 1;
    if (isset($_POST['add_to_cart']) && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        // Check if product already in cart
        $check = $conn->query("SELECT id, quantity FROM cart WHERE user_id=$user_id AND product_id=$product_id");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$product_id");
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
        }
        // Optional: Redirect to avoid form resubmission
        header('Location: card-grid.php');
        exit();
    }
    $result = $conn->query("SELECT * FROM products");
    ?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Grid</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 40px;
            max-width: 1200px;
            margin: auto;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: box-shadow 0.2s;
        }
        .card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .card h3 {
            margin: 10px 0 5px 0;
        }
        .card p {
            color: #555;
        }
        .card .price {
            color: #4CAF50;
            font-weight: bold;
            margin: 10px 0;
        }
        .card .stock {
            font-size: 0.95em;
            color: #888;
        }
        .card button {
            background: #4CAF50;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .card button:hover {
            background: #388e3c;
        }
    </style>
</head>
<body>
  
    <h2 style="text-align:center;">Product Grid</h2>
    <div style="text-align:center; margin-bottom:20px;">
        <a href="cart.php" style="background:#4CAF50;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;">View Cart</a>
        <a href="index.php" style="background:#4CAF50;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;">Go Back</a>

    </div>
    <div class="grid-container">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
                <div class="price">₱<?php echo number_format($row['price'], 2); ?></div>
                <div class="stock">Stock: <?php echo $row['stocks']; ?></div>
                <form method="post" action="">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>