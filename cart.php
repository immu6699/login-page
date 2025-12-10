<?php
session_start();
include 'db.php';
// For demo, use a static user_id. Replace with $_SESSION['user_id'] in real apps.
$user_id = 1;
// Handle delete action
if (isset($_POST['delete_cart_id'])) {
    $cart_id = intval($_POST['delete_cart_id']);
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header('Location: cart.php');
    exit();
}
$sql = "SELECT c.id, p.product_name, p.price, c.quantity, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        table { width: 80%; margin: 40px auto; border-collapse: collapse; background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        th { background: #4CAF50; color: #fff; }
        img { width: 80px; height: 60px; object-fit: cover; border-radius: 5px; }
        .total { font-weight: bold; color: #4CAF50; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">My Cart</h2>
    <div style="text-align:center; margin-bottom:20px;">
        <a href="card-grid.php" style="background:#4CAF50;color:#fff;padding:10px 20px;border-radius:5px;text-decoration:none;">Go Back</a>
    </div>
    <table>
        <tr>
            <th>Image</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>
        <?php $total = 0; while($row = $result->fetch_assoc()): $subtotal = $row['price'] * $row['quantity']; $total += $subtotal; ?>
        <tr>
            <td><img src="<?php echo htmlspecialchars($row['image']); ?>" alt=""></td>
            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
            <td>₱<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>₱<?php echo number_format($subtotal, 2); ?></td>
            <td>
                <form method="post" action="" onsubmit="return confirm('Remove this item from cart?');">
                    <input type="hidden" name="delete_cart_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" style="background:#e53935;color:#fff;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="5" class="total">Total</td>
            <td class="total">₱<?php echo number_format($total, 2); ?></td>
        </tr>
    </table>
</body>
</html>
