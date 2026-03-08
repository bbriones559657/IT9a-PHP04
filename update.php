<?php
require "db.php";

$id = $_GET["id"];

$stmt = $pdo -> prepare("SELECT * FROM transactions WHERE id = :id");
$stmt -> execute([":id" => $id]);
$data = stmt ->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST["item"];
    $price = $_POST["price"];
    $qty = $_POST["qty"];
    $total = $price * $qty;

    $sql = "UPDATE transactions SET item = :item, price = :price, qty = :qty, total = :total WHERE id = :id";

    $stmt = $pdo -> prepare($sql);
    $stmt->execute([
        ":item" => $item,
        ":price" => $price,
        ":qty" => $qty,
        ":total" => $total,
        ":id" => $id
    ]);

    header("Location: read.php");

  }
?>
<form method="POST">
    Item: <input type="text" name="item" value="<?= $data["item"] ?>"><br><br>
    Price: <input type="number" name="price" value="<?= $data["price"] ?>"><br><br>
    Quantity: <input type="number" name="qty" value="<?= $data["qty"] ?>"><br><br>
    <input type="submit" value="Update">
</form>