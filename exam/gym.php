<?php
require "connect.php";

// when the button is clicked, save the new row
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $months = $_POST["months"];

    $stmt = $pdo->prepare("INSERT INTO exam_members (name, months) VALUES (?, ?)");
    $stmt->execute([$name, $months]);

    // go back to the page
    header("Location: gym.php");
    exit;
}

// get all the rows
$stmt = $pdo->query("SELECT * FROM exam_members");
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gym Members</title>
</head>
<body>
    <h1>Gym Members</h1>

    <form method="post">
        Name: <input type="text" name="name" required>

        Months:
        <select name="months">
            <option value="1">1</option>
            <option value="3">3</option>
            <option value="6">6</option>
            <option value="12">12</option>
        </select>

        <button type="submit">Add Member</button>
    </form>

    <?php foreach ($rows as $row) { ?>
        <div class="card">
            <p>ID: <?php echo htmlspecialchars($row["memberID"]); ?></p>
            <p>Name: <?php echo htmlspecialchars($row["name"]); ?></p>
            <p>Months: <?php echo htmlspecialchars($row["months"]); ?></p>
        </div>
    <?php } ?>
</body>
</html>
