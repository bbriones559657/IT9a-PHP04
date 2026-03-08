<?php
require "db.php";
$stmt = $pdo -> query("SELECT * FROM transactions");
$rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Transaction List</h2>
<a href = "index.php"> Add new transaction </a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row["id"] ?></td>
        <td><?= $row["item"] ?></td>
        <td><?= $row["price"] ?></td>
        <td><?= $row["qty"] ?></td>
        <td><?= $row["total"] ?></td>
    </tr>
    <?php endforeach; ?>
</table>