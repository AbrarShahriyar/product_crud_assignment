<?php
include "db.php";

$key = isset($_GET["key"]) ? trim($_GET["key"]) : "";

if ($key === "") {
  $sql = "SELECT * FROM products WHERE display='Yes' ORDER BY id DESC";
  $stmt = mysqli_prepare($conn, $sql);
} else {
  $sql = "SELECT * FROM products WHERE display='Yes' AND name LIKE ? ORDER BY id DESC";
  $stmt = mysqli_prepare($conn, $sql);
  $like = "%".$key."%";
  mysqli_stmt_bind_param($stmt, "s", $like);
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($res)) {
  $profit = $row["selling_price"] - $row["buying_price"];
  echo "<tr>
    <td>".htmlspecialchars($row["name"])."</td>
    <td>".$profit."</td>
    <td><a href='edit.php?id=".$row["id"]."'>edit</a></td>
    <td><a href='delete.php?id=".$row["id"]."'>delete</a></td>
  </tr>";
}

mysqli_stmt_close($stmt);
?>
