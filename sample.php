<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>product Page</title>  </head>
  <style>
body{
      background:linear-gradient(100deg,#667eea,#764ba2);
      font-family: Arial,sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;}
      form{
      background-color: white;
      padding: 30px;
      border-radius: 5px;
      width:400px;
      box-shadow: 0px 0px 10px rgba(0,0,0,0,0.1);
    }
    input{
      width: 100%;
      padding: 9px;
      margin-bottom: 15px;
      border: 1px solid black;
        border-radius: 6px;
    }
   
   
   
      button {
        margin-top: 3px;
        width: 100%;
        padding: 10px;
        background-color: rgba(102, 71, 240, 0.699);
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
        margin-bottom: 10px
     
    }
    #bt2{
      background-color: rgba(194, 19, 19, 0.42);
      color: black;
    }
 
 
  </style>
  <body>
      <form method="post" action="">

    <h2>Upload Product</h2>
    <label>Name:</label>
  <input name="product_name" type="text" placeholder="Enter product name" required>
    <br>
    <label>Price:</label>
    <input name="price" type="number" placeholder="Enter product price" required>
    <br>
    <label>Stock:</label>
  <input name="stocks" type="number" placeholder="Enter no of stocks" required>
    <br>
   <label> Image:</label>
    <input name="image" accept="image/*" type="file" placeholder="upload IMg" required>
    <button type="upload" name="upload">Submit</button>
   
    <div id="successMsg" class="success"></div>
<?php

include 'db.php';
 
$upload_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $product_name = $conn->real_escape_string($_POST['product_name']);
  $price = $conn->real_escape_string($_POST['price']);
  $stocks = $conn->real_escape_string($_POST['stocks']);

  if (isset($_FILES['image']) && isset($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }

    $image_name = basename($_FILES["image"]["name"]);
    $image_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_file)) {
      // Use the correct table name: 'products' instead of 'product' if your table is named 'products'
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
  } else {
    $upload_message = "❌ No image uploaded or upload error.";
  }
}
?>
  </body>
  </html>