<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
  <div class="container mt-5">
    <form action="create.php" method="post">
        <div class="mb-3">
            <label for="item" class="form-label">Item:</label>
            <input type="text" class="form-control" id="item" name="item" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price:</label>
            <input type="number" class="form-control" id="price" name="price" required>
        </div>

        <div class="mb-3">
            <label for="qty" class="form-label">Quantity:</label>
            <input type="number" class="form-control" id="qty" name="qty" required>
        </div>

        <input type="submit" value="Submit" class="btn btn-primary">
    </form> 
    <a href="read.php" class="btn btn-secondary">View Transactions</a>
  </div>
</body>
</html>