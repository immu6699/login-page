
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
include 'db.php'; // Connect to the database

$form_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO submissions (name, phone, email, address, message) VALUES ('$name', '$phone', '$email', '$address', '$message')";
    if ($conn->query($sql) === TRUE) {
        $form_message = "Submission successful!";
    } else {
        $form_message = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 10px; max-width: 400px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #4CAF50; }
        a { color: #4CAF50; text-decoration: none; }
        a:hover { text-decoration: underline; }
        form { margin-top: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 6px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #4CAF50; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #45a049; }
        .success { color: green; margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
    <p>You have successfully logged in.</p>
    <a href="login.php">Logout</a>
    <?php
    echo '<a href="upload_product.php" style="color: #f00a0aff; margin-right: 10px;">Upload a Product</a>';
    ?>
    <?php
    echo '<a href="card-grid.php" style="color: #d5f904ff; margin-right: 10px;">View Products</a>';
    ?>
    <form method="post" action="">
        <h3>Submit Your Details</h3>
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Phone:</label>
        <input type="text" name="phone" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Address:</label>
        <input type="text" name="address" required>
        <label>Message:</label>
        <textarea name="message" required></textarea>
        <button type="submit">Submit</button>
        <div class="success"><?php echo $form_message; ?></div>
    </form>
</div>