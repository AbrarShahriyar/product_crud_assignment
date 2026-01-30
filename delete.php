<?php
include "db.php";

$id = (int)($_GET["id"] ?? 0);
$data = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (!$row) die("Product not found");

if (isset($_POST["confirm_delete"])) {
  mysqli_query($conn, "DELETE FROM products WHERE id=$id");
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Delete Product</title>
</head>
<body>

<h3>DELETE PRODUCT</h3>

<div style="border:1px solid #000; padding:10px; width:320px;">
  <p>Name: <?= htmlspecialchars($row["name"]) ?></p>
  <p>Buying Price: <?= $row["buying_price"] ?></p>
  <p>Selling Price: <?= $row["selling_price"] ?></p>
  <p>Displayable: <?= $row["display"] ?></p>

  <hr>

  <form method="post">
    <button type="submit" name="confirm_delete">Delete</button>
  </form>
</div>

</body>
</html>
