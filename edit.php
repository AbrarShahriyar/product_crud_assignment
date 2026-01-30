<?php
include "db.php";

$id = (int)($_GET["id"] ?? 0);
$data = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (!$row) die("Product not found");

if (isset($_POST["update"])) {
  $name = trim($_POST["name"]);
  $buy  = (float)$_POST["buying_price"];
  $sell = (float)$_POST["selling_price"];
  $display = isset($_POST["display"]) ? "Yes" : "No";

  $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, buying_price=?, selling_price=?, display=? WHERE id=?");
  mysqli_stmt_bind_param($stmt, "sddsi", $name, $buy, $sell, $display, $id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
</head>
<body>

<h3>EDIT PRODUCT</h3>

<form method="post">
  <div>
    Name<br>
    <input type="text" name="name" value="<?= htmlspecialchars($row["name"]) ?>" required>
  </div>

  <div>
    Buying Price<br>
    <input type="number" name="buying_price" value="<?= $row["buying_price"] ?>" required>
  </div>

  <div>
    Selling Price<br>
    <input type="number" name="selling_price" value="<?= $row["selling_price"] ?>" required>
  </div>

  <div>
    <label>
      <input type="checkbox" name="display" value="Yes" <?= $row["display"] === "Yes" ? "checked" : "" ?>>
      Display
    </label>
  </div>

  <button type="submit" name="update">SAVE</button>
</form>

</body>
</html>
