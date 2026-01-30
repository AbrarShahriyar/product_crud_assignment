<?php
$conn = mysqli_connect("localhost", "root", "", "product_db");
if (!$conn) {
  die("DB Connection failed: " . mysqli_connect_error());
}
?>
