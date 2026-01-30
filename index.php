<?php
include "db.php";

// INSERT
if (isset($_POST["save"])) {
  $name = trim($_POST["name"]);
  $buy  = (float)$_POST["buying_price"];
  $sell = (float)$_POST["selling_price"];
  $display = isset($_POST["display"]) ? "Yes" : "No";

  if ($name !== "") {
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name,buying_price,selling_price,display) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "sdds", $name, $buy, $sell, $display);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
}

// Load visible products (Display = Yes)
$result = mysqli_query($conn, "SELECT * FROM products WHERE display='Yes' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Product CRUD</title>
</head>
<body>

<h3>ADD PRODUCT</h3>
<form method="post">
  <div>
    Name<br>
    <input type="text" name="name" required>
  </div>

  <div>
    Buying Price<br>
    <input type="number" name="buying_price" required>
  </div>

  <div>
    Selling Price<br>
    <input type="number" name="selling_price" required>
  </div>

  <div>
    <label>
      <input type="checkbox" name="display" value="Yes"> Display
    </label>
  </div>

  <button type="submit" name="save">SAVE</button>
</form>

<hr>

<h3>SEARCH</h3>
<input type="text" id="searchBox" placeholder="Search By Name" onkeyup="searchByName(this.value)">

<hr>

<h3>DISPLAY</h3>
<table border="1" cellpadding="8" cellspacing="0" width="420">
  <thead>
    <tr>
      <th>NAME</th>
      <th>PROFIT</th>
      <th></th>
      <th></th>
    </tr>
  </thead>

  <!-- This tbody will be replaced by AJAX results -->
  <tbody id="tableBody">
    <?php while ($row = mysqli_fetch_assoc($result)) {
      $profit = $row["selling_price"] - $row["buying_price"];
    ?>
      <tr>
        <td><?= htmlspecialchars($row["name"]) ?></td>
        <td><?= $profit ?></td>
        <td><a href="edit.php?id=<?= $row["id"] ?>">edit</a></td>
        <td><a href="delete.php?id=<?= $row["id"] ?>">delete</a></td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<script>
function searchByName(val){
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "search.php?key=" + encodeURIComponent(val), true);
  xhr.onload = function(){
    document.getElementById("tableBody").innerHTML = this.responseText;
  };
  xhr.send();
}
</script>

</body>
</html>
