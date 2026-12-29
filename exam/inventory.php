<?php
require "connect.php";

// when the button is clicked, save the new row
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $quantity = $_POST["quantity"];

    $stmt = $pdo->prepare("INSERT INTO exam_items (name, quantity) VALUES (?, ?)");
    $stmt->execute([$name, $quantity]);

    // go back to the page
    header("Location: inventory.php");
    exit;
}

// get all the rows
$stmt = $pdo->query("SELECT * FROM exam_items");
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
</head>
<body>
    <h1>Inventory</h1>

    <form method="post">
        Name: <input type="text" name="name" required>

        Quantity:
        <input type="number" name="quantity" required>

        <button type="submit">Add Item</button>
    </form>

    <?php foreach ($rows as $row) { ?>
        <div class="card">
            <p>ID: <?php echo htmlspecialchars($row["itemID"]); ?></p>
            <p>Name: <?php echo htmlspecialchars($row["name"]); ?></p>
            <p>Quantity: <?php echo htmlspecialchars($row["quantity"]); ?></p>
        </div>
    <?php } ?>
</body>
</html>
